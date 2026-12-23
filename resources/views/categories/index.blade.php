@extends('layouts.main')

@section('title', 'Categories')

@section('content')

<div class="table-responsive panel">

    <table class="table mb-0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Parts</th>
            </tr>
        </thead>

        <tbody>

            @forelse($categories as $category)

                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description }}</td>
                    <td>{{ $category->parts_count }}</td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center">
                        No categories found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<a href="{{ route('home') }}" class="btn btn-secondary mt-3">
    Back to Home
</a>

@endsection