@extends('layouts.main')

@section('title', 'Parts')

@section('content')
    @include('parts.filters')

    <div class="d-flex align-items-center justify-content-between mb-3">
        <strong>{{ $parts->count() }} {{ Str::plural('part', $parts->count()) }}</strong>
        <a href="{{ route('parts.create') }}" class="btn btn-primary">Add Part</a>
    </div>

    <div class="table-responsive panel">
        <table class="table mb-0" aria-label="Parts">
            <thead>
            <tr>
                <th scope="col">SKU</th>
                <th scope="col">Part</th>
                <th scope="col">Category</th>
                <th scope="col">Supplier</th>
                <th scope="col">Price</th>
                <th scope="col">Stock</th>
                <th scope="col">Minimum</th>
                <th scope="col">Status</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>
            <tbody>
            @forelse($parts as $part)
                <tr>
                    <td>{{ $part->sku }}</td>
                    <td><a href="{{ route('parts.show', $part->id) }}">{{ $part->name }}</a></td>
                    <td>{{ $part->category->name }}</td>
                    <td>{{ $part->supplier?->name ?? 'Unassigned' }}</td>
                    <td>&euro;{{ number_format($part->price, 2) }}</td>
                    <td>{{ $part->quantity }}</td>
                    <td>{{ $part->minimum_stock }}</td>
                    <td>
                        @include('parts.status')
                        @if($part->reorderQuantity() > 0)
                            <small class="d-block text-nowrap mt-1">Reorder {{ $part->reorderQuantity() }}</small>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('parts.edit', $part->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        @include('parts.delete')
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">
                        @if(isset($filters['search']) || isset($filters['category']) || isset($filters['supplier']) || isset($filters['stock']))
                            No parts match these filters.
                            <a href="{{ route('parts.index') }}">Clear filters</a>
                        @else
                            No parts yet.
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a class="d-inline-block mt-4" href="{{ route('home') }}">&larr; Back to overview</a>
@endsection
