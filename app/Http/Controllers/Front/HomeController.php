<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $bestSellers = Product::with('category')
            ->where('en_vedette', true)
            ->where('stock', '>', 0)
            ->take(8)
            ->get();
        $latestProducts = Product::with('category')
            ->where('stock', '>', 0)
            ->latest('id_produit')
            ->take(8)
            ->get();

        return view('front.home', compact('categories', 'bestSellers', 'latestProducts'));
    }
}
