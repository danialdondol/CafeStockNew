<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\StockRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * Record one stock movement and update the ingredient quantity,
     * in a single transaction. Can be called from any controller or service.
     *
     * $data needs: ingredient_id, type (In|Out), amount, reason, recorded_at
     */
    public function record(array $data, ?int $userId = null): StockRecord
    {
        return DB::transaction(function () use ($data, $userId) {
            // Lock the ingredient row so two people cannot change the same quantity at once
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

            $data['user_id'] = $userId;
            $record = StockRecord::create($data);

            $ingredient->quantity += $data['type'] === 'In'
                ? $data['amount']
                : -$data['amount'];
            $ingredient->save();

            return $record;
        });
    }
}