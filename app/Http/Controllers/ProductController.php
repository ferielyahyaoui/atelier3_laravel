<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

   public function create()
{
    $categories = \App\Models\Category::all();
    return view('products.create', compact('categories'));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:20',
            'description' => 'required|max:200',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        Product::create($validated);
        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|max:20',
            'description' => 'required|max:200',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        $product->update($validated);
        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}
