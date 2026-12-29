<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;

class IngredientController extends Controller
{
    // Show the list with search, filters and pages
    public function index(Request $request)
    {
        $query = Ingredient::with(['category'])->orderBy('name');

        if ($search = $request->search) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('month') && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
            // month comes as YYYY-MM; filter the whole calendar month
            $start = Carbon::createFromFormat('Y-m-d', $request->month . '-01')->startOfMonth();
            $query->whereBetween('expiry_date', [
                $start->toDateString(),
                $start->copy()->endOfMonth()->toDateString(),
            ]);
        }

        if ($request->status) {
            // Status is worked out in PHP, so get all rows first, then filter
            $all  = $query->get()->filter(fn($i) => $i->status() === $request->status);
            $page = LengthAwarePaginator::resolveCurrentPage();

            $ingredients = new LengthAwarePaginator(
                $all->forPage($page, 15)->values(),
                $all->count(),
                15,
                $page,
                ['path' => $request->url(), 'query' => $request->query()]
            );
        } else {
            $ingredients = $query->paginate(15)->withQueryString();
        }

        $categories = Category::orderBy('name')->get();
        $suppliers  = DB::table('suppliers')->orderBy('name')->get();

        return view('ingredients.index', compact('ingredients', 'categories', 'suppliers'));
    }

    // Show an empty form
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers  = DB::table('suppliers')->orderBy('name')->get();

        return view('ingredients.create', compact('categories', 'suppliers'));
    }

    // Check the form and save a new ingredient
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255|unique:ingredients,name',
            'unit'            => 'required|in:kg,litre,pcs,pack',
            'quantity'        => 'required|numeric|min:0',
            'low_stock_level' => 'required|numeric|min:0',
            'expiry_date'     => 'required|date',
            'category_id'     => 'required|exists:categories,id',
            'supplier_id'     => 'required|exists:suppliers,id',
        ], [
            'name.required'            => 'Give the ingredient a name.',
            'name.unique'              => 'You already have an ingredient called ' . $request->name . '.',
            'unit.required'            => 'Choose a unit.',
            'quantity.required'        => 'Enter how much stock you have.',
            'low_stock_level.required' => 'Enter the low stock level.',
            'expiry_date.required'     => 'Choose an expiry date.',
            'category_id.required'     => 'Choose a category.',
            'supplier_id.required'     => 'Choose a supplier.',
        ]);

        Ingredient::create($data);

        return redirect()->route('ingredients.index')->with('success', 'Ingredient added.');
    }

    // Show one ingredient
    public function show(Ingredient $ingredient)
    {
        return view('ingredients.show', compact('ingredient'));
    }


    // Show a filled form
    public function edit(Ingredient $ingredient)
    {
        $categories = Category::orderBy('name')->get();
        $suppliers  = DB::table('suppliers')->orderBy('name')->get();

        return view('ingredients.edit', compact('ingredient', 'categories', 'suppliers'));
    }

    // Check the form and save the changes
    public function update(Request $request, Ingredient $ingredient)
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255|unique:ingredients,name,' . $ingredient->id,
            'unit'            => 'required|in:kg,litre,pcs,pack',
            'quantity'        => 'required|numeric|min:0',
            'low_stock_level' => 'required|numeric|min:0',
            'expiry_date'     => 'required|date',
            'category_id'     => 'required|exists:categories,id',
            'supplier_id'     => 'required|exists:suppliers,id',
        ], [
            'name.required'            => 'Give the ingredient a name.',
            'name.unique'              => 'You already have an ingredient called ' . $request->name . '.',
            'unit.required'            => 'Choose a unit.',
            'quantity.required'        => 'Enter how much stock you have.',
            'low_stock_level.required' => 'Enter the low stock level.',
            'expiry_date.required'     => 'Choose an expiry date.',
            'category_id.required'     => 'Choose a category.',
            'supplier_id.required'     => 'Choose a supplier.',
        ]);

        $ingredient->update($data);

        return redirect()->route('ingredients.index')->with('success', 'Ingredient updated.');
    }

    // Delete, but refuse if stock records exist
    public function destroy(Ingredient $ingredient)
    {
        $used = DB::table('stock_records')->where('ingredient_id', $ingredient->id)->count();

        if ($used > 0) {
            return redirect()->route('ingredients.index')
                ->with('error', $ingredient->name . ' has ' . $used . ' stock records, so it cannot be deleted.');
        }

        $ingredient->delete();

        return redirect()->route('ingredients.index')->with('success', 'Ingredient deleted.');
    }
        
    
    }