<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockRecord extends Model
{
    protected $fillable = ['ingredient_id', 'user_id', 'type', 'amount', 'reason', 'recorded_at'];

    // recorded_at is stored as a timestamp, so treat it as a date in PHP
    protected $casts = [
        'recorded_at' => 'datetime',
    ];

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