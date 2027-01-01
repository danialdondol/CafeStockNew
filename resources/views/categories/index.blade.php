@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<div class="container">

    @include('partials.page-header', [
        'title' => 'Categories',
        'subtitle' => 'The groups ingredients are filed under',
        'actionLabel' => 'New category',
        'actionUrl' => route('categories.create'),
    ])

    @include('partials.flash')

    <div class="card">
        <div class="table-scroll">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th class="text-end">Ingredients</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->description ?? '—' }}</td>
                            <td class="text-end">
                                <a href="{{ route('ingredients.index', ['category_id' => $category->id]) }}"
                                   class="text-decoration-none">
                                    {{ $counts[$category->id] ?? 0 }}
                                </a>
                            </td>
                            <td class="text-end">
                                <div class="row-actions">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="btn btn-sm btn-outline-secondary">Edit</a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST"
                                          x-data @submit="if (!confirm('Delete {{ $category->name }}?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="table-empty">
                                No categories yet. Add the first one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection