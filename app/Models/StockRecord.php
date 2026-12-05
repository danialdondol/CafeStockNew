<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockRecord extends Model
{
    use HasFactory;

    // Columns that can be filled when creating a record
    protected $fillable = [
        'ingredient_id',
        'user_id',
        'type',
        'amount',
        'reason',
    ];

    // Each stock record belongs to one ingredient
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }

    // Each stock record was recorded by one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Get the most recent stock records for the dashboard, newest first
    public static function recent(int $count = 5)
    {
        return static::with(['ingredient', 'user'])
            ->latest('recorded_at')
            ->latest('id')
            ->take($count)
            ->get();
    }
}