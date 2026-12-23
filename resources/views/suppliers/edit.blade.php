@extends('layouts.main')

@section('title', 'Edit Supplier')

@section('content')
    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('suppliers.fields')

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
