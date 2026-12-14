<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockRecord;
use App\Models\Supplier;
use App\Models\User;
use App\Services\PurchaseOrderService;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseOrderTest extends TestCase
{
    use RefreshDatabase;

    private PurchaseOrderService $service;
    private User $user;
    private Category $category;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service  = app(PurchaseOrderService::class);
        $this->user     = User::factory()->create();
        $this->category = Category::create(['name' => 'Dairy']);
        $this->supplier = Supplier::create(['name' => 'Fresh Valley Dairy']);
    }

    // ---------- helpers ----------

    private function makeSupplier(string $name): Supplier
    {
        return Supplier::create(['name' => $name]);
    }

    // A low-stock ingredient that expires in 30 days unless told otherwise
    private function makeIngredient(array $attributes = []): Ingredient
    {
        return Ingredient::create(array_merge([
            'name'            => 'Ingredient ' . uniqid(),
            'unit'            => 'kg',
            'quantity'        => 1,
            'low_stock_level' => 5,
            'expiry_date'     => now()->addDays(30)->toDateString(),
            'category_id'     => $this->category->id,
            'supplier_id'     => $this->supplier->id,
        ], $attributes));
    }

    // A manually built Approved order, so receiving tests do not depend on generateDrafts
    private function approvedOrder(array $ingredients, float $ordered = 10): PurchaseOrder
    {
        $po = PurchaseOrder::create([
            'po_number'   => 'PO-' . now()->format('Ymd') . '-001',
            'supplier_id' => $this->supplier->id,
            'status'      => 'Draft',
            'created_by'  => $this->user->id,
        ]);

        foreach ($ingredients as $ingredient) {
            $po->items()->create([
                'ingredient_id'    => $ingredient->id,
                'quantity_ordered' => $ordered,
            ]);
        }

        $this->service->approve($po, $this->user->id);

        return $po->fresh('items');
    }

    // ---------- generateDrafts ----------

    // One Draft order per supplier, not one per ingredient
    public function test_drafts_are_grouped_by_supplier(): void
    {
        $other = $this->makeSupplier('Bean Bros');

        $this->makeIngredient(['name' => 'Milk']);
        $this->makeIngredient(['name' => 'Cream']);
        $this->makeIngredient(['name' => 'Beans', 'supplier_id' => $other->id]);

        $created = $this->service->generateDrafts($this->user->id);

        $this->assertCount(2, $created);
        $this->assertSame(2, PurchaseOrder::count());

        $mine = PurchaseOrder::where('supplier_id', $this->supplier->id)->first();
        $theirs = PurchaseOrder::where('supplier_id', $other->id)->first();

        $this->assertSame(2, $mine->items()->count());
        $this->assertSame(1, $theirs->items()->count());
        $this->assertSame('Draft', $mine->status);
        $this->assertSame($this->user->id, $mine->created_by);
    }

    // A low stock item that is far from expiry is ordered, at the suggested amount
    public function test_low_stock_item_with_far_expiry_is_included(): void
    {
        $ingredient = $this->makeIngredient([
            'quantity'        => 2,
            'low_stock_level' => 5,
            'expiry_date'     => now()->addDays(30)->toDateString(),
        ]);

        $created = $this->service->generateDrafts();

        $this->assertCount(1, $created);

        $item = $created->first()->items()->first();

        $this->assertSame($ingredient->id, $item->ingredient_id);
        // max((2 * 5) - 2, 5) = 8
        $this->assertEquals(8, (float) $item->quantity_ordered);
    }

    // Anything expiring within 7 days is left out: the kitchen will use it first
    public function test_item_expiring_within_a_week_is_not_included(): void
    {
        $this->makeIngredient([
            'quantity'        => 1,
            'low_stock_level' => 5,
            'expiry_date'     => now()->addDays(3)->toDateString(),
        ]);

        $created = $this->service->generateDrafts();

        $this->assertCount(0, $created);
        $this->assertSame(0, PurchaseOrder::count());
    }

    // An already expired item at its low stock level is replaced at exactly that level
    public function test_expired_item_is_ordered_at_its_low_stock_level(): void
    {
        $ingredient = $this->makeIngredient([
            'quantity'        => 5,
            'low_stock_level' => 5,
            'expiry_date'     => now()->subDay()->toDateString(),
        ]);

        $created = $this->service->generateDrafts();

        $this->assertCount(1, $created);
        $this->assertEquals(5, (float) $created->first()->items()->first()->quantity_ordered);
        $this->assertSame($ingredient->id, $created->first()->items()->first()->ingredient_id);
    }

    // An expired item with plenty left is not re-ordered: the date stays in the past,
    // so ordering it again would repeat the same order every morning
    public function test_expired_item_above_its_low_stock_level_is_not_included(): void
    {
        $this->makeIngredient([
            'quantity'        => 40,
            'low_stock_level' => 5,
            'expiry_date'     => now()->subDay()->toDateString(),
        ]);

        $created = $this->service->generateDrafts();

        $this->assertCount(0, $created);
        $this->assertSame(0, PurchaseOrder::count());
    }

    // Whole units stay whole: 4.4 pcs becomes 5 pcs, not 4.4
    public function test_whole_units_are_rounded_up_for_pcs(): void
    {
        $cups = $this->makeIngredient([
            'name'            => 'Paper cups',
            'unit'            => 'pcs',
            'quantity'        => 0.4,
            'low_stock_level' => 2.4,
        ]);

        $sugar = $this->makeIngredient([
            'name'            => 'Sugar',
            'unit'            => 'kg',
            'quantity'        => 1,
            'low_stock_level' => 5,
        ]);

        $items = $this->service->generateDrafts()->first()->items()->get();

        // max((2 * 2.4) - 0.4, 2.4) = 4.4  -> ceil -> 5
        $this->assertEquals(5, (float) $items->firstWhere('ingredient_id', $cups->id)->quantity_ordered);
        // max((2 * 5) - 1, 5) = 9, kept as a decimal
        $this->assertEquals(9, (float) $items->firstWhere('ingredient_id', $sugar->id)->quantity_ordered);
    }

    // An ingredient already sitting on a Draft or Approved order is not ordered again
    public function test_ingredient_already_on_an_open_order_is_skipped(): void
    {
        $this->makeIngredient(['name' => 'Milk']);

        $first = $this->service->generateDrafts();
        $this->assertCount(1, $first);

        // Running it again the same day must not duplicate the order
        $second = $this->service->generateDrafts();
        $this->assertCount(0, $second);
        $this->assertSame(1, PurchaseOrder::count());

        // Nor after it has been approved
        $this->service->approve($first->first(), $this->user->id);

        $this->assertCount(0, $this->service->generateDrafts());
        $this->assertSame(1, PurchaseOrder::count());
    }

    // ---------- approve ----------

    // Approving only works from Draft, and records who did it and when
    public function test_draft_can_be_approved_only_once(): void
    {
        $this->makeIngredient(['name' => 'Milk']);

        $po = $this->service->generateDrafts($this->user->id)->first();

        $this->service->approve($po, $this->user->id);

        $po->refresh();
        $this->assertSame('Approved', $po->status);
        $this->assertSame($this->user->id, $po->approved_by);
        $this->assertNotNull($po->approved_at);

        // A second approval is refused
        try {
            $this->service->approve($po, $this->user->id);
            $this->fail('Approving an approved order should throw.');
        } catch (\RuntimeException $e) {
            $this->assertSame('Only a Draft order can be approved.', $e->getMessage());
        }
    }

    // ---------- receive ----------

    // Receiving raises the stock and links each record back to the order
    public function test_receiving_raises_stock_and_links_the_records(): void
    {
        $milk  = $this->makeIngredient(['name' => 'Milk', 'quantity' => 2]);
        $beans = $this->makeIngredient(['name' => 'Beans', 'quantity' => 3]);

        $po    = $this->approvedOrder([$milk, $beans]);
        $items = $po->items()->orderBy('id')->get();

        // 4 arrived of the first line, nothing of the second
        $this->service->receive($po, [
            $items[0]->id => 4,
            $items[1]->id => 0,
        ], $this->user->id);

        $po->refresh();
        $this->assertSame('Received', $po->status);
        $this->assertSame($this->user->id, $po->received_by);
        $this->assertNotNull($po->received_at);

        // Stock went up by what arrived, and not at all for the missing line
        $this->assertEquals(6, (float) $milk->fresh()->quantity);
        $this->assertEquals(3, (float) $beans->fresh()->quantity);

        // What arrived is written on the lines
        $this->assertEquals(4, (float) $items[0]->fresh()->quantity_received);
        $this->assertEquals(0, (float) $items[1]->fresh()->quantity_received);

        // One stock record, an In, pointing back at the order
        $this->assertSame(1, StockRecord::count());

        $record = StockRecord::first();
        $this->assertSame($po->id, $record->purchase_order_id);
        $this->assertSame($milk->id, $record->ingredient_id);
        $this->assertEquals(4, (float) $record->amount);
        $this->assertSame('In', $record->type);
        $this->assertSame('delivery_received', $record->reason);
        $this->assertSame($this->user->id, $record->user_id);
    }

    // Receiving the same order twice must not add the stock twice
    public function test_receiving_twice_does_not_double_the_stock(): void
    {
        $milk = $this->makeIngredient(['name' => 'Milk', 'quantity' => 2]);

        $po   = $this->approvedOrder([$milk]);
        $item = $po->items()->first();

        $received = [$item->id => 4];

        $this->service->receive($po, $received, $this->user->id);
        $this->assertEquals(6, (float) $milk->fresh()->quantity);

        // Second attempt, with the order re-read from the database like a real second request
        try {
            $this->service->receive($po->fresh(), $received, $this->user->id);
            $this->fail('Receiving a received order should throw.');
        } catch (\RuntimeException $e) {
            $this->assertSame('Only an Approved order can be received.', $e->getMessage());
        }

        $this->assertEquals(6, (float) $milk->fresh()->quantity);
        $this->assertSame(1, StockRecord::count());
    }

    // If one line fails, nothing is kept: no stock, no quantities, still Approved
    public function test_a_failing_item_rolls_the_whole_delivery_back(): void
    {
        $milk  = $this->makeIngredient(['name' => 'Milk', 'quantity' => 2]);
        $beans = $this->makeIngredient(['name' => 'Beans', 'quantity' => 3]);

        $po    = $this->approvedOrder([$milk, $beans]);
        $items = $po->items()->orderBy('id')->get();

        // Replace the stock service with one that fails on the second line
        $this->app->singleton(StockService::class, function () {
            return new class extends StockService {
                public int $calls = 0;

                public function record(array $data, int $userId): StockRecord
                {
                    $this->calls++;

                    if ($this->calls === 2) {
                        throw new \RuntimeException('Second line could not be saved.');
                    }

                    return parent::record($data, $userId);
                }
            };
        });

        try {
            $this->service->receive($po, [
                $items[0]->id => 4,
                $items[1]->id => 4,
            ], $this->user->id);

            $this->fail('The failing delivery should throw.');
        } catch (\RuntimeException $e) {
            $this->assertSame('Second line could not be saved.', $e->getMessage());
        }

        // The first line's stock record was rolled back with everything else
        $this->assertSame(0, StockRecord::count());
        $this->assertEquals(2, (float) $milk->fresh()->quantity);
        $this->assertEquals(3, (float) $beans->fresh()->quantity);

        $po->refresh();
        $this->assertSame('Approved', $po->status);
        $this->assertNull($po->received_at);
        $this->assertNull(PurchaseOrderItem::find($items[0]->id)->quantity_received);
    }

    // Receiving nothing at all must not close the order
    public function test_receive_form_rejects_an_all_zero_delivery(): void
    {
        $milk = $this->makeIngredient(['name' => 'Milk', 'quantity' => 2]);
        $po   = $this->approvedOrder([$milk]);
        $item = $po->items()->first();

        $response = $this->actingAs($this->user)->post(route('purchase-orders.receive', $po), [
            'received' => [$item->id => 0],
        ]);

        $response->assertSessionHasErrors('received');
        $this->assertSame('Approved', $po->fresh()->status);
        $this->assertSame(0, StockRecord::count());
    }

    // Receiving more than was ordered must be refused
    public function test_receive_form_rejects_more_than_was_ordered(): void
    {
        $milk = $this->makeIngredient(['name' => 'Milk', 'quantity' => 2]);
        $po   = $this->approvedOrder([$milk], 10);
        $item = $po->items()->first();

        $response = $this->actingAs($this->user)->post(route('purchase-orders.receive', $po), [
            'received' => [$item->id => 11],
        ]);

        $response->assertSessionHasErrors('received.' . $item->id);
        $this->assertSame('Approved', $po->fresh()->status);
        $this->assertSame(0, StockRecord::count());
    }
}
