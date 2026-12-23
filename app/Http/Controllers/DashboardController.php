<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Part;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $partCount = Part::count();
        $categoryCount = Category::count();
        $supplierCount = Supplier::count();
        $reorderCount = Part::needsReorder()->count();

        $partsToReorder = Part::needsReorder()
            ->with('supplier')
            ->orderBy('quantity')
            ->orderBy('sku')
            ->limit(5)
            ->get();

        return view('home', compact(
            'partCount', 'categoryCount', 'supplierCount', 'reorderCount', 'partsToReorder'
        ));
    }
}
