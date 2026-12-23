@extends('layouts.main')

@section('title', 'Suppliers')

@section('content')
    <a class="btn btn-primary mb-3" href="{{ route('suppliers.create') }}">Add Supplier</a>

    <form action="{{ route('suppliers.index') }}" method="GET" class="form-row align-items-end mb-3">
        <div class="col-md-5 mb-2">
            <label for="search">Search by name or email</label>
            <input id="search" name="search" type="search" maxlength="150"
                   class="form-control" value="{{ $search }}">
        </div>
        <div class="col-md-3 mb-2">
            <label for="sort">Sort by</label>
            <select id="sort" name="sort" class="form-control">
                <option value="name" @selected($sort === 'name')>Name (A to Z)</option>
                <option value="email" @selected($sort === 'email')>Email (A to Z)</option>
                <option value="parts_count" @selected($sort === 'parts_count')>Most parts first</option>
            </select>
        </div>
        <div class="col-md-4 mb-2">
            <button type="submit" class="btn btn-dark">Apply</button>
            <a class="btn btn-outline-secondary" href="{{ route('suppliers.index') }}">Reset</a>
        </div>
    </form>

    <div class="table-responsive panel">
        <table class="table mb-0" aria-label="Suppliers">
            <thead>
                <tr>
                    <th scope="col">Supplier</th>
                    <th scope="col">Contact email</th>
                    <th scope="col">Parts</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $supplier)
                    <tr>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier->id) }}">
                                {{ $supplier->name }}
                            </a>
                        </td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->parts_count }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('suppliers.edit', $supplier->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this supplier?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            {{ $search === '' ? 'No suppliers yet.' : 'No suppliers match your search.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a class="btn btn-secondary mt-3" href="{{ route('home') }}">Back to Home</a>
@endsection
