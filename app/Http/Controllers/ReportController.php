<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // One page: summary cards for each status, then a filtered table
    public function index(Request $request)
    {
        $days = (int) $request->input('days', 7);
        if (! in_array($days, [7, 14, 30], true)) {
            $days = 7;
        }

        $all = Ingredient::with('category')->get();

        // Count every ingredient once, using the same status rule as the badges
        $counts = [
            'Expired'       => 0,
            'Expiring soon' => 0,
            'Low stock'     => 0,
            'OK'            => 0,
        ];

        foreach ($all as $ingredient) {
            $counts[$ingredient->status($days)]++;
        }

        $ingredients = $all;

        if ($request->filled('category_id')) {
            $ingredients = $ingredients->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $ingredients = $ingredients->filter(
                fn ($ingredient) => $ingredient->status($days) === $request->status
            );
        }

        $categories = Category::orderBy('name')->get();

        return view('reports.index', compact('counts', 'ingredients', 'categories', 'days'));
    }
}