@extends('layouts.app')

@section('title', 'Receive ' . $order->po_number)

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'    => 'Receive ' . $order->po_number,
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

    <div class="alert alert-info">
        Type what actually arrived. The quantities default to what you ordered —
        lower them if the delivery was short, or set a line to <strong>0</strong> if it didn't arrive.
        Enter at least one quantity above 0, and no more than what was ordered.
        Saving adds the received amounts to stock.
    </div>

    <form action="{{ route('purchase-orders.receive', $order) }}" method="POST">
        @csrf

        <div class="table-scroll mb-3">
            <table class="table table-bordered align-middle mb-0">
                <thead>
                    <tr>
                        <th>Ingredient</th>
                        <th>Unit</th>
                        <th class="text-end">Ordered</th>
                        <th style="width: 180px">Received</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($order->items as $item)
                    <tr>
                        <td>{{ $item->ingredient->name ?? '-' }}</td>
                        <td>{{ $item->ingredient->unit ?? '-' }}</td>
                        <td class="text-end">{{ (float) $item->quantity_ordered }}</td>
                        <td>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   max="{{ (float) $item->quantity_ordered }}"
                                   class="form-control"
                                   name="received[{{ $item->id }}]"
                                   value="{{ old('received.' . $item->id, (float) $item->quantity_ordered) }}">
                            @error('received.' . $item->id)
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="table-empty">No items on this order.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <button class="btn btn-primary">Confirm delivery</button>
        <a href="{{ route('purchase-orders.show', $order) }}" class="btn btn-outline-secondary">Cancel</a>

    </form>

</div>
@endsection