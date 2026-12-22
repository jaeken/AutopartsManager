@extends('layouts.main')

@section('title', 'Suppliers')

@section('content')
    <div class="table-responsive panel">
        <table class="table mb-0" aria-label="Suppliers">
            <thead>
            <tr>
                <th scope="col">Supplier</th>
                <th scope="col">Contact email</th>
                <th scope="col">Parts</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Malta Parts</td>
                <td>sales@maltaparts.example</td>
                <td>1</td>
            </tr>
            <tr>
                <td>Island Auto</td>
                <td>sales@islandauto.example</td>
                <td>2</td>
            </tr>
            </tbody>
        </table>
    </div>
    <a class="d-inline-block mt-4" href="{{ route('home') }}">&larr; Back to overview</a>
@endsection
