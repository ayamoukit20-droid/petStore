@extends('layouts.store')
@section('title', 'Tableau de bord')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-extrabold mb-8 font-serif">Bienvenue, <span class="text-[#4A7C59]">{{ $user->name }}</span></h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        @foreach([['bi-bag-check','Total commandes',$totalOrders,'#4A7C59','#e8f5e9'],['bi-wallet2','Total depense',number_format($totalSpent,2).' $','#2563eb','#dbeafe'],['bi-calendar-check','Membre depuis',$user->created_at->format('d/m/Y'),'#7c3aed','#ede9fe']] as $s)
        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 reveal hover-shine hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <div><p class="text-sm text-gray-500 uppercase font-semibold">{{ $s[1] }}</p><p class="text-3xl font-extrabold text-gray-800 mt-1">{{ $s[2] }}</p></div>
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background:{{ $s[4] }};color:{{ $s[3] }}"><i class="bi {{ $s[0] }} text-2xl"></i></div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 reveal">
                <div class="flex justify-between items-center mb-4"><h3 class="font-bold text-lg font-serif">Commandes recentes</h3><a href="{{ route('client.orders') }}" class="text-[#4A7C59] text-sm font-semibold hover:underline">Voir tout <i class="bi bi-arrow-right"></i></a></div>
                @forelse($recentOrders as $order)
                <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                    <div><p class="font-bold text-gray-800">#{{ $order->id_commande }}</p><p class="text-xs text-gray-500">{{ $order->created_at->format('d/m/Y') }}</p></div>
                    <div class="text-right"><p class="font-bold text-[#4A7C59]">{{ number_format($order->total, 2) }} MAD</p>
                        @if($order->statut == 'en attente')<span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full font-semibold">En attente</span>
                        @elseif($order->statut == 'expédiée')<span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full font-semibold">Expediee</span>
                        @else<span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold">Livree</span>@endif
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-6">Aucune commande. <a href="{{ route('shop.index') }}" class="text-[#4A7C59] font-semibold hover:underline">Commencez vos achats !</a></p>
                @endforelse
            </div>
        </div>
        <div>
            <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 reveal">
                <h3 class="font-bold text-lg mb-4 font-serif">Acces rapide</h3>
                <div class="space-y-2">
                    @foreach([['shop.index','bi-bag','Parcourir la boutique','#4A7C59'],['wishlist.index','bi-heart','Mes favoris','#ef4444'],['cart.index','bi-cart3','Mon panier','#2563eb'],['profile.edit','bi-person-gear','Mon profil','#7c3aed']] as $l)
                    <a href="{{ route($l[0]) }}" class="flex items-center p-3 rounded-xl hover:bg-[#f0f7f0] transition-all duration-300 group"><i class="bi {{ $l[1] }} mr-3 text-xl" style="color:{{ $l[3] }}"></i><span class="font-medium group-hover:translate-x-1 transition-transform">{{ $l[2] }}</span></a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
