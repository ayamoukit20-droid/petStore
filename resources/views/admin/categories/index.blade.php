@extends('layouts.admin')
@section('page-title', 'Categories')
@section('content')
<div class="flex flex-wrap justify-between items-center mb-6">
    <h1 class="text-2xl font-extrabold font-serif">Gestion des <span class="text-[#4A7C59]">Categories</span></h1>
    <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center px-5 py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-plus-lg mr-2"></i> Nouvelle categorie</a>
</div>
<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#f0f7f0]"><tr>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Image</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Nom</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Description</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Produits</th>
                <th class="text-right px-5 py-3 text-gray-600 font-semibold">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($categories as $cat)
            <tr class="border-b border-gray-50 hover:bg-[#FDF8F0] transition-colors">
                <td class="px-5 py-3"><div class="w-12 h-12 rounded-lg overflow-hidden bg-[#f0f7f0]">
                    @if($cat->image)<img src="{{ asset('storage/'.$cat->image) }}" class="w-full h-full object-cover" alt="">
                    @else<div class="w-full h-full flex items-center justify-center"><span class="paw-icon text-[#4A7C59]/20 text-lg"></span></div>@endif
                </div></td>
                <td class="px-5 py-3 font-semibold">{{ $cat->nom_categorie }}</td>
                <td class="px-5 py-3 text-gray-500 text-sm">{{ Str::limit($cat->description, 50) }}</td>
                <td class="px-5 py-3"><span class="bg-[#4A7C59]/10 text-[#4A7C59] px-2.5 py-0.5 rounded-full text-xs font-bold">{{ $cat->products_count ?? $cat->products()->count() }}</span></td>
                <td class="px-5 py-3 text-right">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="w-8 h-8 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-100 transition-colors" title="Modifier"><i class="bi bi-pencil text-xs"></i></a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Supprimer cette categorie ?')">@csrf @method('DELETE')
                            <button class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-colors" title="Supprimer"><i class="bi bi-trash3 text-xs"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Aucune categorie enregistree.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
