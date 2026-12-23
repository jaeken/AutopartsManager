@extends('layouts.main')

@section('title', 'Add Category')

@section('content')

<form action="{{ route('categories.store') }}" method="POST">

    @csrf

    <div class="form-group">

        <label for="name">Category Name</label>

        <input type="text"
               id="name"
               name="name"
               class="form-control"
               value="{{ old('name') }}"
               required
               maxlength="100">

    </div>

    <div class="form-group">

        <label for="description">Description (optional)</label>

        <textarea id="description"
                  name="description"
                  class="form-control"
                  rows="3"
                  maxlength="500">{{ old('description') }}</textarea>

    </div>

    <button type="submit" class="btn btn-primary">
        Save Category
    </button>

    <a href="{{ route('categories.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</form>

@endsection