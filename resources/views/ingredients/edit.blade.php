@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">Edit Ingredient</h2>

    <form action="{{ route('ingredients.update', $ingredient) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $ingredient->name) }}">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Unit</label>
            <select name="unit" class="form-select">
                <option value="">Choose a unit</option>
                @foreach(['kg', 'litre', 'pcs', 'pack'] as $u)
                    <option value="{{ $u }}" {{ old('unit', $ingredient->unit) == $u ? 'selected' : '' }}>{{ $u }}</option>
                @endforeach
            </select>
            @error('unit') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" step="any" name="quantity" class="form-control" value="{{ old('quantity', $ingredient->quantity) }}">
            @error('quantity') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Low stock level</label>
            <input type="number" step="any" name="low_stock_level" class="form-control" value="{{ old('low_stock_level', $ingredient->low_stock_level) }}">
            @error('low_stock_level') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Expiry date</label>
            <input type="date" name="expiry_date" class="form-control" value="{{ old('expiry_date', $ingredient->expiry_date) }}">
            @error('expiry_date') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">Choose a category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $ingredient->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Supplier</label>
            <select name="supplier_id" class="form-select">
                <option value="">Choose a supplier</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $ingredient->supplier_id) == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
            @error('supplier_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('ingredients.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

</div>
@endsection