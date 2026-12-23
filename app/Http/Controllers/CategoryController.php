<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('parts')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

public function create()
{
    return view('categories.create');
}

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100|unique:categories,name',
        'description' => 'nullable|string|max:500',
    ]);

    $category = new Category();

    $category->name = $validated['name'];
    $category->description = $validated['description'] ?? null;

    $category->save();

    return redirect()->route('categories.index')
        ->with('success', 'Category created successfully.');
}
public function edit($id)
{
    $category = Category::find($id);

    abort_if(!$category, 404);

    return view('categories.edit', compact('category'));
}
public function update(Request $request, $id)
{
    $category = Category::find($id);

    abort_if(!$category, 404);

    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:100',
            Rule::unique('categories', 'name')->ignore($category),
        ],
        'description' => 'nullable|string|max:500',
    ]);

    $category->name = $validated['name'];
    $category->description = $validated['description'] ?? null;

    $category->save();

    return redirect()->route('categories.index')
        ->with('success', 'Category updated successfully.');
}
public function destroy($id)
{
    return DB::transaction(function () use ($id) {

        $category = Category::lockForUpdate()->find($id);

        abort_if(!$category, 404);

        if ($category->parts()->exists()) {

            return redirect()->route('categories.index')
                ->with('error', 'Move the parts to another category first.');
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');

    });
}
public function show($id)
{
    $category = Category::with('parts.supplier')->find($id);

    abort_if(!$category, 404);

    return view('categories.show', compact('category'));
}
}