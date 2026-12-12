{{--
    Status badge for an ingredient.
    Expects: $status - 'Expired' | 'Expiring soon' | 'Low stock' | 'OK' | 'Draft' | 'Approved' | 'Received'
    Usage:   @include('partials.status-badge', ['status' => $ingredient->status()])

    The colours themselves are set once in app.scss; this partial only decides
    which class applies, so a new status is added in one place.
--}}
@php
    $statusClasses = [
        'Expired' => 'bg-danger',
        'Expiring soon' => 'bg-warning',
        'Low stock' => 'bg-primary',
        'OK' => 'bg-success',
        'Draft' => 'bg-secondary',
        'Approved' => 'bg-primary',
        'Received' => 'bg-success',
    ];

    $status = $status ?? 'Unknown';
    $statusClass = $statusClasses[$status] ?? 'bg-secondary';
@endphp
<span class="badge {{ $statusClass }}">{{ $status }}</span>
