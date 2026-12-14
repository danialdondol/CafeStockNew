<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id', 'ingredient_id',
        'quantity_ordered', 'quantity_received',
    ];

    // The purchase order this line belongs to
    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    // The ingredient on this line
    public function ingredient()
    {
        return $this->belongsTo(Ingredient::class);
    }
}