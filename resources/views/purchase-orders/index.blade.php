@extends('layouts.app')

@section('content')
    @include('partials.page-header', ['title' => 'Purchase Orders'])
    @include('partials.flash')

    <form method="POST" action="{{ route('purchase-orders.generate') }}" class="mb-3">
        @csrf
        <button class="btn btn-primary">Generate drafts</button>
    </form>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-auto">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach (['Draft', 'Approved', 'Received'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <select name="supplier_id" class="form-select">
                <option value="">All suppliers</option>
                @foreach ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>
                        {{ $supplier->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Filter</button>
        </div>
    </form>

    <table class="table">
        <thead>
            <tr><th>PO #</th><th>Supplier</th><th>Items</th><th>Date</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($orders as $order)
            <tr>
                <td>{{ $order->po_number }}</td>
                <td>{{ $order->supplier->name }}</td>
                <td>{{ $order->items_count }}</td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
                <td>@include('partials.status-badge', ['status' => $order->status])</td>
                <td><a href="{{ route('purchase-orders.show', $order) }}">View</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">No purchase orders.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection
