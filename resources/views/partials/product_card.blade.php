<div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-500 overflow-hidden border border-gray-100 hover:-translate-y-2 transform hover-shine">
    <a href="{{ route('product.show', $product->id_produit) }}" class="block">
        <div class="relative aspect-square bg-gradient-to-br from-[#f0f7f0] to-[#FDF8F0] overflow-hidden">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->nom_produit }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            @else
                <div class="flex items-center justify-center h-full"><span class="paw-icon text-[#4A7C59]/20 text-6xl"></span></div>
            @endif
            @if($product->ancien_prix)
                <div class="absolute top-3 left-3 bg-red-500 text-white text-xs px-2.5 py-1 rounded-full font-bold shadow-md">-{{ round((($product->ancien_prix - $product->prix) / $product->ancien_prix) * 100) }}%</div>
            @endif
            @if($product->stock <= 0)
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center backdrop-blur-sm"><span class="bg-red-500 text-white px-4 py-2 rounded-full font-bold text-sm shadow-lg">Rupture de stock</span></div>
            @endif
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/20 to-transparent p-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex justify-end gap-2">
                @auth
                <button type="button" class="w-9 h-9 bg-white/90 backdrop-blur rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 hover:bg-white transition-all shadow-md btn-wishlist-card" data-id="{{ $product->id_produit }}" title="Ajouter aux favoris"><i class="bi bi-heart text-sm"></i></button>
                @endauth
            </div>
        </div>
    </a>
    <div class="p-4">
        <p class="text-xs text-[#4A7C59] font-semibold mb-1 uppercase tracking-wider">{{ $product->category->nom_categorie ?? 'General' }}</p>
        <a href="{{ route('product.show', $product->id_produit) }}"><h3 class="font-bold text-gray-800 text-sm mb-2 truncate hover:text-[#4A7C59] transition-colors">{{ $product->nom_produit }}</h3></a>
        <div class="flex items-center justify-between">
            <div>
                <span class="text-lg font-extrabold text-[#4A7C59]">{{ number_format($product->prix, 2) }} MAD</span>
                @if($product->ancien_prix)<span class="text-sm text-gray-400 line-through ml-1">{{ number_format($product->ancien_prix, 2) }} MAD</span>@endif
            </div>
            <button type="button" class="btn-add-cart w-10 h-10 bg-[#4A7C59] hover:bg-[#3d6648] text-white rounded-full flex items-center justify-center transition-all duration-300 shadow-md hover:shadow-lg hover:scale-110 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100" data-id="{{ $product->id_produit }}" {{ $product->stock <= 0 ? 'disabled' : '' }} title="Ajouter au panier">
                <i class="bi bi-cart-plus text-sm"></i>
            </button>
        </div>
    </div>
</div>
