<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    private StockService $service;
    private User $user;
    private Ingredient $ingredient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(StockService::class);
        $this->user = User::factory()->create();

        $category = Category::create(['name' => 'Dairy']);
        $supplier = Supplier::create(['name' => 'Fresh Valley Dairy']);

        $this->ingredient = Ingredient::create([
            'name' => 'Whole Milk',
            'unit' => 'litre',
            'quantity' => 10,
            'low_stock_level' => 3,
            'expiry_date' => now()->addDays(30)->toDateString(),
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
        ]);
    }

    // An In record adds to the quantity and stores who recorded it
    public function test_an_in_record_raises_the_quantity(): void
    {
        $record = $this->service->record([
            'ingredient_id' => $this->ingredient->id,
            'type' => 'In',
            'amount' => 5,
            'reason' => 'delivery_received',
            'recorded_at' => now(),
        ], $this->user->id);

        $this->assertEquals(15, (float) $this->ingredient->fresh()->quantity);
        $this->assertSame($this->user->id, $record->user_id);
        $this->assertDatabaseCount('stock_records', 1);
    }

    // An Out record subtracts from the quantity
    public function test_an_out_record_lowers_the_quantity(): void
    {
        $this->service->record([
            'ingredient_id' => $this->ingredient->id,
            'type' => 'Out',
            'amount' => 3,
            'reason' => 'used_in_kitchen',
            'recorded_at' => now(),
        ], $this->user->id);

        $this->assertEquals(7, (float) $this->ingredient->fresh()->quantity);
        $this->assertDatabaseCount('stock_records', 1);
    }

    // An Out larger than the stock on hand is refused and nothing is written
    public function test_an_out_larger_than_the_stock_is_refused(): void
    {
        try {
            $this->service->record([
                'ingredient_id' => $this->ingredient->id,
                'type' => 'Out',
                'amount' => 11,
                'reason' => 'used_in_kitchen',
                'recorded_at' => now(),
            ], $this->user->id);

            $this->fail('Expected a ValidationException for an oversized Out.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('amount', $e->errors());
        }

        $this->assertEquals(10, (float) $this->ingredient->fresh()->quantity);
        $this->assertDatabaseCount('stock_records', 0);
    }

    // When the service is used inside an outer transaction, a later failure rolls back earlier records too
    public function test_an_outer_transaction_rolls_back_every_record(): void
    {
        try {
            DB::transaction(function () {
                $this->service->record([
                    'ingredient_id' => $this->ingredient->id,
                    'type' => 'In',
                    'amount' => 5,
                    'reason' => 'delivery_received',
                    'recorded_at' => now(),
                ], $this->user->id);

                $this->service->record([
                    'ingredient_id' => $this->ingredient->id,
                    'type' => 'Out',
                    'amount' => 999,
                    'reason' => 'used_in_kitchen',
                    'recorded_at' => now(),
                ], $this->user->id);
            });

            $this->fail('Expected the outer transaction to fail.');
        } catch (ValidationException $e) {
            // Expected: the oversized Out aborts the whole transaction.
        }

        $this->assertDatabaseCount('stock_records', 0);
        $this->assertEquals(10, (float) $this->ingredient->fresh()->quantity);
    }
}
