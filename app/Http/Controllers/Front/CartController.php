<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['prix'] * $item['quantite'];
        }
        return view('front.cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id_produit',
            'quantity' => 'integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->input('quantity', 1);
        
        if ($product->stock < $quantity) {
             return response()->json(['success' => false, 'message' => 'Stock insuffisant'], 422);
        }

        $cart = session()->get('cart', []);

        if(isset($cart[$product->id_produit])) {
            $newQuantity = $cart[$product->id_produit]['quantite'] + $quantity;
            if ($newQuantity > $product->stock) {
                return response()->json(['success' => false, 'message' => 'Stock maximum atteint'], 422);
            }
            $cart[$product->id_produit]['quantite'] = $newQuantity;
        } else {
            $cart[$product->id_produit] = [
                'id' => $product->id_produit,
                'nom' => $product->nom_produit,
                'prix' => $product->prix,
                'quantite' => $quantity,
                'image' => $product->image,
                'max_stock' => $product->stock
            ];
        }

        session()->put('cart', $cart);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Ajouté au panier !', 'cart' => $cart]);
        }
        return redirect()->back()->with('success', 'Produit ajouté au panier !');
    }

    public function update(Request $request)
    {
        if ($request->id && $request->quantity) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                $product = Product::find($request->id);
                if ($product && $product->stock >= $request->quantity) {
                    $cart[$request->id]['quantite'] = $request->quantity;
                    session()->put('cart', $cart);
                    session()->flash('success', 'Panier mis à jour');
                    return response()->json(['success' => true]);
                }
                return response()->json(['success' => false, 'message' => 'Stock insuffisant'], 422);
            }
        }
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Produit retiré du panier');
            return response()->json(['success' => true]);
        }
    }
}
