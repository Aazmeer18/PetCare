<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    // Products list with optional category filter
    public function index(Request $request)
    {
        $category = $request->query('category');
        $products = Product::when($category, fn($q) => $q->where('category', $category))->get();
        return view('dashboard.products.index', compact('products'));
    }

    // Single product details
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('dashboard.products.show', compact('product'));
    }
}
