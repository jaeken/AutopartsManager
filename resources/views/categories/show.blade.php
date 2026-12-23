@extends('layouts.main')

@section('title', 'Category Details')

@section('content')

<h2>{{ $category->name }}</h2>

<p>
    {{ $category->description ?? 'No description provided.' }}
</p>

<h3 class="h5">
    Parts ({{ $category->parts->count() }})
</h3>

<div class="table-responsive panel">

    <table class="table mb-0">

        <thead>

            <tr>
                <th>SKU</th>
                <th>Part</th>
                <th>Supplier</th>
                <th>Price</th>
                <th>Quantity</th>
            </tr>

        </thead>

        <tbody>

            @forelse($category->parts as $part)

                <tr>

                    <td>{{ $part->sku }}</td>

                    <td><a href="{{ route('parts.show', $part->id) }}">{{ $part->name }}</a></td>

                    <td>
                        {{ $part->supplier?->name ?? 'Unassigned' }}
                    </td>

                    <td>
                        €{{ number_format($part->price, 2) }}
                    </td>

                    <td>{{ $part->quantity }}</td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center">
                        No parts in this category yet.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<a href="{{ route('categories.index') }}"
   class="btn btn-secondary mt-3">
    Back to Categories
</a>

@endsection
