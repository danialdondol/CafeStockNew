@extends('layouts.app')

@section('title', $order->po_number)

@section('content')
<div class="container">

    <div class="page-head">
        <div class="page-head__text">
            <h1 class="page-head__title">{{ $order->po_number }}</h1>
            <p class="page-head__sub">{{ $order->supplier->name ?? 'No supplier' }}</p>
        </div>

        <div class="page-head__actions">
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary">Back</a>
            <a href="{{ route('purchase-orders.pdf', $order) }}" class="btn btn-outline-dark">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="me-1">
                    <path d="M8 2v8M4.5 7 8 10.5 11.5 7M3 13.5h10"/>
                </svg>
                Download PDF
            </a>
        </div>
    </div>

    @include('partials.flash')

    <div class="table-scroll">
        <table class="table table-bordered">
            <tr>
                <th style="width: 30%">Supplier</th>
                <td>
                    {{ $order->supplier->name ?? '-' }}
                    @if ($order->supplier?->contact_person)
                        <span class="text-muted">({{ $order->supplier->contact_person }})</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>@include('partials.status-badge', ['status' => $order->status])</td>
            </tr>
            <tr>
                <th>Created</th>
                <td>
                    {{ $order->created_at->format('d M Y, g:ia') }}
                    @if ($order->creator)
                        by {{ $order->creator->name }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>Approved</th>
                <td>
                    @if ($order->approved_at)
                        {{ $order->approved_at->format('d M Y, g:ia') }}
                        @if ($order->approver) by {{ $order->approver->name }} @endif
                    @else
                        <span class="text-muted">Not approved yet</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Received</th>
                <td>
                    @if ($order->received_at)
                        {{ $order->received_at->format('d M Y, g:ia') }}
                        @if ($order->receiver) by {{ $order->receiver->name }} @endif
                    @else
                        <span class="text-muted">Not received yet</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Notes</th>
                <td>{{ $order->notes ?: '—' }}</td>
            </tr>
        </table>
    </div>

    <h2 class="h5 mt-4">Items</h2>

    <div class="table-scroll">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Ingredient</th>
                    <th>Unit</th>
                    <th class="text-end">Ordered</th>
                    <th class="text-end">Received</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($order->items as $item)
                <tr>
                    <td>{{ $item->ingredient->name ?? '-' }}</td>
                    <td>{{ $item->ingredient->unit ?? '-' }}</td>
                    <td class="text-end">{{ (float) $item->quantity_ordered }}</td>
                    <td class="text-end">
                        {{ $item->quantity_received !== null ? (float) $item->quantity_received : '—' }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="table-empty">No items on this order.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($order->statusIs('Draft'))
        <div class="d-flex flex-wrap gap-2 mt-3">
            <form method="POST" action="{{ route('purchase-orders.approve', $order) }}">
                @csrf
                <button class="btn btn-primary">Approve</button>
            </form>

            <a href="{{ route('purchase-orders.edit', $order) }}" class="btn btn-outline-secondary">Edit</a>

            <form method="POST" action="{{ route('purchase-orders.destroy', $order) }}" class="ms-auto"
                  x-data @submit="if (!confirm('Delete this Draft order?')) $event.preventDefault()">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Delete draft</button>
            </form>
        </div>
    @endif

    @if ($order->statusIs('Approved'))
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('purchase-orders.receive.form', $order) }}" class="btn btn-primary">
                Receive goods
            </a>
        </div>
    @endif

</div>
@endsection