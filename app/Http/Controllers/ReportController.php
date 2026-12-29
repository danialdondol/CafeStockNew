<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportController extends Controller
{
    // One page: summary cards for each status, then a filtered, paginated table
    public function index(Request $request)
    {
        // Optional expiry window filter (days) - separate from the status rule
        $days = (int) $request->input('days');
        if (! in_array($days, [7, 14, 30], true)) {
            $days = null;
        }

        $all = Ingredient::with('category')->orderBy('name')->get();

        // Count every ingredient once, using the same status rule as the badges
        $counts = [
            'Expired'       => 0,
            'Expiring soon' => 0,
            'Low stock'     => 0,
            'OK'            => 0,
        ];

        foreach ($all as $ingredient) {
            $counts[$ingredient->status()]++;
        }

        $ingredients = $all;

        if ($request->filled('category_id')) {
            $ingredients = $ingredients->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $ingredients = $ingredients->filter(
                fn ($ingredient) => $ingredient->status() === $request->status
            );
        }

        if ($days !== null) {
            $cutoff = now()->addDays($days)->toDateString();
            $ingredients = $ingredients->filter(
                fn ($ingredient) => $ingredient->expiry_date <= $cutoff
            );
        }

        $categories = Category::orderBy('name')->get();

        // Paginate the filtered list, keeping any active filters on the page links
        $page = LengthAwarePaginator::resolveCurrentPage();

        $ingredients = new LengthAwarePaginator(
            $ingredients->values()->forPage($page, 10)->values(),
            $ingredients->count(),
            10,
            $page,
            [
                'path'  => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('reports.index', compact('counts', 'ingredients', 'categories', 'days'));
    }
}
