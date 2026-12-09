<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number', 'supplier_id', 'status', 'notes',
        'created_by', 'approved_by', 'approved_at',
        'received_by', 'received_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'received_at' => 'datetime',
    ];

    // The supplier this order is sent to
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // The lines (ingredients) on this order
    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // The user who created the order
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // The user who approved the order
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // The user who received the goods
    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // True when the order has the given status (Draft, Approved or Received)
    public function statusIs(string $status): bool
    {
        return $this->status === $status;
    }
}