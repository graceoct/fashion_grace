<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        $editProduct = Product::find(request('edit'));

        return view('products.index', compact(
            'products',
            'categories',
            'editProduct'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:150',
            'category_id' => 'required|exists:categories,id',
            'size' => 'required|string|max:30',
            'color' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($validated);
        $product->load('category');

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Data pakaian berhasil ditambahkan.',
                'product' => $product,
            ], 201);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Data pakaian berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        // Mencari produk berdasarkan ID
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|min:5|max:150',
            'category_id' => 'required|exists:categories,id',
            'size' => 'required|string|max:30',
            'color' => 'required|string|max:50',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Data pakaian berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}