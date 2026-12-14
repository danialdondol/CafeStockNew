@extends('layouts.app')

@section('content')
<div class="container">

    <div class="page-head">
        <div class="page-head__text">
            <h1 class="page-head__title">Low stock report</h1>
            <p class="page-head__sub">{{ $ingredients->count() }} items at or below their low stock level</p>
        </div>

        <div class="page-head__actions">
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Back</a>

            @if (Route::has('purchase-orders.generate'))
                <form method="POST" action="{{ route('purchase-orders.generate') }}">
                    @csrf
                    <button class="btn btn-primary">Generate purchase orders</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Category filter --}}
    <form method="GET" action="{{ route('reports.low-stock') }}" class="row g-2 mb-3">
        <div class="col-md-4">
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
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>

    <div class="table-scroll">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Low stock level</th>
                <th>Shortfall</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingredients as $ingredient)
                <tr>
                    <td>{{ $ingredient->name }}</td>
                    <td>{{ $ingredient->category->name ?? '-' }}</td>
                    <td>{{ $ingredient->quantity }} {{ $ingredient->unit }}</td>
                    <td>{{ $ingredient->low_stock_level }} {{ $ingredient->unit }}</td>
                    <td>{{ $ingredient->low_stock_level - $ingredient->quantity }} {{ $ingredient->unit }}</td>
                    <td>
                        @include('partials.status-badge', ['status' => $ingredient->status()])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="table-empty">No low stock items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

</div>
@endsection
