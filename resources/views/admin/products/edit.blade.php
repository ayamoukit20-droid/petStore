@extends('layouts.admin')
@section('page-title', 'Modifier le produit')
@section('content')
<div class="max-w-4xl">
    <div class="flex items-center mb-6"><a href="{{ route('admin.products.index') }}" class="text-[#4A7C59] hover:underline mr-2"><i class="bi bi-arrow-left"></i></a><h1 class="text-2xl font-extrabold font-serif">Modifier le <span class="text-[#4A7C59]">Produit</span></h1></div>
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nom du produit *</label><input type="text" name="nom_produit" value="{{ old('nom_produit', $product->nom_produit) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]">@error('nom_produit')<small class="text-red-500">{{ $message }}</small>@enderror</div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Categorie *</label><select name="id_categorie" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" required>@foreach($categories as $cat)<option value="{{ $cat->id_categorie }}" {{ old('id_categorie',$product->id_categorie)==$cat->id_categorie?'selected':'' }}>{{ $cat->nom_categorie }}</option>@endforeach</select></div>
        </div>
        <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30">{{ old('description', $product->description) }}</textarea></div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Prix *</label><input type="number" name="prix" value="{{ old('prix', $product->prix) }}" step="0.01" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Ancien prix</label><input type="number" name="ancien_prix" value="{{ old('ancien_prix', $product->ancien_prix) }}" step="0.01" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Stock *</label><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                @if($product->image)<div class="mb-2"><label class="block text-sm font-medium text-gray-700 mb-1">Image actuelle</label><img src="{{ asset('storage/'.$product->image) }}" class="rounded-xl max-h-32 shadow" alt=""></div>@endif
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ $product->image ? 'Changer l\'image' : 'Image' }}</label><input type="file" name="image" class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:bg-[#4A7C59]/10 file:text-[#4A7C59] file:font-semibold file:text-sm" accept="image/*">
            </div>
            <div class="flex items-end pb-2"><label class="flex items-center cursor-pointer gap-2"><input type="checkbox" name="en_vedette" value="1" {{ old('en_vedette', $product->en_vedette)?'checked':'' }} class="rounded text-[#4A7C59] focus:ring-[#4A7C59]/40 w-5 h-5"><span class="font-medium text-sm"><i class="bi bi-star-fill text-yellow-500 mr-1"></i> Produit en vedette</span></label></div>
        </div>
        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
            <a href="{{ route('admin.products.index') }}" class="text-gray-500 hover:text-gray-700 font-medium"><i class="bi bi-arrow-left mr-1"></i> Annuler</a>
            <button type="submit" class="px-6 py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-check-lg mr-1"></i> Mettre a jour</button>
        </div>
    </form>
</div>
@endsection
