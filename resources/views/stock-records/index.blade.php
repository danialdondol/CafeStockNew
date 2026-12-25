@extends('layouts.app')

@section('content')
<div class="container">

    <div class="page-head">
        <div class="page-head__text">
            <h1 class="page-head__title">Stock log</h1>
            <p class="page-head__sub">Every stock movement, newest first</p>
        </div>

        <div class="page-head__actions">
            <a href="{{ route('stock-records.pdf', request()->only('ingredient_id', 'type')) }}" class="btn btn-outline-dark">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="me-1">
                    <path d="M8 2v8M4.5 7 8 10.5 11.5 7M3 13.5h10"/>
                </svg>
                Export PDF
            </a>
            <a href="{{ route('stock-records.create') }}" class="btn btn-primary">Record stock</a>
        </div>
    </div>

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
        </div>
    </form>

    <div class="card">
        <div class="table-scroll">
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
                            <td colspan="6" class="table-empty">No stock records yet. Record the first one.</td>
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