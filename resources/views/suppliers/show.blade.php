@extends('layouts.main')

@section('title', 'Supplier Details')

@section('content')
    <h2>{{ $supplier->name }}</h2>
    <p>{{ $supplier->email }}</p>

    <h3 class="h5">Parts ({{ $supplier->parts->count() }})</h3>

    <div class="table-responsive panel">
        <table class="table mb-0" aria-label="Parts from this supplier">
            <thead>
                <tr>
                    <th scope="col">SKU</th>
                    <th scope="col">Part</th>
                    <th scope="col">Category</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @forelse($supplier->parts as $part)
                    <tr>
                        <td>{{ $part->sku }}</td>
                        <td><a href="{{ route('parts.show', $part->id) }}">{{ $part->name }}</a></td>
                        <td>{{ $part->category?->name ?? 'Unassigned' }}</td>
                        <td>&euro;{{ number_format($part->price, 2) }}</td>
                        <td>{{ $part->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No parts from this supplier yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('suppliers.index') }}" class="btn btn-secondary mt-3">Back to Suppliers</a>
    <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning mt-3">Edit Supplier</a>
@endsection
