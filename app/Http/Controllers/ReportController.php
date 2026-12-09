<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;

class ReportController extends Controller
{
        // Show the three counts, each one links to a report
    public function index()
    {
        $today     = now()->toDateString();
        $weekAhead = now()->addDays(7)->toDateString();

        $expired      = Ingredient::where('expiry_date', '<', $today)->count();
        $expiringSoon = Ingredient::whereBetween('expiry_date', [$today, $weekAhead])->count();
        $lowStock     = Ingredient::whereDate('expiry_date', '>', $weekAhead)
            ->whereColumn('quantity', '<=', 'low_stock_level')
            ->count();

        return view('reports.index', compact('expired', 'expiringSoon', 'lowStock'));
    }

    // List items at or below the low stock level, biggest shortfall first
    // List items at or below the low stock level, biggest shortfall first
    public function lowStock(Request $request)
    {
        $weekAhead = now()->addDays(7)->toDateString();

        $query = Ingredient::with('category')
            ->whereDate('expiry_date', '>', $weekAhead)
            ->whereColumn('quantity', '<=', 'low_stock_level')
            ->orderByRaw('(low_stock_level - quantity) desc')
            ->orderBy('name');

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $ingredients = $query->get();
        $categories  = Category::orderBy('name')->get();

        return view('reports.low-stock', compact('ingredients', 'categories'));
    }

    // List items that expire within N days (expired ones first), oldest date first
    public function expiring(Request $request)
    {
        $days = (int) $request->input('days', 7);
        if ($days < 1) {
            $days = 7;
        }

        $ingredients = Ingredient::with('category')
            ->where('expiry_date', '<=', now()->addDays($days)->toDateString())
            ->orderBy('expiry_date')
            ->get();

        return view('reports.expiring', compact('ingredients', 'days'));
    }
}