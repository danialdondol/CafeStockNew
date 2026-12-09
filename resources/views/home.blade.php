@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dash-head">
        <p class="app-lead mb-0">A quick read on the pantry before service.</p>

        <div class="d-flex flex-wrap gap-2">
            @if (Route::has('ingredients.index'))
                <a href="{{ route('ingredients.index') }}" class="btn btn-outline-secondary btn-sm">View ingredients</a>
            @endif
            @if (Route::has('ingredients.create'))
                <a href="{{ route('ingredients.create') }}" class="btn btn-primary btn-sm">Add ingredient</a>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Total ingredients</span>
                    <span class="stat-icon stat-icon--green">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M21 8l-9-5-9 5 9 5 9-5z"/>
                            <path d="M3 8v8l9 5 9-5V8"/>
                            <path d="M12 13v8"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-number">{{ $total }}</div>
                <div class="stat-foot">Everything currently tracked</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Expired</span>
                    <span class="stat-icon stat-icon--red">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M9 9l6 6M15 9l-6 6"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-number">{{ $expired }}</div>
                <div class="stat-foot">Past their expiry date</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Expiring soon</span>
                    <span class="stat-icon stat-icon--vanilla">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-number">{{ $expiringSoon }}</div>
                <div class="stat-foot">Within the next seven days</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-top">
                    <span class="stat-label">Low stock</span>
                    <span class="stat-icon stat-icon--flame">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v6M12 16.5v.5"/>
                        </svg>
                    </span>
                </div>
                <div class="stat-number">{{ $lowStock }}</div>
                <div class="stat-foot">At or below reorder level</div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2 class="panel-title">Soonest expiry</h2>
                <p class="panel-sub">Five ingredients closest to their expiry date.</p>
            </div>

            @if (Route::has('ingredients.index'))
                <a href="{{ route('ingredients.index') }}" class="text-decoration-none small">All ingredients →</a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Expiry</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($soonestExpiring as $ingredient)
                        @php
                            $status = $ingredient->status();
                            $badge = [
                                'Expired' => 'bg-danger',
                                'Expiring soon' => 'bg-warning',
                                'Low stock' => 'bg-primary',
                                'OK' => 'bg-success',
                            ][$status] ?? 'bg-success';
                        @endphp
                        <tr>
                            <td class="fw-semibold">
                                @if (Route::has('ingredients.show'))
                                    <a href="{{ route('ingredients.show', $ingredient) }}" class="text-decoration-none">{{ $ingredient->name }}</a>
                                @else
                                    {{ $ingredient->name }}
                                @endif
                            </td>
                            <td class="text-muted">{{ $ingredient->category?->name ?? '—' }}</td>
                            <td>{{ (float) $ingredient->quantity }} {{ $ingredient->unit }}</td>
                            <td>{{ \Carbon\Carbon::parse($ingredient->expiry_date)->format('d M Y') }}</td>
                            <td><span class="badge {{ $badge }}">{{ $status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No ingredients with an expiry date yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
