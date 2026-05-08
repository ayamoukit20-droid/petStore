@extends('layouts.store')
@section('title', 'A propos')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12 anim-fade-up">
        <h1 class="text-4xl font-extrabold mb-4 font-serif">A propos de <span class="text-[#4A7C59]">PetStore</span></h1>
        <p class="text-gray-600 max-w-2xl mx-auto text-lg">Nous sommes passionnes par le bien-etre de vos animaux. Qualite, soin et amour dans chaque produit.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
        <div class="bg-gradient-to-br from-[#f0f7f0] to-[#FDF8F0] rounded-3xl overflow-hidden shadow-lg anim-fade-left"><img src="{{ asset('storage/assets/hero_pets.png') }}" alt="Nos animaux" class="w-full h-80 object-cover"></div>
        <div class="anim-fade-right">
            <h2 class="text-2xl font-bold mb-4 font-serif">Notre <span class="text-[#4A7C59]">Histoire</span></h2>
            <p class="text-gray-600 mb-4 leading-relaxed">Fondee avec une mission simple : rendre les produits premium pour animaux accessibles a tous les maitres. Nous croyons que chaque compagnon a poils, plumes ou ecailles merite le meilleur.</p>
            <p class="text-gray-600 leading-relaxed">Notre equipe de passionnes selectionne chaque produit avec soin, en veillant a respecter nos standards eleves de qualite, securite et durabilite.</p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([['bi-bullseye','Notre Mission','Fournir des produits de qualite superieure et abordables qui ameliorent la vie des animaux et de leurs maitres.'],['bi-eye','Notre Vision','Devenir la boutique en ligne la plus fiable pour les produits pour animaux.'],['bi-heart','Nos Valeurs','Qualite, compassion, durabilite et satisfaction client guident tout ce que nous faisons.']] as $index => $item)
        <div class="bg-white rounded-2xl shadow-md p-8 text-center border border-gray-100 hover:-translate-y-2 transition-all duration-500 reveal anim-delay-{{ $index + 1 }} hover-shine">
            <div class="w-14 h-14 bg-[#4A7C59]/10 rounded-2xl flex items-center justify-center mx-auto mb-4"><i class="bi {{ $item[0] }} text-[#4A7C59] text-2xl"></i></div>
            <h3 class="text-xl font-bold mb-3 font-serif">{{ $item[1] }}</h3>
            <p class="text-gray-600 text-sm">{{ $item[2] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection
