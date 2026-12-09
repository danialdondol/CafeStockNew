@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-3">Reports</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Report</th>
                <th>Count</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge bg-danger">Expired</span></td>
                <td>{{ $expired }}</td>
                <td>
                    <a href="{{ route('reports.expiring') }}" class="btn btn-sm btn-info">View report</a>
                </td>
            </tr>
            <tr>
                <td><span class="badge bg-warning">Expiring soon</span></td>
                <td>{{ $expiringSoon }}</td>
                <td>
                    <a href="{{ route('reports.expiring') }}" class="btn btn-sm btn-info">View report</a>
                </td>
            </tr>
            <tr>
                <td><span class="badge bg-primary">Low stock</span></td>
                <td>{{ $lowStock }}</td>
                <td>
                    <a href="{{ route('reports.low-stock') }}" class="btn btn-sm btn-info">View report</a>
                </td>
            </tr>
        </tbody>
    </table>

</div>
@endsection