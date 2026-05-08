@extends('layouts.admin')
@section('page-title', 'Modifier la categorie')
@section('content')
<div class="max-w-2xl">
    <div class="flex items-center mb-6"><a href="{{ route('admin.categories.index') }}" class="text-[#4A7C59] hover:underline mr-2"><i class="bi bi-arrow-left"></i></a><h1 class="text-2xl font-extrabold font-serif">Modifier la <span class="text-[#4A7C59]">Categorie</span></h1></div>
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        @csrf @method('PUT')
        <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Nom *</label><input type="text" name="nom_categorie" value="{{ old('nom_categorie', $category->nom_categorie) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]">@error('nom_categorie')<small class="text-red-500">{{ $message }}</small>@enderror</div>
        <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Description</label><textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30">{{ old('description', $category->description) }}</textarea></div>
        @if($category->image)<div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Image actuelle</label><img src="{{ asset('storage/'.$category->image) }}" class="rounded-xl max-h-32 shadow" alt=""></div>@endif
        <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">{{ $category->image ? 'Changer l\'image' : 'Image' }}</label><input type="file" name="image" class="w-full px-4 py-2 rounded-xl border border-gray-200 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-full file:border-0 file:bg-[#4A7C59]/10 file:text-[#4A7C59] file:font-semibold file:text-sm" accept="image/*"></div>
        <div class="flex justify-between items-center pt-4 border-t border-gray-100">
            <a href="{{ route('admin.categories.index') }}" class="text-gray-500 hover:text-gray-700 font-medium"><i class="bi bi-arrow-left mr-1"></i> Annuler</a>
            <button type="submit" class="px-6 py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-check-lg mr-1"></i> Mettre a jour</button>
        </div>
    </form>
</div>
@endsection
