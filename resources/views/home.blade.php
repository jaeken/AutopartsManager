@extends('layouts.main')

@section('title', 'Stock overview')

@section('content')
    <div class="row">
        <div class="col-md-4 mb-3">
            <a class="summary" href="{{ route('parts.index') }}">
                <span>Parts</span><strong>{{ $partCount }}</strong>View inventory &rarr;
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a class="summary" href="{{ route('categories.index') }}">
                <span>Categories</span><strong>{{ $categoryCount }}</strong>Browse categories &rarr;
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a class="summary" href="{{ route('suppliers.index') }}">
                <span>Suppliers</span><strong>{{ $supplierCount }}</strong>Find a supplier &rarr;
            </a>
        </div>
    </div>
    <div class="d-flex flex-wrap align-items-center justify-content-between mt-4 mb-3">
        <h2 class="h4 mb-0">Needs attention ({{ $reorderCount }})</h2>
        @if($reorderCount > 0)
            <a href="{{ route('parts.index', ['stock' => 'reorder', 'sort' => 'quantity']) }}">
                View reorder list &rarr;
            </a>
        @endif
    </div>

    @if($reorderCount > $partsToReorder->count())
        <p>Showing the five parts with the fewest units left.</p>
    @endif

    @forelse($partsToReorder as $part)
        <div class="attention d-flex flex-wrap align-items-center justify-content-between mb-3">
            <div class="mr-3">
                <strong>{{ $part->name }}</strong>
                <span class="ml-2">@include('parts.status')</span>
                <p class="mb-1 mt-1">
                    {{ $part->quantity }} in stock &middot; Minimum {{ $part->minimum_stock }}
                    &middot; <strong>Reorder {{ $part->reorderQuantity() }}</strong>
                </p>
                <small>
                    {{ $part->sku }} &middot;
                    @if($part->supplier)
                        <a href="{{ route('suppliers.show', $part->supplier_id) }}">{{ $part->supplier->name }}</a>
                    @else
                        No supplier assigned
                    @endif
                </small>
            </div>
            <a class="btn btn-dark my-2" href="{{ route('parts.show', $part->id) }}">
                View part
            </a>
        </div>
    @empty
        <div class="panel p-3">
            @if($partCount === 0)
                No parts yet. <a href="{{ route('parts.create') }}">Add your first part</a>
            @else
                All parts meet their minimum stock levels.
            @endif
        </div>
    @endforelse
@endsection
