@extends('layouts.main')

@section('title', 'Stock overview')

@section('content')
    <div class="row">
        <div class="col-md-4 mb-3">
            <a class="summary" href="{{ route('parts.index') }}">
                <span>Parts</span><strong>3</strong>View inventory &rarr;
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a class="summary" href="{{ route('categories.index') }}">
                <span>Categories</span><strong>2</strong>Browse categories &rarr;
            </a>
        </div>
        <div class="col-md-4 mb-3">
            <a class="summary" href="{{ route('suppliers.index') }}">
                <span>Suppliers</span><strong>2</strong>Find a supplier &rarr;
            </a>
        </div>
    </div>
    <h2 class="h4 mt-4 mb-3">Needs attention</h2>
    <div class="attention d-flex flex-wrap align-items-center justify-content-between">
        <div>
            <strong>Front brake pads</strong> <span class="badge ml-2">Low stock</span>
            <p class="mb-0 mt-1">2 sets left. Order 4 more to reach the minimum of 6.</p>
        </div>
        <a class="btn btn-dark my-2" href="{{ route('parts.index') }}">View parts</a>
    </div>
@endsection
