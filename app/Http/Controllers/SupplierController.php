<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    // Show every supplier, sorted by name
    public function index()
    {
        $suppliers = Supplier::orderBy('name')->get();

        return view('suppliers.index', compact('suppliers'));
    }

    // Show the empty form for a new supplier
    public function create()
    {
        return view('suppliers.create');
    }

    // Check the form and save the new supplier
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255', 'unique:suppliers,name'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'email'          => ['nullable', 'email', 'max:255'],
        ], [
            'name.required' => 'Give the supplier a name.',
            'name.unique'   => 'You already have a supplier with that name. Try a different one.',
            'name.max'      => 'That name is too long. Keep it under 255 characters.',
            'email.email'   => 'Enter a valid email address.',
        ]);

        Supplier::create($data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier "' . $data['name'] . '" added.');
    }

    // Show the form filled with an existing supplier
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // Check the form and save the changes
    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                // Ignore this row, otherwise editing without renaming looks like a duplicate
                Rule::unique('suppliers', 'name')->ignore($supplier->id),
            ],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'email'          => ['nullable', 'email', 'max:255'],
        ], [
            'name.required' => 'Give the supplier a name.',
            'name.unique'   => 'Another supplier already uses that name.',
            'email.email'   => 'Enter a valid email address.',
        ]);

        $supplier->update($data);

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier "' . $supplier->name . '" updated.');
    }

    // Delete a supplier
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier "' . $supplier->name . '" deleted.');
    }
}