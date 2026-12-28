@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'       => 'Reports',
        'subtitle'    => 'Expired, expiring soon and low stock at a glance',
        'actionLabel' => 'Purchase orders →',
        'actionUrl'   => route('purchase-orders.index'),
    ])

    {{-- 4 kad ringkasan --}}
    <div class="row g-3 mb-4">
        @foreach (['Expired', 'Expiring soon', 'Low stock', 'OK'] as $status)
            <div class="col-6 col-xl-3">
                <a href="{{ route('reports.index', ['status' => $status]) }}"
                   class="text-decoration-none">
                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">{{ $status }}</span>
                        </div>
                        <div class="stat-number">{{ $counts[$status] ?? 0 }}</div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

        {{-- Borang filter --}}
    <form method="GET" action="{{ route('reports.index') }}" class="row g-2 filter-bar mb-3">
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['Expired', 'Expiring soon', 'Low stock', 'OK'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>
                        {{ $s }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories ?? [] as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <select name="days" class="form-select">
                @foreach ([7, 14, 30] as $d)
                    <option value="{{ $d }}" {{ ($days ?? 7) == $d ? 'selected' : '' }}>
                        Next {{ $d }} days
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    {{-- Jadual hasil --}}
    <div class="table-scroll">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Expiry date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ingredients ?? [] as $ingredient)
                    <tr>
                        <td>{{ $ingredient->name }}</td>
                        <td>{{ $ingredient->category->name ?? '-' }}</td>
                        <td>{{ $ingredient->quantity }} {{ $ingredient->unit }}</td>
                        <td>{{ $ingredient->expiry_date }}</td>
                        <td>
                            @include('partials.status-badge', ['status' => $ingredient->status()])
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="table-empty">No ingredients match these filters.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

        {{ $ingredients->links() }}
        

</div>
@endsection