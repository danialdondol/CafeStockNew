@extends('layouts.app')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'       => 'Stock log',
        'subtitle'    => 'Every stock movement, newest first',
        'actionLabel' => 'Record stock',
        'actionUrl'   => route('stock-records.create'),
    ])

    @include('partials.flash')

    <form method="GET" action="{{ route('stock-records.index') }}" class="row g-2 mb-3">
        <div class="col-md-5">
            <select name="ingredient_id" class="form-select">
                <option value="">All ingredients</option>
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}"
                        {{ (string) request('ingredient_id') === (string) $ingredient->id ? 'selected' : '' }}>
                        {{ $ingredient->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">In and Out</option>
                <option value="In" {{ request('type') === 'In' ? 'selected' : '' }}>In</option>
                <option value="Out" {{ request('type') === 'Out' ? 'selected' : '' }}>Out</option>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('stock-records.index') }}" class="btn btn-link">Clear</a>
            <a href="{{ route('stock-records.pdf', request()->only('ingredient_id', 'type')) }}" class="btn btn-outline-secondary">Export PDF</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Type</th>
                        <th class="text-end">Amount</th>
                        <th>Reason</th>
                        <th>Recorded</th>
                        <th>By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $record->ingredient->name }}</td>
                            <td>
                                <span class="badge {{ $record->type === 'In' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $record->type }}
                                </span>
                            </td>
                            <td class="text-end">
                                {{ $record->type === 'In' ? '+' : '-' }}{{ $record->amount + 0 }}
                                {{ $record->ingredient->unit }}
                            </td>
                            <td>{{ ucfirst(str_replace('_', ' ', $record->reason)) }}</td>
                            <td>{{ $record->recorded_at->format('d M Y, H:i') }}</td>
                            <td>{{ $record->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No stock records yet. Record the first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $records->links() }}
    </div>

</div>
@endsection