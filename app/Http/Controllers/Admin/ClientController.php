<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'client');

        if ($request->has('search') && $request->search != '') {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $clients = $query->withCount('orders')->latest()->paginate(10);
        return view('admin.clients.index', compact('clients'));
    }

    public function show($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        $orders = Order::with('items.product')
            ->where('id_client', $client->id)
            ->latest()
            ->paginate(10);

        return view('admin.clients.show', compact('client', 'orders'));
    }

    public function destroy($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé avec succès.');
    }
}
