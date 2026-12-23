@extends('layouts.main')

@section('title', 'Categories')

@section('content')

<a href="{{ route('categories.create') }}"
   class="btn btn-primary mb-3">
    Add Category
</a>

<div class="table-responsive panel">

    <table class="table mb-0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Parts</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($categories as $category)

                <tr>
                    <td>{{ $category->id }}</td>

                   <td>
    <a href="{{ route('categories.show', $category->id) }}">
        {{ $category->name }}
    </a>
</td>

                    <td>{{ $category->description }}</td>

                    <td>{{ $category->parts_count }}</td>

                    <td>

                        <a href="{{ route('categories.edit', $category->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('categories.destroy', $category->id) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this category?');">

                            @csrf

                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No categories found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<a href="{{ route('home') }}"
   class="btn btn-secondary mt-3">
    Back to Home
</a>

@endsection