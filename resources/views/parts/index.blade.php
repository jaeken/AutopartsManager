@extends('layouts.main')

@section('title', 'Parts')

@section('content')
    <div class="table-responsive panel">
        <table class="table mb-0" aria-label="Parts">
            <thead>
            <tr>
                <th scope="col">SKU</th>
                <th scope="col">Part</th>
                <th scope="col">Category</th>
                <th scope="col">Supplier</th>
                <th scope="col">Price</th>
                <th scope="col">Stock</th>
                <th scope="col">Minimum</th>
                <th scope="col">Status</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>BRK-101</td>
                <td>Front brake pads</td>
                <td>Brakes</td>
                <td>Malta Parts</td>
                <td>€48.50</td>
                <td>2</td>
                <td>6</td>
                <td><span class="badge">Low stock</span></td>
            </tr>
            <tr>
                <td>FLT-204</td>
                <td>Oil filter</td>
                <td>Filters</td>
                <td>Island Auto</td>
                <td>€12.00</td>
                <td>8</td>
                <td>4</td>
                <td>In stock</td>
            </tr>
            <tr>
                <td>FLT-305</td>
                <td>Air filter</td>
                <td>Filters</td>
                <td>Island Auto</td>
                <td>€19.90</td>
                <td>5</td>
                <td>5</td>
                <td>In stock</td>
            </tr>
            </tbody>
        </table>
    </div>
    <a class="d-inline-block mt-4" href="{{ route('home') }}">&larr; Back to overview</a>
@endsection
