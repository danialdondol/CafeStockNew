@extends('layouts.app')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title'    => 'Reports',
        'subtitle' => 'Expired, expiring soon and low stock at a glance',
    ])

    <div class="table-scroll">
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Report</th>
                <th>Count</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>@include('partials.status-badge', ['status' => 'Expired'])</td>
                <td>{{ $expired }}</td>
                <td>
                    <a href="{{ route('reports.expiring') }}" class="btn btn-sm btn-outline-primary">View report</a>
                </td>
            </tr>
            <tr>
                <td>@include('partials.status-badge', ['status' => 'Expiring soon'])</td>
                <td>{{ $expiringSoon }}</td>
                <td>
                    <a href="{{ route('reports.expiring') }}" class="btn btn-sm btn-outline-primary">View report</a>
                </td>
            </tr>
            <tr>
                <td>@include('partials.status-badge', ['status' => 'Low stock'])</td>
                <td>{{ $lowStock }}</td>
                <td>
                    <a href="{{ route('reports.low-stock') }}" class="btn btn-sm btn-outline-primary">View report</a>
                </td>
            </tr>
        </tbody>
    </table>
    </div>

</div>
@endsection
