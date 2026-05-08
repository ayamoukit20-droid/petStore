@extends('layouts.store')
@section('title', 'Mes Commandes')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm mb-6"><a href="{{ route('client.dashboard') }}" class="text-[#4A7C59] hover:underline">Tableau de bord</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <span class="text-gray-600 font-medium">Mes commandes</span></nav>
    <h1 class="text-3xl font-extrabold mb-8 font-serif"><i class="bi bi-bag-check text-[#4A7C59] mr-2"></i>Mes <span class="text-[#4A7C59]">Commandes</span></h1>
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
        @forelse($orders as $order)
        <div class="p-4 border-b border-gray-100 last:border-0 hover:bg-[#FDF8F0] transition-colors">
            <div class="flex flex-wrap justify-between items-start gap-4">
                <div><p class="font-bold text-gray-800 text-lg">#{{ $order->id_commande }}</p><p class="text-sm text-gray-500">{{ $order->created_at->format('d F Y - H:i') }}</p></div>
                <div class="text-right"><p class="text-xl font-extrabold text-[#4A7C59]">{{ number_format($order->total, 2) }} MAD</p>
                    @if($order->statut == 'en attente')<span class="inline-flex items-center bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="bi bi-clock mr-1"></i>En attente</span>
                    @elseif($order->statut == 'expédiée')<span class="inline-flex items-center bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="bi bi-truck mr-1"></i>Expediee</span>
                    @else<span class="inline-flex items-center bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="bi bi-check-circle mr-1"></i>Livree</span>@endif
                </div>
            </div>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach($order->items as $item)
                <span class="inline-flex items-center bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-medium">{{ $item->product->nom_produit ?? 'Produit' }} x {{ $item->quantite }}</span>
                @endforeach
            </div>
        </div>
        @empty
        <div class="p-12 text-center">
            <div class="w-16 h-16 bg-[#4A7C59]/10 rounded-full flex items-center justify-center mx-auto mb-4"><i class="bi bi-bag-x text-[#4A7C59] text-2xl"></i></div>
            <h3 class="text-xl font-bold text-gray-700 mb-2 font-serif">Aucune commande</h3>
            <a href="{{ route('shop.index') }}" class="text-[#4A7C59] font-semibold hover:underline">Commencer vos achats <i class="bi bi-arrow-right"></i></a>
        </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection
