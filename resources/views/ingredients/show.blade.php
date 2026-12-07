@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">{{ $ingredient->name }}</h2>

    @php
        $badge = ['Expired' => 'bg-danger', 'Expiring soon' => 'bg-warning',
                  'Low stock' => 'bg-primary', 'OK' => 'bg-success'];
    @endphp

    <table class="table table-bordered">
        <tr>
            <th style="width: 30%">Name</th>
            <td>{{ $ingredient->name }}</td>
        </tr>
        <tr>
            <th>Category</th>
            <td>{{ $ingredient->category->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Supplier</th>
            <td>{{ DB::table('suppliers')->where('id', $ingredient->supplier_id)->value('name') ?? '-' }}</td>
        </tr>
        <tr>
            <th>Unit</th>
            <td>{{ $ingredient->unit }}</td>
        </tr>
        <tr>
            <th>Quantity</th>
            <td>{{ $ingredient->quantity }} {{ $ingredient->unit }}</td>
        </tr>
        <tr>
            <th>Low stock level</th>
            <td>{{ $ingredient->low_stock_level }} {{ $ingredient->unit }}</td>
        </tr>
        <tr>
            <th>Expiry date</th>
            <td>{{ $ingredient->expiry_date }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                <span class="badge {{ $badge[$ingredient->status()] }}">{{ $ingredient->status() }}</span>
            </td>
        </tr>
    </table>

    <a href="{{ route('ingredients.edit', $ingredient) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('ingredients.index') }}" class="btn btn-secondary">Back</a>

    {{-- Space for Ammar: he will add the "Record stock" button here --}}
    <div class="mt-5"></div>

</div>
@endsection