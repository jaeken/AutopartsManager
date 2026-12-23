@extends('layouts.main')

@section('title', 'Edit Category')

@section('content')

<form action="{{ route('categories.update', $category->id) }}"
      method="POST">

    @csrf

    @method('PUT')

    @include('categories.fields')

    <button type="submit" class="btn btn-primary">
        Save Changes
    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection