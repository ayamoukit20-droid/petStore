@extends('layouts.store')
@section('title', 'Paiement')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm mb-6"><a href="{{ route('home') }}" class="text-[#4A7C59] hover:underline">Accueil</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <a href="{{ route('cart.index') }}" class="text-[#4A7C59] hover:underline">Panier</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <span class="text-gray-600 font-medium">Paiement</span></nav>
    <h1 class="text-3xl font-extrabold mb-8 font-serif"><i class="bi bi-credit-card text-[#4A7C59] mr-2"></i><span class="text-[#4A7C59]">Paiement</span></h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.process') }}" method="POST" class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
                @csrf
                <h3 class="font-bold text-lg mb-4 text-[#4A7C59] flex items-center gap-2"><i class="bi bi-person-fill"></i>Informations de livraison</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div><label class="block text-sm font-medium text-gray-600 mb-1">Nom complet</label><input type="text" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50" value="{{ Auth::user()->name }}" readonly></div>
                    <div><label class="block text-sm font-medium text-gray-600 mb-1">Email</label><input type="email" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50" value="{{ Auth::user()->email }}" readonly></div>
                    <div><label class="block text-sm font-medium text-gray-600 mb-1">Telephone</label><input type="text" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50" value="{{ Auth::user()->telephone ?? 'N/A' }}" readonly></div>
                </div>
                <div class="mb-6"><label class="block text-sm font-medium text-gray-600 mb-1">Adresse</label><textarea class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-50" rows="2" readonly>{{ Auth::user()->adresse ?: 'Veuillez mettre a jour votre adresse dans votre profil.' }}</textarea></div>
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl mb-6 text-sm flex items-center gap-2"><i class="bi bi-info-circle-fill"></i> Le paiement est simule. Paiement a la livraison.</div>
                <div class="flex justify-between items-center">
                    <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-[#4A7C59] font-medium"><i class="bi bi-arrow-left mr-1"></i> Retour au panier</a>
                    <button type="submit" class="px-8 py-3 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-lg disabled:opacity-50" {{ !Auth::user()->adresse ? 'disabled' : '' }}><i class="bi bi-check-circle mr-1"></i> Confirmer la commande</button>
                </div>
            </form>
        </div>
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20 border border-gray-100">
                <h3 class="font-bold text-lg mb-4 font-serif">Votre commande</h3>
                @foreach($cart as $item)
                <div class="flex justify-between items-start py-2 border-b border-gray-100 last:border-0"><div><p class="font-medium text-sm truncate max-w-[150px]">{{ $item['nom'] }}</p><p class="text-xs text-gray-500">Qte: {{ $item['quantite'] }}</p></div><span class="text-sm font-semibold">{{ number_format($item['prix'] * $item['quantite'], 2) }} MAD</span></div>
                @endforeach
                <div class="flex justify-between mt-4 pt-3 border-t-2 border-[#4A7C59]/20"><span class="text-lg font-bold">Total</span><span class="text-lg font-extrabold text-[#4A7C59]">{{ number_format($total, 2) }} MAD</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
