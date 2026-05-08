@extends('layouts.admin')
@section('page-title', 'Produits')
@section('content')
<div class="flex flex-wrap justify-between items-center mb-6">
    <h1 class="text-2xl font-extrabold font-serif">Gestion des <span class="text-[#4A7C59]">Produits</span></h1>
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-5 py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-plus-lg mr-2"></i> Nouveau produit</a>
</div>
<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#f0f7f0]"><tr>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Image</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Nom</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Categorie</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Prix</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Stock</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Vedette</th>
                <th class="text-right px-5 py-3 text-gray-600 font-semibold">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($products as $product)
            <tr class="border-b border-gray-50 hover:bg-[#FDF8F0] transition-colors">
                <td class="px-5 py-3"><div class="w-12 h-12 rounded-lg overflow-hidden bg-[#f0f7f0]">
                    @if($product->image)<img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover" alt="">
                    @else<div class="w-full h-full flex items-center justify-center"><span class="paw-icon text-[#4A7C59]/20 text-lg"></span></div>@endif
                </div></td>
                <td class="px-5 py-3 font-semibold">{{ $product->nom_produit }}</td>
                <td class="px-5 py-3"><span class="bg-[#4A7C59]/10 text-[#4A7C59] px-2 py-0.5 rounded-full text-xs font-semibold">{{ $product->category->nom_categorie ?? 'N/A' }}</span></td>
                <td class="px-5 py-3">
                    <span class="font-bold text-[#4A7C59]">{{ number_format($product->prix, 2) }} MAD</span>
                    @if($product->ancien_prix)<br><span class="text-xs text-gray-400 line-through">{{ number_format($product->ancien_prix, 2) }} MAD</span>@endif
                </td>
                <td class="px-5 py-3">
                    @if($product->stock > 5)<span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $product->stock }}</span>
                    @elseif($product->stock > 0)<span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">{{ $product->stock }}</span>
                    @else<span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-semibold">Rupture</span>@endif
                </td>
                <td class="px-5 py-3">@if($product->en_vedette)<i class="bi bi-star-fill text-yellow-500"></i>@else<i class="bi bi-star text-gray-300"></i>@endif</td>
                <td class="px-5 py-3 text-right">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('admin.products.edit', $product) }}" class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-100 transition-colors" title="Modifier"><i class="bi bi-pencil text-xs"></i></a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')
                            <button class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-colors" title="Supprimer"><i class="bi bi-trash3 text-xs"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="px-5 py-8 text-center text-gray-400">Aucun produit enregistre.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
