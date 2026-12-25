@extends('layouts.app')

@section('content')
    @include('partials.page-header', [
        'title'      => 'Purchase Orders',
        'subtitle'   => 'Draft orders created from low stock items',
        'formAction' => route('purchase-orders.generate'),
        'formLabel'  => 'Generate draft orders',
    ])

    @include('partials.flash')

    <form method="GET" action="{{ route('purchase-orders.index') }}" class="row g-2 mb-3">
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
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-link">Clear</a>
        </div>
    </form>

    <div class="card">
        <div class="table-scroll">
            <table class="table table-striped mb-0">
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
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
                                <a href="{{ route('purchase-orders.pdf', $order) }}" class="btn btn-sm btn-outline-dark">PDF</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="table-empty">No purchase orders.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
@endsection