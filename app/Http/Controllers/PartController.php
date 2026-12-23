<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Part;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PartController extends Controller
{
    public function index()
    {
        $parts = Part::with(['category', 'supplier'])
            ->orderBy('name')
            ->orderBy('sku')
            ->get();

        return view('parts.index', compact('parts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('parts.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $part = new Part();
        $this->savePart($request, $part);

        return redirect()->route('parts.index')
            ->with('success', 'Part created successfully.');
    }

    public function show($id)
    {
        $part = Part::with(['category', 'supplier'])->find($id);
        abort_if(!$part, 404);

        return view('parts.show', compact('part'));
    }

    public function edit($id)
    {
        $part = Part::find($id);
        abort_if(!$part, 404);

        $categories = Category::orderBy('name')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('parts.edit', compact('part', 'categories', 'suppliers'));
    }

    public function update(Request $request, $id)
    {
        $part = Part::find($id);
        abort_if(!$part, 404);

        $this->savePart($request, $part);

        return redirect()->route('parts.index')
            ->with('success', 'Part updated successfully.');
    }

    public function destroy($id)
    {
        $part = Part::find($id);
        abort_if(!$part, 404);

        $part->delete();

        return redirect()->route('parts.index')
            ->with('success', 'Part deleted successfully.');
    }

    private function savePart(Request $request, Part $part)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'sku' => [
                'bail', 'required', 'string', 'max:50',
                Rule::unique('parts', 'sku')->ignore($part),
            ],
            'category_id' => 'bail|required|integer|exists:categories,id',
            'supplier_id' => 'bail|required|integer|exists:suppliers,id',
            'price' => 'bail|required|numeric|decimal:0,2|min:0|max:99999999.99',
            'quantity' => 'bail|required|integer|min:0|max:2147483647',
            'minimum_stock' => 'bail|required|integer|min:0|max:4294967295',
        ], [], [
            'sku' => 'SKU',
            'category_id' => 'category',
            'supplier_id' => 'supplier',
        ]);

        $part->name = $validated['name'];
        $part->sku = $validated['sku'];
        $part->category_id = $validated['category_id'];
        $part->supplier_id = $validated['supplier_id'];
        $part->price = $validated['price'];
        $part->quantity = $validated['quantity'];
        $part->minimum_stock = $validated['minimum_stock'];
        $part->save();
    }
}
