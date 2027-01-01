@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title' => 'Suppliers',
        'subtitle' => 'Who each ingredient is bought from',
        'actionLabel' => 'New supplier',
        'actionUrl' => route('suppliers.create'),
    ])

    @include('partials.flash')

    <div class="card">
        <div class="table-scroll">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Contact person</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->contact_person ?? '-' }}</td>
                            <td>{{ $supplier->phone ?? '-' }}</td>
                            <td>{{ $supplier->email ?? '-' }}</td>
                            <td class="text-end">
                                <div class="row-actions">
                                    <a href="{{ route('suppliers.edit', $supplier) }}"
                                       class="btn btn-sm btn-outline-secondary">Edit</a>

                                    <form action="{{ route('suppliers.destroy', $supplier) }}"
                                          method="POST"
                                          data-name="{{ $supplier->name }}" x-data @submit="if (!confirm('Delete ' + $el.dataset.name + '?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="table-empty">No suppliers yet. Add the first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection