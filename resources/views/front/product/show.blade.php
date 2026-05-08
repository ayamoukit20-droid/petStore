@extends('layouts.store')
@section('title', $product->nom_produit)
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm mb-6"><a href="{{ route('home') }}" class="text-[#4A7C59] hover:underline">Accueil</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <a href="{{ route('shop.index') }}" class="text-[#4A7C59] hover:underline">Boutique</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <span class="text-gray-600 font-medium">{{ $product->nom_produit }}</span></nav>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 anim-fade-left">
            <div class="aspect-square bg-gradient-to-br from-[#f0f7f0] to-[#FDF8F0] flex items-center justify-center relative">
                @if($product->image)<img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nom_produit }}" class="w-full h-full object-cover">
                @else<span class="paw-icon text-[#4A7C59]/15 text-[120px]"></span>@endif
                @if($product->ancien_prix)<div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1.5 rounded-full font-bold text-sm shadow-lg">-{{ round((($product->ancien_prix - $product->prix) / $product->ancien_prix) * 100) }}%</div>@endif
            </div>
        </div>
        <div class="anim-fade-right">
            <span class="inline-flex items-center gap-1 bg-[#4A7C59]/10 text-[#4A7C59] px-3 py-1 rounded-full text-xs font-semibold uppercase mb-3"><i class="bi bi-tag-fill text-[10px]"></i> {{ $product->category->nom_categorie ?? 'General' }}</span>
            <h1 class="text-3xl font-extrabold text-gray-800 mb-3 font-serif">{{ $product->nom_produit }}</h1>
            <div class="flex items-center gap-3 mb-4">
                <span class="text-3xl font-extrabold text-[#4A7C59]">{{ number_format($product->prix, 2) }} MAD</span>
                @if($product->ancien_prix)<span class="text-xl text-gray-400 line-through">{{ number_format($product->ancien_prix, 2) }} MAD</span>
                <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-sm font-bold">Economisez {{ number_format($product->ancien_prix - $product->prix, 2) }} MAD</span>@endif
            </div>
            <div class="flex items-center gap-2 mb-6">
                @if($product->stock > 0)<span class="inline-flex items-center bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="bi bi-check-circle-fill mr-1"></i> En stock ({{ $product->stock }})</span>
                @else<span class="inline-flex items-center bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold"><i class="bi bi-x-circle-fill mr-1"></i> Rupture de stock</span>@endif
            </div>
            @if($product->description)<div class="mb-6"><h3 class="font-bold text-gray-700 mb-2">Description</h3><p class="text-gray-600 leading-relaxed">{{ $product->description }}</p></div>@endif
            <div class="flex items-center gap-4 mb-6" x-data="{ qty: 1 }">
                <div class="flex items-center border border-gray-200 rounded-full overflow-hidden bg-gray-50">
                    <button @click="qty = Math.max(1, qty-1)" class="px-4 py-2.5 text-[#4A7C59] hover:bg-[#4A7C59]/10 font-bold text-lg transition-colors">-</button>
                    <input type="number" x-model="qty" min="1" max="{{ $product->stock }}" class="w-14 text-center border-0 bg-transparent focus:ring-0 font-bold">
                    <button @click="qty = Math.min({{ $product->stock }}, qty+1)" class="px-4 py-2.5 text-[#4A7C59] hover:bg-[#4A7C59]/10 font-bold text-lg transition-colors">+</button>
                </div>
                <button type="button" class="flex-1 py-3.5 bg-[#4A7C59] text-white rounded-full font-bold text-lg hover:bg-[#3d6648] transition-all duration-300 shadow-lg hover:shadow-xl disabled:opacity-50 group" {{ $product->stock <= 0 ? 'disabled' : '' }}
                    @click="let btn=$el,o=btn.innerHTML;btn.innerHTML='Ajout en cours...';btn.disabled=true;fetch('{{ route('cart.add') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','X-Requested-With':'XMLHttpRequest'},body:JSON.stringify({product_id:{{ $product->id_produit }},quantity:qty})}).then(r=>r.json()).then(d=>{btn.innerHTML=o;btn.disabled=false;if(d.success){showToast(d.message,'success');document.getElementById('cart-count').innerText=Object.keys(d.cart).length}else showToast(d.message||'Erreur','error')}).catch(()=>{btn.innerHTML=o;btn.disabled=false;showToast('Erreur','error')})">
                    <i class="bi bi-cart-plus mr-2 group-hover:scale-110 inline-block transition-transform"></i> Ajouter au panier
                </button>
            </div>
            @auth
            <button type="button" class="w-full py-3 border-2 border-[#4A7C59] text-[#4A7C59] rounded-full font-bold hover:bg-[#4A7C59]/5 transition-all duration-300 mb-6 group"
                onclick="fetch('{{ route('wishlist.toggle') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','X-Requested-With':'XMLHttpRequest'},body:JSON.stringify({product_id:{{ $product->id_produit }}})}).then(r=>r.json()).then(d=>{if(d.success) { showToast(d.message,'success'); } else { showToast(d.message||'Erreur', 'error'); }})">
                <i class="bi bi-heart mr-2 group-hover:text-red-500 transition-colors"></i> Ajouter aux favoris
            </button>
            @endauth
            <div class="grid grid-cols-3 gap-3">
                @foreach([['bi-truck','Livraison gratuite'],['bi-shield-check','Qualite garantie'],['bi-arrow-repeat','Retours faciles']] as $f)
                <div class="text-center p-3 bg-[#f0f7f0] rounded-xl"><i class="bi {{ $f[0] }} text-[#4A7C59] text-xl mb-1 block"></i><span class="text-xs text-gray-600">{{ $f[1] }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
    @if($relatedProducts->count() > 0)
    <div class="mt-16 reveal"><h2 class="text-2xl font-bold mb-6 font-serif">Produits <span class="text-[#4A7C59]">Similaires</span></h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">@foreach($relatedProducts as $rp)@include('partials.product_card', ['product' => $rp])@endforeach</div>
    </div>
    @endif
</div>
@endsection
