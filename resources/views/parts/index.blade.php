@extends('layouts.main')

@section('title', 'Parts')

@section('content')
    <a href="{{ route('parts.create') }}" class="btn btn-primary mb-3">Add Part</a>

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
            </tr>
            </thead>
            <tbody>
            @forelse($parts as $part)
                <tr>
                    <td>{{ $part->sku }}</td>
                    <td>{{ $part->name }}</td>
                    <td>{{ $part->category->name }}</td>
                    <td>{{ $part->supplier?->name ?? 'Unassigned' }}</td>
                    <td>&euro;{{ number_format($part->price, 2) }}</td>
                    <td>{{ $part->quantity }}</td>
                    <td>{{ $part->minimum_stock }}</td>
                    <td>@include('parts.status')</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No parts yet.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <a class="d-inline-block mt-4" href="{{ route('home') }}">&larr; Back to overview</a>
@endsection
