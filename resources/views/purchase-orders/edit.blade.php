@extends('layouts.app')

@section('title', 'Edit ' . $order->po_number)

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'    => 'Edit ' . $order->po_number,
        'subtitle' => $order->supplier->name ?? 'No supplier',
        'secondaryLabel' => 'Back to order',
        'secondaryUrl'   => route('purchase-orders.show', $order),
    ])

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix these first:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('purchase-orders.update', $order) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="table-scroll mb-3">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Unit</th>
                        <th style="width: 180px">Quantity ordered</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($order->items as $item)
                    <tr>
                        <td>{{ $item->ingredient->name ?? '-' }}</td>
                        <td>{{ $item->ingredient->unit ?? '-' }}</td>
                        <td>
                            <input type="number"
                                   step="any"
                                   min="0.01"
                                   class="form-control"
                                   name="quantities[{{ $item->id }}]"
                                   value="{{ old('quantities.' . $item->id, (float) $item->quantity_ordered) }}">
                            @error('quantities.' . $item->id)
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="table-empty">No items on this order.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mb-3">
            <label class="form-label">Notes for the supplier</label>
            <textarea name="notes" class="form-control" rows="3"
                      placeholder="Anything the supplier should know">{{ old('notes', $order->notes) }}</textarea>
            @error('notes')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <button class="btn btn-primary">Save changes</button>
        <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-outline-secondary">Cancel</a>

    </form>

</div>
@endsection