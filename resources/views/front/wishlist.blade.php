@extends('layouts.store')
@section('title', 'Mes Favoris')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-extrabold mb-8 font-serif"><i class="bi bi-heart text-red-500 mr-2"></i>Mes <span class="text-[#4A7C59]">Favoris</span></h1>
    @if($wishlists->isEmpty())
    <div class="bg-white rounded-2xl shadow-md p-12 text-center border border-gray-100">
        <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4"><i class="bi bi-heart text-red-400 text-3xl"></i></div>
        <h3 class="text-2xl font-bold text-gray-700 mb-2 font-serif">Votre liste de favoris est vide</h3>
        <p class="text-gray-500 mb-6">Parcourez nos produits et ajoutez vos preferes !</p>
        <a href="{{ route('shop.index') }}" class="inline-flex items-center px-8 py-3 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-lg">Parcourir la boutique</a>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($wishlists as $wishlist)
        <div class="relative" id="wish-{{ $wishlist->id }}">
            @include('partials.product_card', ['product' => $wishlist->product])
            <button class="absolute top-3 right-3 w-9 h-9 bg-red-500 text-white rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-all z-10 hover:scale-110"
                onclick="fetch('{{ route('wishlist.toggle') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','X-Requested-With':'XMLHttpRequest'},body:JSON.stringify({product_id:{{ $wishlist->id_produit }}})}).then(r=>r.json()).then(d=>{if(d.success){document.getElementById('wish-{{ $wishlist->id }}').remove();showToast(d.message,'success')}})" title="Retirer">
                <i class="bi bi-heart-fill text-sm"></i>
            </button>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

