@extends('layouts.app')

@section('title', 'Ingredients')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title' => 'Ingredients',
        'subtitle' => $ingredients->total() . ' ingredients in the pantry',
        'actionLabel' => 'Add Ingredient',
        'actionUrl' => route('ingredients.create'),
    ])

    @include('partials.flash')

    {{-- Search and filters --}}
    <form method="GET" action="{{ route('ingredients.index') }}" class="row g-2 filter-bar">
        <div class="col-md-2">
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
        <div class="col-md-2">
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
            <input type="month" name="month" class="form-control"
                   value="{{ request('month') }}" title="Expiry month (YYYY-MM)" aria-label="Expiry month (YYYY-MM)">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill">Filter</button>
            <a href="{{ route('ingredients.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    {{-- Table --}}
    <div class="table-scroll">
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
                        @include('partials.status-badge', ['status' => $ingredient->status()])
                    </td>
                    <td>
                        <div class="row-actions">
                            <a href="{{ route('ingredients.show', $ingredient) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST"
                                  x-data @submit="if (!confirm('Delete this ingredient?')) $event.preventDefault()">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="table-empty">No ingredients found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    {{ $ingredients->links() }}

</div>
@endsection
