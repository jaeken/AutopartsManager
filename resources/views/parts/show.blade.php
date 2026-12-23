@extends('layouts.main')

@section('title', 'Part Details')

@section('content')
    <div class="panel p-4 mb-3">
        <h2 class="h4">{{ $part->name }}</h2>
        <p class="text-muted">SKU {{ $part->sku }}</p>
        <dl class="row mb-0">
            <dt class="col-sm-3">Category</dt>
            <dd class="col-sm-9">
                <a href="{{ route('categories.show', $part->category_id) }}">{{ $part->category->name }}</a>
            </dd>
            <dt class="col-sm-3">Supplier</dt>
            <dd class="col-sm-9">
                @if($part->supplier)
                    <a href="{{ route('suppliers.show', $part->supplier_id) }}">{{ $part->supplier->name }}</a>
                    ({{ $part->supplier->email }})
                @else
                    Unassigned
                @endif
            </dd>
            <dt class="col-sm-3">Unit price</dt>
            <dd class="col-sm-9">&euro;{{ number_format($part->price, 2) }}</dd>
            <dt class="col-sm-3">Quantity</dt>
            <dd class="col-sm-9">{{ $part->quantity }}</dd>
            <dt class="col-sm-3">Minimum stock</dt>
            <dd class="col-sm-9">{{ $part->minimum_stock }}</dd>
            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">@include('parts.status')</dd>
            <dt class="col-sm-3">Suggested reorder</dt>
            <dd class="col-sm-9">
                @if($part->reorderQuantity() > 0)
                    {{ $part->reorderQuantity() }} {{ Str::plural('unit', $part->reorderQuantity()) }} to reach the minimum
                @else
                    No reorder needed
                @endif
            </dd>
        </dl>
    </div>
    <a href="{{ route('parts.index') }}" class="btn btn-secondary">Back to Parts</a>
    <a href="{{ route('parts.edit', $part->id) }}" class="btn btn-warning">Edit Part</a>
    @include('parts.delete')
@endsection
