@extends('layouts.main')

@section('title', 'Categories')

@section('content')
    <div class="table-responsive panel">
        <table class="table mb-0" aria-label="Categories">
            <thead>
            <tr>
                <th scope="col">Category</th>
                <th scope="col">Description</th>
                <th scope="col">Parts</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Brakes</td>
                <td>Pads, discs and braking components</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Filters</td>
                <td>Air, oil and fuel filters</td>
                <td>2</td>
            </tr>
            </tbody>
        </table>
    </div>
    <a class="d-inline-block mt-4" href="{{ route('home') }}">&larr; Back to overview</a>
@endsection
