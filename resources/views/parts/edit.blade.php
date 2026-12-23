@extends('layouts.main')

@section('title', 'Edit Part')

@section('content')
    <form action="{{ route('parts.update', $part->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('parts.fields')

        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="{{ route('parts.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
