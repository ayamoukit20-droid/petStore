<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Votre panier est vide.');
        }

        $total = array_sum(array_map(function($item) {
            return $item['prix'] * $item['quantite'];
        }, $cart));

        return view('front.checkout.index', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Votre panier est vide.');
        }

        $total = array_sum(array_map(function($item) {
            return $item['prix'] * $item['quantite'];
        }, $cart));

        try {
            DB::beginTransaction();

            $order = Order::create([
                'id_client' => Auth::id(),
                'total' => $total,
                'statut' => 'en attente',
            ]);

            foreach($cart as $item) {
                // Lock the row to prevent race conditions during checkout
                $product = Product::lockForUpdate()->find($item['id']);
                
                if (!$product || $product->stock < $item['quantite']) {
                    throw new \Exception('Stock insuffisant pour le produit: ' . $item['nom']);
                }

                $product->stock -= $item['quantite'];
                $product->save();

                OrderItem::create([
                    'id_commande' => $order->id_commande,
                    'id_produit' => $item['id'],
                    'quantite' => $item['quantite'],
                    'sous_total' => $item['prix'] * $item['quantite']
                ]);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('home')->with('success', 'Commande validée avec succès !');

        } catch(\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }
    }
}
