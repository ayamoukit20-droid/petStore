<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalVentes = Order::where('statut', 'livrée')->sum('total');
        $nombreClients = User::where('role', 'client')->count();
        $produitsEnStock = Product::sum('stock');
        $totalCommandes = Order::count();
        $commandesEnAttente = Order::where('statut', 'en attente')->count();
        $commandesReccentes = Order::with('client')->latest()->take(5)->get();

        // Top 5 produits les plus vendus
        $topProduits = OrderItem::select('id_produit', DB::raw('SUM(quantite) as total_vendu'), DB::raw('SUM(sous_total) as total_ca'))
            ->groupBy('id_produit')
            ->orderByDesc('total_vendu')
            ->take(5)
            ->with('product')
            ->get();

        // Ventes par mois (6 derniers mois)
        $ventesParMois = Order::where('statut', 'livrée')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('MONTH(created_at) as mois'),
                DB::raw('YEAR(created_at) as annee'),
                DB::raw('SUM(total) as total_ventes'),
                DB::raw('COUNT(*) as nombre_commandes')
            )
            ->groupBy('mois', 'annee')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get();

        // Commandes par statut
        $commandesParStatut = Order::select('statut', DB::raw('COUNT(*) as count'))
            ->groupBy('statut')
            ->get()
            ->pluck('count', 'statut');

        // Stock faible (< 5)
        $stockFaible = Product::where('stock', '<', 5)->where('stock', '>', 0)->count();
        $rupture = Product::where('stock', 0)->count();

        return view('admin.dashboard', compact(
            'totalVentes', 'nombreClients', 'produitsEnStock', 'totalCommandes',
            'commandesEnAttente', 'commandesReccentes', 'topProduits',
            'ventesParMois', 'commandesParStatut', 'stockFaible', 'rupture'
        ));
    }
}
