<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recentOrders = Order::with('items.product')
            ->where('id_client', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $totalOrders = Order::where('id_client', $user->id)->count();
        $totalSpent = Order::where('id_client', $user->id)->where('statut', 'livrée')->sum('total');

        return view('front.dashboard', compact('user', 'recentOrders', 'totalOrders', 'totalSpent'));
    }

    public function orders()
    {
        $orders = Order::with('items.product')
            ->where('id_client', Auth::id())
            ->latest()
            ->paginate(10);

        return view('front.orders', compact('orders'));
    }
}
