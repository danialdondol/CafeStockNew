<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use App\Services\PurchaseOrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseOrderController extends Controller
{
    public function __construct(private PurchaseOrderService $service)
    {
    }

    // List the orders with status and supplier filters
    public function index(Request $request)
    {
        $query = PurchaseOrder::with('supplier')->withCount('items')->orderByDesc('id');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $orders    = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('purchase-orders.index', compact('orders', 'suppliers'));
    }

    // Show one order with its lines
    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items.ingredient', 'creator', 'approver', 'receiver']);

        return view('purchase-orders.show', ['order' => $purchaseOrder]);
    }

    // Show the edit form, Draft orders only
    public function edit(PurchaseOrder $purchaseOrder)
    {
        if (! $purchaseOrder->statusIs('Draft')) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', 'Only a Draft order can be edited.');
        }

        $purchaseOrder->load(['supplier', 'items.ingredient']);

        return view('purchase-orders.edit', ['order' => $purchaseOrder]);
    }

    // Check the form and save the changes, Draft orders only
    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (! $purchaseOrder->statusIs('Draft')) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', 'Only a Draft order can be edited.');
        }

        $data = $request->validate([
            'notes'        => 'nullable|string|max:1000',
            'quantities'   => 'required|array',
            'quantities.*' => 'required|numeric|min:0.01',
        ], [
            'quantities.*.required' => 'Enter a quantity for every item.',
            'quantities.*.numeric'  => 'Each quantity must be a number.',
            'quantities.*.min'      => 'Each quantity must be more than 0.',
        ]);

        DB::transaction(function () use ($purchaseOrder, $data) {
            $purchaseOrder->update(['notes' => $data['notes'] ?? null]);

            foreach ($purchaseOrder->items as $item) {
                if (isset($data['quantities'][$item->id])) {
                    $item->update(['quantity_ordered' => $data['quantities'][$item->id]]);
                }
            }
        });

        return redirect()->route('purchase-orders.show', $purchaseOrder)
            ->with('success', 'Order updated.');
    }

    // Delete the order, Draft orders only
    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if (! $purchaseOrder->statusIs('Draft')) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', 'Only a Draft order can be deleted.');
        }

        DB::transaction(function () use ($purchaseOrder) {
            $purchaseOrder->items()->delete();
            $purchaseOrder->delete();
        });

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Draft order deleted.');
    }

    // Make Draft orders for everything that needs ordering
    public function generate()
    {
        $created = $this->service->generateDrafts(auth()->id());

        if ($created->isEmpty()) {
            return redirect()->route('purchase-orders.index')
                ->with('success', 'Nothing needs ordering right now.');
        }

        return redirect()->route('purchase-orders.index')
            ->with('success', $created->count() . ' Draft order(s) created.');
    }

    // Approve a Draft order
    public function approve(PurchaseOrder $purchaseOrder)
    {
        try {
            $this->service->approve($purchaseOrder, auth()->id());
        } catch (\RuntimeException $e) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('purchase-orders.show', $purchaseOrder)
            ->with('success', 'Order approved.');
    }

    // Show the receive form, Approved orders only
    public function receiveForm(PurchaseOrder $purchaseOrder)
    {
        if (! $purchaseOrder->statusIs('Approved')) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', 'Only an Approved order can be received.');
        }

        $purchaseOrder->load(['supplier', 'items.ingredient']);

        return view('purchase-orders.receive', ['order' => $purchaseOrder]);
    }

    // Save what arrived and add it to the stock
    public function receive(Request $request, PurchaseOrder $purchaseOrder)
    {
        if (! $purchaseOrder->statusIs('Approved')) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', 'Only an Approved order can be received.');
        }

        $data = $request->validate([
            'received'   => 'required|array',
            'received.*' => 'required|numeric|min:0',
        ], [
            'received.*.required' => 'Enter the received quantity for every item.',
            'received.*.numeric'  => 'Each received quantity must be a number.',
            'received.*.min'      => 'Received quantity cannot be below 0.',
        ]);

        $purchaseOrder->load('items');
        $received = array_map('floatval', $data['received']);

        if (array_sum($received) <= 0) {
            throw ValidationException::withMessages([
                'received' => 'Enter a received quantity greater than 0 for at least one item.',
            ]);
        }

        foreach ($purchaseOrder->items as $item) {
            if (($received[$item->id] ?? 0) > (float) $item->quantity_ordered) {
                throw ValidationException::withMessages([
                    'received.' . $item->id => 'Received quantity cannot be more than the ' . (float) $item->quantity_ordered . ' ordered.',
                ]);
            }
        }

        try {
            $this->service->receive($purchaseOrder, $received, auth()->id());
        } catch (\RuntimeException $e) {
            return redirect()->route('purchase-orders.show', $purchaseOrder)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('purchase-orders.show', $purchaseOrder)
            ->with('success', 'Order received and stock updated.');
    }

    // Download the order as a PDF
    public function pdf(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['supplier', 'items.ingredient', 'creator', 'approver']);

        return Pdf::loadView('purchase-orders.pdf', ['order' => $purchaseOrder])
            ->setPaper('a4')
            ->download($purchaseOrder->po_number . '.pdf');
    }
}