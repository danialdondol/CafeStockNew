<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockRecordController extends Controller
{
    // Show the stock log, newest first, with optional filters
    public function index(Request $request)
    {
        $records = StockRecord::with(['ingredient', 'user'])
            ->when($request->ingredient_id, fn ($q, $v) => $q->where('ingredient_id', $v))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->reason, fn ($q, $v) => $q->where('reason', $v))
            ->latest('recorded_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $ingredients = Ingredient::orderBy('name')->get();

        return view('stock.index', compact('records', 'ingredients'));
    }

    // Show the stock form, with an optional ingredient already selected
    public function create(Request $request)
    {
        $ingredients = Ingredient::orderBy('name')->get();
        $selected = $request->query('ingredient');

        return view('stock.create', compact('ingredients', 'selected'));
    }

    // Save a stock movement and update the ingredient quantity in the same transaction
    public function store(Request $request)
    {
        $data = $request->validate([
            'ingredient_id' => 'required|exists:ingredients,id',
            'type'          => 'required|in:In,Out',
            'amount'        => 'required|numeric|gt:0',
            'reason'        => 'required|in:delivery_received,used_in_kitchen,wasted_or_expired',
        ], [
            'ingredient_id.required' => 'Choose an ingredient from the list.',
            'type.required'          => 'Choose whether stock is coming In or going Out.',
            'amount.required'        => 'Enter how much stock you are recording.',
            'amount.gt'              => 'Enter an amount greater than zero.',
            'reason.required'        => 'Choose a reason for this stock change.',
        ]);

        // In can only be a delivery. Out can only be kitchen use or waste.
        $allowed = $data['type'] === 'In'
            ? ['delivery_received']
            : ['used_in_kitchen', 'wasted_or_expired'];

        if (! in_array($data['reason'], $allowed)) {
            return back()->withInput()->withErrors([
                'reason' => $data['type'] === 'In'
                    ? 'Stock coming In must have the reason "Delivery received". Please change the reason.'
                    : 'Stock going Out must be "Used in kitchen" or "Wasted or expired". Please change the reason.',
            ]);
        }

        DB::transaction(function () use ($data) {
            $ingredient = Ingredient::lockForUpdate()->findOrFail($data['ingredient_id']);

            if ($data['type'] === 'Out' && $data['amount'] > $ingredient->quantity) {
                throw ValidationException::withMessages([
                    'amount' => "You only have {$ingredient->quantity} {$ingredient->unit} in stock, so you cannot take out {$data['amount']} {$ingredient->unit}. Enter a smaller amount.",
                ]);
            }

            StockRecord::create($data + ['user_id' => auth()->id()]);

            $ingredient->quantity += $data['type'] === 'In' ? $data['amount'] : -$data['amount'];
            $ingredient->save();
        });

        return redirect()->route('stock.index')->with('success', 'Stock recorded.');
    }
}