@extends('layouts.store')
@section('title', 'Boutique')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm mb-6"><a href="{{ route('home') }}" class="text-[#4A7C59] hover:underline">Accueil</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <span class="text-gray-600 font-medium">Boutique</span></nav>
    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20 border border-gray-100">
                <h3 class="font-bold text-lg mb-4 flex items-center font-serif"><i class="bi bi-funnel text-[#4A7C59] mr-2"></i>Filtres</h3>
                <form id="filter-form" action="{{ route('shop.index') }}" method="GET">
                    <div class="mb-5"><label class="block text-sm font-semibold text-gray-500 uppercase mb-2">Recherche</label><input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher un produit..." class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59] text-sm"></div>
                    <div class="mb-5"><label class="block text-sm font-semibold text-gray-500 uppercase mb-2">Categories</label>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer"><input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="text-[#4A7C59] focus:ring-[#4A7C59]/40 mr-2"> <span class="text-sm">Toutes les categories</span></label>
                            @foreach($categories as $cat)
                            <label class="flex items-center cursor-pointer"><input type="radio" name="category" value="{{ $cat->id_categorie }}" {{ request('category') == $cat->id_categorie ? 'checked' : '' }} class="text-[#4A7C59] focus:ring-[#4A7C59]/40 mr-2"> <span class="text-sm">{{ $cat->nom_categorie }} ({{ $cat->products_count }})</span></label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-5"><label class="block text-sm font-semibold text-gray-500 uppercase mb-2">Fourchette de prix</label>
                        <div class="flex gap-2"><input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-1/2 px-3 py-2 rounded-xl border border-gray-200 bg-gray-50 text-sm" min="0"><input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-1/2 px-3 py-2 rounded-xl border border-gray-200 bg-gray-50 text-sm" min="0"></div>
                    </div>
                    <div class="mb-5"><label class="flex items-center cursor-pointer"><input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} class="text-[#4A7C59] rounded focus:ring-[#4A7C59]/40 mr-2"> <span class="text-sm font-medium">En stock uniquement</span></label></div>
                    <div class="mb-5"><label class="block text-sm font-semibold text-gray-500 uppercase mb-2">Trier par</label>
                        <select name="sort" class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:ring-2 focus:ring-[#4A7C59]/30">
                            <option value="newest" {{ request('sort')=='newest'?'selected':'' }}>Plus recents</option>
                            <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Prix croissant</option>
                            <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Prix decroissant</option>
                            <option value="name" {{ request('sort')=='name'?'selected':'' }}>Nom : A a Z</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-[#4A7C59] text-white rounded-full font-semibold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-search mr-1"></i> Appliquer</button>
                    <a href="{{ route('shop.index') }}" class="block text-center text-sm text-gray-500 hover:text-[#4A7C59] mt-2">Reinitialiser</a>
                </form>
            </div>
        </aside>
        <div class="flex-1">
            <div class="flex justify-between items-center mb-6"><p class="text-gray-500 text-sm"><span class="font-bold text-gray-800">{{ $products->total() }}</span> produits trouves</p></div>
            <div id="product-list" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">@include('partials.product_grid', ['products' => $products])</div>
            <div class="mt-8">{{ $products->links() }}</div>
        </div>
    </div>
</div>
@endsection

