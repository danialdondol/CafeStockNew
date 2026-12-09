<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the dashboard summary.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $today = Carbon::today();
        $weekAhead = $today->copy()->addDays(7);

        $total = Ingredient::count();

        $expired = Ingredient::whereDate('expiry_date', '<', $today)->count();

        $expiringSoon = Ingredient::whereDate('expiry_date', '>=', $today)
            ->whereDate('expiry_date', '<=', $weekAhead)
            ->count();

        $lowStock = Ingredient::whereDate('expiry_date', '>', $weekAhead)
            ->whereColumn('quantity', '<=', 'low_stock_level')
            ->count();

        $soonestExpiring = Ingredient::with('category')
            ->orderBy('expiry_date')
            ->take(5)
            ->get();

        return view('home', compact('total', 'expired', 'expiringSoon', 'lowStock', 'soonestExpiring'));
    }
}
