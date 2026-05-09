@extends('layouts.admin')
@section('page-title', 'Commandes')
@section('content')
<h1 class="text-2xl font-extrabold font-serif mb-6">Gestion des <span class="text-[#4A7C59]">Commandes</span></h1>
<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#f0f7f0]"><tr>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">N</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Client</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Date</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Total</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Statut</th>
                <th class="text-right px-5 py-3 text-gray-600 font-semibold">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($orders as $order)
            <tr class="border-b border-gray-50 hover:bg-[#FDF8F0] transition-colors">
                <td class="px-5 py-3 font-bold">#{{ $order->id_commande }}</td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-full bg-[#4A7C59]/10 text-[#4A7C59] flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($order->client->name ?? 'N', 0, 1)) }}</div>
                        <span class="font-medium">{{ $order->client->name ?? 'N/A' }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-5 py-3 font-bold text-[#4A7C59]">{{ number_format($order->total, 2) }} MAD</td>
                <td class="px-5 py-3">
                    @if($order->statut == 'en attente')<span class="bg-yellow-100 text-yellow-700 px-2.5 py-0.5 rounded-full text-xs font-semibold"><i class="bi bi-clock mr-1"></i>En attente</span>
                    @elseif($order->statut == 'confirmée')<span class="bg-purple-100 text-purple-700 px-2.5 py-0.5 rounded-full text-xs font-semibold"><i class="bi bi-hand-thumbs-up mr-1"></i>Confirmée</span>
                    @elseif($order->statut == 'expédiée')<span class="bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold"><i class="bi bi-truck mr-1"></i>Expédiée</span>
                    @elseif($order->statut == 'livrée')<span class="bg-green-100 text-green-700 px-2.5 py-0.5 rounded-full text-xs font-semibold"><i class="bi bi-check-circle mr-1"></i>Livrée</span>
                    @elseif($order->statut == 'annulée')<span class="bg-red-100 text-red-700 px-2.5 py-0.5 rounded-full text-xs font-semibold"><i class="bi bi-x-circle mr-1"></i>Annulée</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex items-center px-3 py-1.5 bg-[#4A7C59]/10 text-[#4A7C59] rounded-lg text-xs font-semibold hover:bg-[#4A7C59] hover:text-white transition-all"><i class="bi bi-eye mr-1"></i> Details</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucune commande.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
