<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IngredientMonthFilterTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $category;
    private Supplier $supplier;
    private string $pastMonth;
    private string $nextMonth;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user     = User::factory()->create();
        $this->category = Category::create(['name' => 'Dairy']);
        $this->supplier = Supplier::create(['name' => 'Fresh Valley Dairy']);

        // Two whole months away, so every day in that month is safely in the past
        $this->pastMonth = now()->subMonthsNoOverflow(2)->format('Y-m');
        $this->nextMonth = now()->addMonthsNoOverflow(1)->format('Y-m');

        $this->makeIngredient('Old Milk', $this->pastMonth . '-10');
        $this->makeIngredient('Old Butter', $this->pastMonth . '-20');
        $this->makeIngredient('Future Beans', $this->nextMonth . '-15');
    }

    private function makeIngredient(string $name, string $expiry, float $qty = 10, float $low = 3): Ingredient
    {
        return Ingredient::create([
            'name'            => $name,
            'unit'            => 'kg',
            'quantity'        => $qty,
            'low_stock_level' => $low,
            'expiry_date'     => $expiry,
            'category_id'     => $this->category->id,
            'supplier_id'     => $this->supplier->id,
        ]);
    }

    // Only ingredients expiring in the chosen month are listed
    public function test_month_filter_shows_only_that_month(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('ingredients.index', ['month' => $this->pastMonth]));

        $response->assertOk();
        $response->assertViewHas('ingredients', function ($ingredients) {
            return $ingredients->total() === 2
                && $ingredients->every(fn ($i) => str_starts_with($i->expiry_date, $this->pastMonth));
        });
    }

    // The month filter combines with the status filter
    public function test_month_filter_combines_with_status(): void
    {
        $expired = $this->actingAs($this->user)
            ->get(route('ingredients.index', [
                'month'  => $this->pastMonth,
                'status' => 'Expired',
            ]));

        $expired->assertViewHas('ingredients', fn ($ingredients) => $ingredients->total() === 2);

        $ok = $this->actingAs($this->user)
            ->get(route('ingredients.index', [
                'month'  => $this->nextMonth,
                'status' => 'Expired',
            ]));

        $ok->assertViewHas('ingredients', fn ($ingredients) => $ingredients->total() === 0);
    }

    // An invalid month value is ignored instead of breaking the page
    public function test_invalid_month_is_ignored(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('ingredients.index', ['month' => 'not-a-month']));

        $response->assertOk();
        $response->assertViewHas('ingredients', fn ($ingredients) => $ingredients->total() === 3);
    }

    // The chosen month stays on the pagination links
    public function test_month_value_survives_pagination(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            $this->makeIngredient('Old Item ' . $i, $this->pastMonth . '-15');
        }

        $response = $this->actingAs($this->user)
            ->get(route('ingredients.index', ['month' => $this->pastMonth]));

        $response->assertViewHas('ingredients', function ($ingredients) {
            return $ingredients->total() === 17
                && $ingredients->count() === 15
                && $ingredients->lastPage() === 2;
        });

        $response->assertSee('month=' . $this->pastMonth, false);
    }
}
