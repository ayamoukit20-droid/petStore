<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest('id_produit')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        if ($categories->isEmpty()) {
            return redirect()->route('admin.categories.index')->with('error', 'Please create a category first.');
        }
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_produit' => 'required',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'id_categorie' => 'required|exists:categories,id_categorie',
            'image' => 'nullable|image|max:2048',
            'ancien_prix' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $data = $request->except('image');
        $data['en_vedette'] = $request->has('en_vedette') ? 1 : 0;

        if($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nom_produit' => 'required',
            'prix' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'id_categorie' => 'required|exists:categories,id_categorie',
            'image' => 'nullable|image|max:2048',
            'ancien_prix' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $data = $request->except('image');
        $data['en_vedette'] = $request->has('en_vedette') ? 1 : 0;

        if($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->back()->with('success', 'Product deleted.');
    }
}
