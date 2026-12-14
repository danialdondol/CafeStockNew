@extends('layouts.app')

@section('title', $order->po_number)

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'    => $order->po_number,
        'subtitle' => $order->supplier->name ?? 'No supplier',
        'actionLabel'    => $order->statusIs('Draft') ? 'Edit' : null,
        'actionUrl'      => $order->statusIs('Draft') ? route('purchase-orders.edit', $order) : null,
        'actionClass'    => 'btn btn-warning',
        'secondaryLabel' => 'Back',
        'secondaryUrl'   => route('purchase-orders.index'),
        'secondaryClass' => 'btn btn-secondary',
    ])

    @include('partials.flash')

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

    <h2 class="h5 mt-4">Items</h2>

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
            <tr><td colspan="4" class="text-center text-muted">No items on this order.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="d-flex flex-wrap gap-2 mt-3">

        <a href="{{ route('purchase-orders.pdf', $order) }}" class="btn btn-outline-dark">
            Download PDF
        </a>

        @if ($order->statusIs('Draft'))
            <form method="POST" action="{{ route('purchase-orders.approve', $order) }}">
                @csrf
                <button class="btn btn-success">Approve</button>
            </form>

            <form method="POST" action="{{ route('purchase-orders.destroy', $order) }}"
                  onsubmit="return confirm('Delete this Draft order?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete draft</button>
            </form>
        @endif

        @if ($order->statusIs('Approved'))
            <a href="{{ route('purchase-orders.receive.form', $order) }}" class="btn btn-primary">
                Receive goods
            </a>
        @endif

    </div>

</div>
@endsection