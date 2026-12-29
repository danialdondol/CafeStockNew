<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $dairy;
    private Category $bakery;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user     = User::factory()->create();
        $this->dairy    = Category::create(['name' => 'Dairy']);
        $this->bakery   = Category::create(['name' => 'Bakery']);
        $this->supplier = Supplier::create(['name' => 'Fresh Valley Dairy']);

        // one ingredient of each status
        $this->makeIngredient('Expired Milk', $this->dairy, now()->subDay()->toDateString(), 5, 3);
        $this->makeIngredient('Soon Butter', $this->dairy, now()->addDays(3)->toDateString(), 5, 3);
        $this->makeIngredient('Low Cheese', $this->bakery, now()->addDays(30)->toDateString(), 1, 3);
        $this->makeIngredient('OK Beans', $this->bakery, now()->addDays(120)->toDateString(), 10, 3);
    }

    private function makeIngredient(string $name, Category $category, string $expiry, float $qty, float $low): Ingredient
    {
        return Ingredient::create([
            'name'            => $name,
            'unit'            => 'kg',
            'quantity'        => $qty,
            'low_stock_level' => $low,
            'expiry_date'     => $expiry,
            'category_id'     => $category->id,
            'supplier_id'     => $this->supplier->id,
        ]);
    }

    // Guests are sent to the login page
    public function test_reports_page_requires_login(): void
    {
        $this->get(route('reports.index'))->assertRedirect(route('login'));
    }

    // The four summary cards count every ingredient by the shared status rule
    public function test_summary_counts_all_four_statuses(): void
    {
        $response = $this->actingAs($this->user)->get(route('reports.index'));

        $response->assertOk();
        $response->assertViewHas('counts', fn ($counts) => $counts == [
            'Expired'       => 1,
            'Expiring soon' => 1,
            'Low stock'     => 1,
            'OK'            => 1,
        ]);
    }

    // With no filter the table lists every ingredient
    public function test_no_filter_lists_every_ingredient(): void
    {
        $response = $this->actingAs($this->user)->get(route('reports.index'));

        $response->assertViewHas('ingredients', fn ($ingredients) => $ingredients->count() === 4);
    }

    // Status filter narrows the table
    public function test_status_filter_shows_only_that_status(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('reports.index', ['status' => 'Expired']));

        $response->assertViewHas('ingredients', function ($ingredients) {
            return $ingredients->count() === 1
                && $ingredients->first()->name === 'Expired Milk';
        });
    }

    // Category filter narrows the table
    public function test_category_filter_shows_only_that_category(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('reports.index', ['category_id' => $this->bakery->id]));

        $response->assertViewHas('ingredients', function ($ingredients) {
            return $ingredients->count() === 2
                && $ingredients->every(fn ($i) => $i->category_id === $this->bakery->id);
        });
    }

    // Status and category filters combine
    public function test_status_and_category_filters_combine(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('reports.index', [
                'status'      => 'Low stock',
                'category_id' => $this->bakery->id,
            ]));

        $response->assertViewHas('ingredients', function ($ingredients) {
            return $ingredients->count() === 1
                && $ingredients->first()->name === 'Low Cheese';
        });
    }

    // Old report URLs redirect to the combined page
    public function test_old_report_urls_redirect_to_the_new_page(): void
    {
        $this->actingAs($this->user)
            ->get(route('reports.low-stock'))
            ->assertRedirect(route('reports.index', ['status' => 'Low stock']));

        $this->actingAs($this->user)
            ->get(route('reports.expiring'))
            ->assertRedirect(route('reports.index', ['status' => 'Expiring soon', 'days' => 7]));
    }

        // The table is paginated, and active filters stay on the page links
    public function test_results_are_paginated_and_filters_survive_paging(): void
    {
        // 12 more expired items, so the filtered list runs past one page
        for ($i = 1; $i <= 12; $i++) {
            $this->makeIngredient('Expired ' . $i, $this->dairy, now()->subDay()->toDateString(), 5, 3);
        }

        $pageOne = $this->actingAs($this->user)
            ->get(route('reports.index', ['status' => 'Expired']));

        $pageOne->assertViewHas('ingredients', function ($paginator) {
            return $paginator->count() === 10
                && $paginator->total() === 13
                && $paginator->lastPage() === 2;
        });
        $pageOne->assertSee('status=Expired', false);

        $pageTwo = $this->actingAs($this->user)
            ->get(route('reports.index', ['status' => 'Expired', 'page' => 2]));

        $pageTwo->assertViewHas('ingredients', fn ($paginator) => $paginator->count() === 3);
    }

    // Days narrows the table to items expiring within that window
    public function test_days_filter_limits_results_to_expiry_window(): void
    {
        // Expired Milk (-1 day) and Soon Butter (+3 days) are inside 7 days
        $this->actingAs($this->user)
            ->get(route('reports.index', ['days' => 7]))
            ->assertViewHas('ingredients', fn ($paginator) => $paginator->total() === 2);

        // Low Cheese expires in 30 days, so it joins at 30 days
        $this->actingAs($this->user)
            ->get(route('reports.index', ['days' => 30]))
            ->assertViewHas('ingredients', fn ($paginator) => $paginator->total() === 3);

        // Without days every ingredient is listed
        $this->actingAs($this->user)
            ->get(route('reports.index'))
            ->assertViewHas('ingredients', fn ($paginator) => $paginator->total() === 4);
    }

    // Changing days does not change the status rule or the summary cards
    public function test_days_filter_does_not_change_status_counts(): void
    {
        $response = $this->actingAs($this->user)
            ->get(route('reports.index', ['status' => 'Expiring soon', 'days' => 30]));

        $response->assertViewHas('counts', fn ($counts) => $counts == [
            'Expired'       => 1,
            'Expiring soon' => 1,
            'Low stock'     => 1,
            'OK'            => 1,
        ]);

        // Low Cheese expires in 30 days but its status stays Low stock (7-day rule)
        $response->assertViewHas('ingredients', function ($paginator) {
            return $paginator->total() === 1
                && $paginator->first()->name === 'Soon Butter';
        });
    }
}
