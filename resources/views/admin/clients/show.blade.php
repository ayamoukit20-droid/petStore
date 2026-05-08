@extends('layouts.admin')
@section('page-title', 'Client: '.$client->name)
@section('content')
<div class="flex items-center mb-6"><a href="{{ route('admin.clients.index') }}" class="text-[#4A7C59] hover:underline mr-2"><i class="bi bi-arrow-left"></i></a><h1 class="text-2xl font-extrabold font-serif">Fiche <span class="text-[#4A7C59]">Client</span></h1></div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div>
        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
            <div class="text-center mb-4">
                <div class="w-20 h-20 rounded-full bg-[#4A7C59] text-white flex items-center justify-center font-bold text-3xl mx-auto mb-3">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                <h3 class="font-bold text-lg">{{ $client->name }}</h3>
                <p class="text-sm text-gray-400">Membre depuis {{ $client->created_at->format('d/m/Y') }}</p>
            </div>
            <div class="space-y-3 border-t border-gray-100 pt-4">
                <p class="text-sm flex items-center gap-2"><i class="bi bi-envelope text-[#4A7C59]"></i> {{ $client->email }}</p>
                <p class="text-sm flex items-center gap-2"><i class="bi bi-telephone text-[#4A7C59]"></i> {{ $client->telephone ?? 'Non renseigne' }}</p>
                <p class="text-sm flex items-center gap-2"><i class="bi bi-geo-alt text-[#4A7C59]"></i> {{ $client->adresse ?? 'Non renseigne' }}</p>
            </div>
            <div class="grid grid-cols-2 gap-3 mt-4 pt-4 border-t border-gray-100">
                <div class="text-center p-3 bg-[#f0f7f0] rounded-xl"><p class="text-2xl font-extrabold text-[#4A7C59]">{{ $client->orders->count() }}</p><p class="text-xs text-gray-500">Commandes</p></div>
                <div class="text-center p-3 bg-[#f0f7f0] rounded-xl"><p class="text-2xl font-extrabold text-[#4A7C59]">{{ number_format($client->orders->sum('total'), 2) }} MAD</p><p class="text-xs text-gray-500">Total depense</p></div>
            </div>
        </div>
    </div>
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
            <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-receipt text-[#4A7C59]"></i> Historique des commandes</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b border-gray-100"><th class="text-left py-2 text-gray-500 font-semibold">N</th><th class="text-left py-2 text-gray-500 font-semibold">Date</th><th class="text-left py-2 text-gray-500 font-semibold">Total</th><th class="text-left py-2 text-gray-500 font-semibold">Statut</th><th class="text-right py-2 text-gray-500 font-semibold">Actions</th></tr></thead>
                    <tbody>
                    @forelse($client->orders as $order)
                    <tr class="border-b border-gray-50 hover:bg-[#FDF8F0] transition-colors">
                        <td class="py-2.5 font-bold">#{{ $order->id_commande }}</td>
                        <td class="py-2.5 text-gray-500">{{ $order->created_at->format('d/m/Y') }}</td>
                        <td class="py-2.5 font-semibold text-[#4A7C59]">{{ number_format($order->total, 2) }} MAD</td>
                        <td class="py-2.5">
                            @if($order->statut == 'en attente')<span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">En attente</span>
                            @elseif($order->statut == 'expédiée')<span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold">Expediee</span>
                            @else<span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">Livree</span>@endif
                        </td>
                        <td class="py-2.5 text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-[#4A7C59] hover:underline text-xs font-semibold"><i class="bi bi-eye mr-1"></i>Details</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-6 text-center text-gray-400">Aucune commande.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
