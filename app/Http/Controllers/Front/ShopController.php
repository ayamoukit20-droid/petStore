<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('category') && $request->category != '') {
            $query->where('id_categorie', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('nom_produit', 'like', '%' . $request->search . '%');
        }

        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('prix', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('prix', '<=', $request->max_price);
        }

        if ($request->has('in_stock') && $request->in_stock) {
            $query->where('stock', '>', 0);
        }

        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_asc':
                    $query->orderBy('prix', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('prix', 'desc');
                    break;
                case 'name':
                    $query->orderBy('nom_produit', 'asc');
                    break;
                case 'newest':
                default:
                    $query->latest('id_produit');
                    break;
            }
        } else {
            $query->latest('id_produit');
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::withCount('products')->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('partials.product_grid', compact('products'))->render(),
                'pagination' => $products->links('pagination::bootstrap-5')->render()
            ]);
        }

        return view('front.shop', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::with('category')
            ->where('id_categorie', $product->id_categorie)
            ->where('id_produit', '!=', $product->id_produit)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        return view('front.product.show', compact('product', 'relatedProducts'));
    }
}
