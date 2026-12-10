<?php

namespace App\Console\Commands;

use App\Services\PurchaseOrderService;
use Illuminate\Console\Command;

class GeneratePurchaseOrders extends Command
{
    // How you run it: php artisan po:generate-drafts
    protected $signature = 'po:generate-drafts';

    protected $description = 'Create Draft purchase orders for every supplier with items that need ordering';

    public function handle(PurchaseOrderService $service): int
    {
        $created = $service->generateDrafts();

        if ($created->isEmpty()) {
            $this->info('Nothing needs ordering right now.');

            return self::SUCCESS;
        }

        $this->info($created->count() . ' Draft purchase order(s) created.');

        $this->table(
            ['PO number', 'Supplier', 'Items'],
            $created->map(fn ($po) => [
                $po->po_number,
                $po->supplier->name ?? '-',
                $po->items()->count(),
            ])->all()
        );

        return self::SUCCESS;
    }
}