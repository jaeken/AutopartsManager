<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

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
}