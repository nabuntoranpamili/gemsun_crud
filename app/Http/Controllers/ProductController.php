<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 📋 Show dashboard with products
    public function index()
    {
        $products = Product::all();
        return view('dashboard', compact('products'));
    }

    // ➕ Add new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        Product::create($request->only(['name', 'price', 'description']));

        return redirect()->back()->with('success', 'Product added successfully!');
    }

    // 📝 Update product
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $product->update($request->only(['name', 'price', 'description']));

        return redirect()->back()->with('success', 'Product updated successfully!');
    }

    // ❌ Delete product
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted successfully!');
    }
}
