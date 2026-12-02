@extends('layouts.main')

@section('content')

<div class="jumbotron">

    <h1>AutoParts Manager</h1>

    <p>
        Manage car parts, categories and stock levels.
    </p>

    <a href="/parts" class="btn btn-primary">
        Manage Parts
    </a>

    <a href="/categories" class="btn btn-secondary">
        Manage Categories
    </a>

</div>

@endsection