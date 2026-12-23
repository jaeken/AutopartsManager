@extends('layouts.main')

@section('title', 'Add Part')

@section('content')
    @if($categories->isEmpty() || $suppliers->isEmpty())
        <div class="alert alert-info">
            Each part needs a category and a supplier.
            @if($categories->isEmpty())
                <a class="alert-link" href="{{ route('categories.create') }}">Add a category</a>
            @endif
            @if($suppliers->isEmpty())
                <a class="alert-link ml-2" href="{{ route('suppliers.create') }}">Add a supplier</a>
            @endif
        </div>
        <a href="{{ route('parts.index') }}" class="btn btn-secondary">Back to Parts</a>
    @else
        <form action="{{ route('parts.store') }}" method="POST">
            @csrf
            @include('parts.fields')

            <button type="submit" class="btn btn-primary">Save Part</button>
            <a href="{{ route('parts.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    @endif
@endsection
