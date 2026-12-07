@extends('layouts.app')

@section('title', $ingredient->name)

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title' => $ingredient->name,
        'subtitle' => 'Ingredient details',
        'actionLabel' => 'Edit',
        'actionUrl' => route('ingredients.edit', $ingredient),
        'actionClass' => 'btn btn-warning',
        'secondaryLabel' => 'Back',
        'secondaryUrl' => route('ingredients.index'),
        'secondaryClass' => 'btn btn-secondary',
    ])

    @include('partials.flash')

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
                @include('partials.status-badge', ['status' => $ingredient->status()])
            </td>
        </tr>
    </table>

    {{-- Space for Ammar: he will add the "Record stock" button here --}}
    <div class="mt-5"></div>

</div>
@endsection