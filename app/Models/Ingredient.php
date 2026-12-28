<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = ['name', 'unit', 'quantity', 'low_stock_level',
                           'expiry_date', 'category_id', 'supplier_id'];

    // The category this ingredient belongs to
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // The supplier this ingredient comes from
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

          // Work out the status from the expiry date and the stock level.
    // $days = how far ahead "Expiring soon" looks (7 by default)
    public function status(int $days = 7)
    {
        if ($this->expiry_date < now()->toDateString()) {
            return 'Expired';
        }
        if ($this->expiry_date <= now()->addDays($days)->toDateString()) {
            return 'Expiring soon';
        }
        if ($this->quantity <= $this->low_stock_level) {
            return 'Low stock';
        }
        return 'OK';
    }
}