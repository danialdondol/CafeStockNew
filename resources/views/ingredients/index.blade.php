@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Ingredients</h2>
        <a href="{{ route('ingredients.create') }}" class="btn btn-primary">Add Ingredient</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Search and filters --}}
    <form method="GET" action="{{ route('ingredients.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control"
                   placeholder="Search name" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="supplier_id" class="form-select">
                <option value="">All suppliers</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}"
                        {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach(['Expired', 'Expiring soon', 'Low stock', 'OK'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                        {{ $s }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>

    {{-- Table --}}
    @php
        $badge = ['Expired' => 'bg-danger', 'Expiring soon' => 'bg-warning',
                  'Low stock' => 'bg-primary', 'OK' => 'bg-success'];
    @endphp

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Expiry date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingredients as $ingredient)
                <tr>
                    <td>{{ $ingredient->name }}</td>
                    <td>{{ $ingredient->category->name ?? '-' }}</td>
                    <td>{{ $ingredient->quantity }} {{ $ingredient->unit }}</td>
                    <td>{{ $ingredient->expiry_date }}</td>
                    <td>
                        <span class="badge {{ $badge[$ingredient->status()] }}">
                            {{ $ingredient->status() }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('ingredients.show', $ingredient) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this ingredient?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No ingredients found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $ingredients->links() }}

</div>
@endsection