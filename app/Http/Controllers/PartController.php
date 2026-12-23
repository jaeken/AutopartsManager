<?php

namespace App\Http\Controllers;

use App\Models\Part;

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
}
