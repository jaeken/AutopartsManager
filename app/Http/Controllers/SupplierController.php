<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $validator = validator($request->query(), [
            'search' => 'nullable|string|max:150',
            'sort' => 'nullable|in:name,email,parts_count',
        ]);

        if ($validator->fails()) {
            return redirect()->route('suppliers.index')->withErrors($validator);
        }

        $filters = $validator->validated();
        $search = $filters['search'] ?? '';
        $sort = $filters['sort'] ?? 'name';

        $query = Supplier::withCount('parts');

        if ($search !== '') {
            $pattern = '%' . addcslashes($search, '\\%_') . '%';
            $query->where(function ($filter) use ($pattern) {
                $filter->where('name', 'like', $pattern)
                       ->orWhere('email', 'like', $pattern);
            });
        }

        $direction = $sort === 'parts_count' ? 'desc' : 'asc';
        $suppliers = $query->orderBy($sort, $direction)->orderBy('id')->get();

        return view('suppliers.index', compact('suppliers', 'search', 'sort'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:150|unique:suppliers,email',
        ]);

        $supplier = new Supplier();
        $supplier->name = $validated['name'];
        $supplier->email = $validated['email'];
        $supplier->save();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function show($id)
    {
        $supplier = Supplier::with('parts.category')->find($id);
        abort_if(!$supplier, 404);

        return view('suppliers.show', compact('supplier'));
    }

    public function edit($id)
    {
        $supplier = Supplier::find($id);
        abort_if(!$supplier, 404);

        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::find($id);
        abort_if(!$supplier, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required', 'string', 'email', 'max:150',
                Rule::unique('suppliers', 'email')->ignore($supplier),
            ],
        ]);

        $supplier->name = $validated['name'];
        $supplier->email = $validated['email'];
        $supplier->save();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {
            $supplier = Supplier::lockForUpdate()->find($id);
            abort_if(!$supplier, 404);

            if ($supplier->parts()->exists()) {
                return redirect()->route('suppliers.index')
                    ->with('error', 'Reassign this supplier’s parts before deleting it.');
            }

            $supplier->delete();

            return redirect()->route('suppliers.index')
                ->with('success', 'Supplier deleted successfully.');
        });
    }
}
