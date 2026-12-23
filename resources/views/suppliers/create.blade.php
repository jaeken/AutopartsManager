@extends('layouts.main')

@section('title', 'Add Supplier')

@section('content')
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        @include('suppliers.fields')

        <button type="submit" class="btn btn-primary">Save Supplier</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
