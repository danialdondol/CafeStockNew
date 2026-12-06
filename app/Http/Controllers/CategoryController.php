<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Show every category with how many ingredients each one holds
    public function index()
    {
        $categories = Category::orderBy('name')->get();

        // Count ingredients per category without needing the Ingredient model
        $counts = DB::table('ingredients')
            ->select('category_id', DB::raw('count(*) as total'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        return view('categories.index', compact('categories', 'counts'));
    }

    // Show the empty form for a new category
    public function create()
    {
        return view('categories.create');
    }

    // Check the form and save the new category
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Give the category a name.',
            'name.unique'   => 'You already have a category with that name. Try a different one.',
            'name.max'      => 'That name is too long. Keep it under 255 characters.',
        ]);

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category "' . $data['name'] . '" added.');
    }

    // Show the form filled with an existing category
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Check the form and save the changes
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                // Ignore this row, otherwise editing without renaming looks like a duplicate
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => ['nullable', 'string'],
        ], [
            'name.required' => 'Give the category a name.',
            'name.unique'   => 'Another category already uses that name.',
        ]);

        $category->update($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category "' . $category->name . '" updated.');
    }

    // Delete a category, but only if no ingredients still use it
    public function destroy(Category $category)
    {
        $used = DB::table('ingredients')
            ->where('category_id', $category->id)
            ->count();

        if ($used > 0) {
            return redirect()
                ->route('categories.index')
                ->with('error', $category->name . ' still has ' . $used
                    . ' ingredients. Move or delete them first.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category "' . $category->name . '" deleted.');
    }
}