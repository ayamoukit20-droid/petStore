@extends('layouts.store')
@section('title', 'Mon Panier')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm mb-6"><a href="{{ route('home') }}" class="text-[#4A7C59] hover:underline">Accueil</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <span class="text-gray-600 font-medium">Panier</span></nav>
    <h1 class="text-3xl font-extrabold mb-8 font-serif"><i class="bi bi-cart3 text-[#4A7C59] mr-2"></i>Mon <span class="text-[#4A7C59]">Panier</span></h1>
    @if(empty($cart))
    <div class="bg-white rounded-2xl shadow-md p-12 text-center border border-gray-100 reveal">
        <div class="w-20 h-20 bg-[#4A7C59]/10 rounded-full flex items-center justify-center mx-auto mb-4"><i class="bi bi-cart-x text-[#4A7C59] text-3xl"></i></div>
        <h3 class="text-2xl font-bold text-gray-700 mb-2 font-serif">Votre panier est vide</h3>
        <p class="text-gray-500 mb-6">Decouvrez nos produits et commencez vos achats !</p>
        <a href="{{ route('shop.index') }}" class="inline-flex items-center px-8 py-3 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-lg"><i class="bi bi-bag mr-2"></i> Parcourir la boutique</a>
    </div>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
                @foreach($cart as $id => $item)
                <div class="flex items-center gap-4 p-4 border-b border-gray-100 last:border-0 hover:bg-[#FDF8F0] transition-colors" id="cart-item-{{ $id }}">
                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-[#f0f7f0] flex-shrink-0">
                        @if($item['image'])<img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-cover" alt="">
                        @else<div class="w-full h-full flex items-center justify-center"><span class="paw-icon text-[#4A7C59]/20 text-2xl"></span></div>@endif
                    </div>
                    <div class="flex-1 min-w-0"><h4 class="font-bold text-gray-800 truncate">{{ $item['nom'] }}</h4><p class="text-[#4A7C59] font-semibold">{{ number_format($item['prix'], 2) }} MAD</p></div>
                    <div class="flex items-center border border-gray-200 rounded-full bg-gray-50">
                        <button class="px-3 py-1 text-[#4A7C59] hover:bg-[#4A7C59]/10 font-bold decrease-qty" data-id="{{ $id }}">-</button>
                        <input type="number" class="w-12 text-center border-0 bg-transparent focus:ring-0 text-sm font-bold update-cart" data-id="{{ $id }}" value="{{ $item['quantite'] }}" min="1" max="{{ $item['max_stock'] }}">
                        <button class="px-3 py-1 text-[#4A7C59] hover:bg-[#4A7C59]/10 font-bold increase-qty" data-id="{{ $id }}">+</button>
                    </div>
                    <div class="text-right w-24"><p class="font-bold text-gray-800">{{ number_format($item['prix'] * $item['quantite'], 2) }} MAD</p></div>
                    <button class="text-gray-400 hover:text-red-500 p-2 hover:bg-red-50 rounded-full transition-all remove-from-cart" data-id="{{ $id }}"><i class="bi bi-trash3"></i></button>
                </div>
                @endforeach
            </div>
        </div>
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20 border border-gray-100">
                <h3 class="font-bold text-lg mb-4 font-serif">Resume de la commande</h3>
                <div class="flex justify-between mb-3"><span class="text-gray-500">Sous-total</span><span class="font-semibold">{{ number_format($total, 2) }} MAD</span></div>
                <div class="flex justify-between mb-3 pb-3 border-b border-gray-100"><span class="text-gray-500">Livraison</span><span class="text-[#4A7C59] font-semibold">Gratuite</span></div>
                <div class="flex justify-between mb-6"><span class="text-xl font-bold">Total</span><span class="text-xl font-extrabold text-[#4A7C59]">{{ number_format($total, 2) }} MAD</span></div>
                <a href="{{ route('checkout.index') }}" class="block w-full py-3 bg-[#4A7C59] text-white rounded-full font-bold text-center hover:bg-[#3d6648] transition-all shadow-lg"><i class="bi bi-lock-fill mr-1"></i> Commander</a>
                <a href="{{ route('shop.index') }}" class="block text-center text-sm text-gray-500 hover:text-[#4A7C59] mt-3">Continuer mes achats <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const csrf = document.querySelector('meta[name=csrf-token]').content;
    const headers = {'Content-Type':'application/json','X-CSRF-TOKEN':csrf,'X-Requested-With':'XMLHttpRequest'};
    document.querySelectorAll('.update-cart').forEach(input => { input.addEventListener('change', function() { fetch('{{ route("cart.update") }}', {method:'POST',headers,body:JSON.stringify({id:this.dataset.id,quantity:this.value})}).then(r=>r.json()).then(d=>{if(d.success) window.location.reload(); else{showToast(d.message||'Erreur','error');this.value=this.defaultValue}}).catch(()=>showToast('Erreur','error')); }); });
    document.querySelectorAll('.increase-qty').forEach(btn => { btn.addEventListener('click', function() { const i=this.parentElement.querySelector('input'); if(parseInt(i.value)<parseInt(i.max)){i.value=parseInt(i.value)+1;i.dispatchEvent(new Event('change'));} }); });
    document.querySelectorAll('.decrease-qty').forEach(btn => { btn.addEventListener('click', function() { const i=this.parentElement.querySelector('input'); if(parseInt(i.value)>1){i.value=parseInt(i.value)-1;i.dispatchEvent(new Event('change'));} }); });
    document.querySelectorAll('.remove-from-cart').forEach(btn => { btn.addEventListener('click', function() { fetch('{{ route("cart.remove") }}', {method:'POST',headers,body:JSON.stringify({id:this.dataset.id})}).then(r=>r.json()).then(d=>{if(d.success) window.location.reload()}).catch(()=>showToast('Erreur','error')); }); });
});
</script>
@endpush
