<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlists = Wishlist::with('product.category')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('front.wishlist', compact('wishlists'));
    }

    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id_produit',
        ]);

        $existing = Wishlist::where('user_id', Auth::id())
            ->where('id_produit', $request->product_id)
            ->first();

        if ($existing) {
            $existing->delete();
            return response()->json([
                'success' => true,
                'added' => false,
                'message' => 'Produit retiré des favoris'
            ]);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'id_produit' => $request->product_id,
        ]);

        return response()->json([
            'success' => true,
            'added' => true,
            'message' => 'Produit ajouté aux favoris !'
        ]);
    }
}
