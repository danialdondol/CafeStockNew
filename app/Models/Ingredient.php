<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    use HasFactory;

    // Columns that can be filled when saving an ingredient
    protected $fillable = [
        'name',
        'unit',
        'quantity',
        'low_stock_level',
        'expiry_date',
        'category_id',
        'supplier_id',
    ];
}