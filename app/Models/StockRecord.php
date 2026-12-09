<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockRecord extends Model
{
    // Which reasons make sense for each type of movement
    public const REASONS = [
        'In'  => ['delivery_received'],
        'Out' => ['used_in_kitchen', 'wasted_or_expired'],
    ];

    protected $fillable = ['ingredient_id', 'user_id', 'type', 'amount', 'reason', 'recorded_at', 'purchase_order_id'];

    // recorded_at is stored as a timestamp, so treat it as a date in PHP
    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    // Narrow the list by ingredient and/or type, used by the screen and the export
    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['ingredient_id'] ?? null, function ($q, $ingredientId) {
                $q->where('ingredient_id', $ingredientId);
            })
            ->when($filters['type'] ?? null, function ($q, $type) {
                $q->where('type', $type);
            });
    }

    // The ingredient this movement belongs to
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    // The user who recorded this movement
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}