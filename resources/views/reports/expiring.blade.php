@extends('layouts.app')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'          => 'Expiring report',
        'subtitle'       => 'Items that expire within the chosen number of days',
        'secondaryLabel' => 'Back',
        'secondaryUrl'   => route('reports.index'),
    ])

    {{-- Choose how many days ahead --}}
    <form method="GET" action="{{ route('reports.expiring') }}" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="days" class="form-select">
                @foreach([7, 14, 30] as $d)
                    <option value="{{ $d }}" {{ $days == $d ? 'selected' : '' }}>
                        Next {{ $d }} days
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>

    <div class="table-scroll">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Expiry date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ingredients as $ingredient)
                <tr>
                    <td>{{ $ingredient->name }}</td>
                    <td>{{ $ingredient->category->name ?? '-' }}</td>
                    <td>{{ $ingredient->quantity }} {{ $ingredient->unit }}</td>
                    <td>{{ $ingredient->expiry_date }}</td>
                    <td>
                        @include('partials.status-badge', ['status' => $ingredient->status()])
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="table-empty">Nothing expires in the next {{ $days }} days.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

</div>
@endsection
