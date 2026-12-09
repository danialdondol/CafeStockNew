<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockRecordController extends Controller
{
    // Show the stock history, newest first, with filters by ingredient and type
    public function index(Request $request)
    {
        $query = StockRecord::with(['ingredient', 'user'])
            ->orderByDesc('recorded_at')
            ->orderByDesc('id');

        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->ingredient_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $records = $query->paginate(20)->withQueryString();
        $ingredients = Ingredient::orderBy('name')->get();

        return view('stock-records.index', compact('records', 'ingredients'));
    }

    // Show the form for recording a stock movement
    public function create(Request $request)
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $selected = $request->query('ingredient_id');

        return view('stock-records.create', compact('ingredients', 'selected'));
    }

    // Check the form, then save the record and update the quantity in one transaction
    public function store(Request $request)
    {
        $data = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'type'          => ['required', Rule::in(['In', 'Out'])],
            'amount'        => ['required', 'numeric', 'min:0.01'],
            'reason'        => [
                'required',
                Rule::in(['delivery_received', 'used_in_kitchen', 'wasted_or_expired']),
                // The reason must agree with the type
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->type === 'In' && $value !== 'delivery_received') {
                        $fail('Stock coming in can only be "Delivery received". Change the reason, or switch the type to Out.');
                    }
                    if ($request->type === 'Out' && $value === 'delivery_received') {
                        $fail('Stock going out must be "Used in kitchen" or "Wasted or expired". Pick one of those, or switch the type to In.');
                    }
                },
            ],
            'recorded_at'   => ['required', 'date', 'before_or_equal:now'],
        ], [
            'ingredient_id.required' => 'Choose which ingredient this is for.',
            'type.required'          => 'Choose whether the stock is going In or Out.',
            'amount.required'        => 'Enter how much stock moved.',
            'amount.numeric'         => 'Enter the amount as a number, for example 2.5.',
            'amount.min'             => 'The amount must be more than zero. Enter at least 0.01.',
            'reason.required'        => 'Choose a reason for this stock movement.',
            'recorded_at.required'   => 'Enter when this happened.',
            'recorded_at.before_or_equal' => 'The date and time cannot be in the future. Pick now or earlier.',
        ]);

        // Lock the ingredient row so two people cannot change the same quantity at once
        DB::transaction(function () use ($data) {
            $ingredient = Ingredient::where('id', $data['ingredient_id'])
                ->lockForUpdate()
                ->first();

            if ($data['type'] === 'Out' && $data['amount'] > $ingredient->quantity) {
                throw ValidationException::withMessages([
                    'amount' => 'You only have ' . $ingredient->quantity . ' '
                        . $ingredient->unit . ' of ' . $ingredient->name
                        . ' left. Enter that amount or less.',
                ]);
            }

            $data['user_id'] = auth()->id();
            StockRecord::create($data);

            $ingredient->quantity += $data['type'] === 'In'
                ? $data['amount']
                : -$data['amount'];
            $ingredient->save();
        });

        return redirect()
            ->route('stock-records.index')
            ->with('success', 'Stock record saved and the quantity updated.');
    }

    // Download the stock history as a PDF, using the same filters as the index screen
    public function exportPdf(Request $request)
    {
        $query = StockRecord::with(['ingredient', 'user'])
            ->orderByDesc('recorded_at')
            ->orderByDesc('id');

        if ($request->filled('ingredient_id')) {
            $query->where('ingredient_id', $request->ingredient_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $records = $query->get();
        $pdf = Pdf::loadView('stock-records.pdf', compact('records'));

        return $pdf->download('cafestock-stock-log.pdf');
    }
}