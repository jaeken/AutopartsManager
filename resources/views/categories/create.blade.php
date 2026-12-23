@extends('layouts.main')

@section('title', 'Add Category')

@section('content')

<form action="{{ route('categories.store') }}" method="POST">

    @csrf

    @include('categories.fields')

    <button type="submit" class="btn btn-primary">
        Save Category
    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection