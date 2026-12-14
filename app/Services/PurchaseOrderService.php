<?php

namespace App\Services;

use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    // Make one Draft order per supplier for items that need ordering
    public function generateDrafts(?int $userId = null): Collection
    {
        try {
            return $this->createDrafts($userId);
        } catch (QueryException $e) {
            // Two people generating at once can make the same PO number: try once more
            if ((string) $e->getCode() !== '23000' || ! str_contains($e->getMessage(), 'po_number')) {
                throw $e;
            }

            return $this->createDrafts($userId);
        }
    }

    // Find the items to order and save the Draft orders in one transaction
    private function createDrafts(?int $userId): Collection
    {
        $today     = now()->toDateString();
        $weekAhead = now()->addDays(7)->toDateString();

        // Ingredients that are already on a Draft or Approved order
        $alreadyOrdered = PurchaseOrderItem::whereHas('purchaseOrder', function ($q) {
            $q->whereIn('status', ['Draft', 'Approved']);
        })->pluck('ingredient_id');

        // Expired and low items, or low stock items that do not expire within 7 days
        $needing = Ingredient::whereNotIn('id', $alreadyOrdered)
            ->where(function ($q) use ($today, $weekAhead) {
                $q->where(function ($q2) use ($today) {
                    $q2->whereDate('expiry_date', '<', $today)
                       ->whereColumn('quantity', '<=', 'low_stock_level');
                })
                ->orWhere(function ($q2) use ($weekAhead) {
                    $q2->whereDate('expiry_date', '>', $weekAhead)
                       ->whereColumn('quantity', '<=', 'low_stock_level');
                });
            })
            ->get();

        return DB::transaction(function () use ($needing, $userId) {
            $created = collect();

            foreach ($needing->groupBy('supplier_id') as $supplierId => $ingredients) {
                $po = PurchaseOrder::create([
                    'po_number'   => $this->nextPoNumber(),
                    'supplier_id' => $supplierId,
                    'status'      => 'Draft',
                    'created_by'  => $userId,
                ]);

                foreach ($ingredients as $ingredient) {
                    $po->items()->create([
                        'ingredient_id'    => $ingredient->id,
                        'quantity_ordered' => $this->suggestedQuantity($ingredient),
                    ]);
                }

                $created->push($po);
            }

            return $created;
        });
    }

    // Work out how much to order for one ingredient
    private function suggestedQuantity(Ingredient $ingredient): float
    {
        if ($ingredient->expiry_date < now()->toDateString()) {
            $quantity = $ingredient->low_stock_level;
        } else {
            $quantity = max((2 * $ingredient->low_stock_level) - $ingredient->quantity, $ingredient->low_stock_level);
        }

        if (in_array($ingredient->unit, ['pcs', 'pack'])) {
            return ceil($quantity);
        }

        return round($quantity, 2);
    }

    // Make the next PO number for today, like PO-20261210-001
    private function nextPoNumber(): string
    {
        $prefix = 'PO-' . now()->format('Ymd') . '-';

        $last = PurchaseOrder::where('po_number', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('po_number')
            ->value('po_number');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);
    }

    
    // Move a Draft order to Approved and save who approved it
    public function approve(PurchaseOrder $po, int $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $userId) {
            // Re-read the order behind a row lock, so two clicks cannot both approve it
            $locked = PurchaseOrder::whereKey($po->id)->lockForUpdate()->firstOrFail();

            // Check the status again, now that nobody else can change it
            if (! $locked->statusIs('Draft')) {
                throw new \RuntimeException('Only a Draft order can be approved.');
            }

            $locked->update([
                'status'      => 'Approved',
                'approved_by' => $userId,
                'approved_at' => now(),
            ]);

            return $locked;
        });
    }

        // Save what actually arrived and raise the stock, all or nothing
    public function receive(PurchaseOrder $po, array $receivedQuantities, int $userId): PurchaseOrder
    {
        return DB::transaction(function () use ($po, $receivedQuantities, $userId) {

            // Re-read the order behind a row lock, so two people cannot receive it at once
            $locked = PurchaseOrder::whereKey($po->id)->lockForUpdate()->firstOrFail();

            // Check the status again, now that nobody else can change it
            if (! $locked->statusIs('Approved')) {
                throw new \RuntimeException('Only an Approved order can be received.');
            }

            $locked->load('items');

            foreach ($locked->items as $item) {
                $received = (float) ($receivedQuantities[$item->id] ?? 0);

                if ($received > 0) {
                    app(StockService::class)->record([
                        'ingredient_id'     => $item->ingredient_id,
                        'type'              => 'In',
                        'reason'            => 'delivery_received',
                        'amount'            => $received,
                        'recorded_at'       => now(),
                        'purchase_order_id' => $locked->id,
                    ], $userId);
                }

                $item->update(['quantity_received' => $received]);
            }

            $locked->update([
                'status'      => 'Received',
                'received_by' => $userId,
                'received_at' => now(),
            ]);

            return $locked;
        });
    }
}