<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProducts' => Product::count(),
            'totalCategories' => Category::count(),
            'totalStock' => Product::sum('stock'),
            'lowStock' => Product::where('stock', '<=', 5)->count(),
        ]);
    }
}