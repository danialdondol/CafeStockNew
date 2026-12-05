@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Stock log</h4>
        <a href="{{ route('stock.create') }}" class="btn btn-primary">Record stock</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('stock.index') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="ingredient_id" class="form-select">
                <option value="">All ingredients</option>
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}" {{ request('ingredient_id') == $ingredient->id ? 'selected' : '' }}>
                        {{ $ingredient->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="type" class="form-select">
                <option value="">In and Out</option>
                <option value="In" {{ request('type') == 'In' ? 'selected' : '' }}>In</option>
                <option value="Out" {{ request('type') == 'Out' ? 'selected' : '' }}>Out</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="reason" class="form-select">
                <option value="">All reasons</option>
                <option value="delivery_received" {{ request('reason') == 'delivery_received' ? 'selected' : '' }}>Delivery received</option>
                <option value="used_in_kitchen" {{ request('reason') == 'used_in_kitchen' ? 'selected' : '' }}>Used in kitchen</option>
                <option value="wasted_or_expired" {{ request('reason') == 'wasted_or_expired' ? 'selected' : '' }}>Wasted or expired</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Ingredient</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Reason</th>
                    <th>Recorded by</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($record->recorded_at)->format('d M Y, H:i') }}</td>
                        <td>{{ $record->ingredient->name }}</td>
                        <td>
                            @if ($record->type === 'In')
                                <span class="text-success fw-bold">+ In</span>
                            @else
                                <span class="text-danger fw-bold">&minus; Out</span>
                            @endif
                        </td>
                        <td>{{ $record->amount + 0 }} {{ $record->ingredient->unit }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $record->reason)) }}</td>
                        <td>{{ $record->user->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No stock records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $records->links() }}
</div>
@endsection