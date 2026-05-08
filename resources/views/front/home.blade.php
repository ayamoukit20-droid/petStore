@extends('layouts.store')
@section('title', 'Meilleurs Produits pour Animaux')
@section('content')

<!-- Section Hero -->
<section class="relative overflow-hidden paw-pattern" style="background-color: #fcf9f2; background-image: url('{{ asset('storage/assets/hero_pets.png') }}'); background-size: cover; background-position: center right; background-repeat: no-repeat;">
    <!-- Overlay for better text readability on smaller screens if the image overlaps -->
    <div class="absolute inset-0 bg-white/50 md:bg-transparent z-0"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-28 lg:py-32">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center min-h-[400px]">
            <div class="text-center md:text-left anim-fade-left">
                <!-- <span class="inline-flex items-center gap-1.5 bg-[#4A7C59]/10 text-[#4A7C59] px-4 py-1.5 rounded-full text-sm font-semibold mb-5 border border-[#4A7C59]/20">
                    <i class="bi bi-stars"></i> N&deg;1 Boutique Animaux en Ligne
                </span> -->
                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight mb-5 font-serif">
                    <span class="text-[#8B6914]">Les Meilleurs</span><br>
                    <span class="text-[#4A7C59]">Produits</span>
                </h1>
                <p class="text-lg text-gray-700 md:text-gray-600 mb-8 max-w-md leading-relaxed font-medium">
                    Gatez vos compagnons a quatre pattes avec une nourriture premium, des jouets, des couchages et des soins de qualite.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center px-8 py-4 bg-[#4A7C59] text-white rounded-full text-lg font-bold hover:bg-[#3d6648] transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1 transform group">
                        <i class="bi bi-bag-fill mr-2 group-hover:scale-110 transition-transform"></i> ACHETER MAINTENANT
                    </a>
                    <a href="#categories" class="inline-flex items-center justify-center px-8 py-4 border-2 border-[#4A7C59] text-[#4A7C59] bg-white/50 backdrop-blur-sm rounded-full text-lg font-bold hover:bg-[#4A7C59] hover:text-white transition-all duration-300">
                        Categories
                    </a>
                </div>
                <div class="flex items-center gap-8 mt-10 justify-center md:justify-start bg-white/60 backdrop-blur-md p-4 rounded-3xl inline-flex shadow-sm">
                    <div><span class="text-2xl font-extrabold text-gray-800 font-serif">2 400+</span><p class="text-xs text-gray-600 font-medium">Clients satisfaits</p></div>
                    <div class="w-px h-10 bg-gray-300"></div>
                    <div><span class="text-2xl font-extrabold text-gray-800 font-serif">350+</span><p class="text-xs text-gray-600 font-medium">Produits</p></div>
                    <div class="w-px h-10 bg-gray-300"></div>
                    <div><span class="text-2xl font-extrabold text-gray-800 font-serif">4.9/5</span><p class="text-xs text-gray-600 font-medium">Avis clients</p></div>
                </div>
            </div>
            <!-- The right column is left empty because the image is set as background -->
            <div></div>
        </div>
    </div>
    <div class="absolute bottom-0 w-full z-10"><svg viewBox="0 0 1440 60" fill="none"><path d="M0 60L60 50C120 40 240 20 360 15C480 10 600 20 720 25C840 30 960 30 1080 25C1200 20 1320 10 1380 5L1440 0V60H0Z" fill="#FDF8F0"/></svg></div>
</section>

<!-- Acheter par Categorie -->
<section id="categories" class="py-16 bg-[#FDF8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl md:text-4xl font-bold font-serif">Acheter par <span class="text-[#4A7C59]">Categorie</span></h2>
            <p class="text-gray-500 mt-2">Tout ce dont vos animaux ont besoin, organise pour vous.</p>
        </div>
        @php
            $catImages = ['Toys' => 'category_toys.png', 'Food' => 'category_food.png', 'Beds' => 'category_beds.png', 'Grooming' => 'category_grooming.png'];
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $index => $category)
            <a href="{{ route('shop.index', ['category' => $category->id_categorie]) }}"
               class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-500 overflow-hidden hover:-translate-y-3 transform border border-gray-100 hover-shine reveal anim-delay-{{ $index + 1 }}">
                <div class="aspect-square bg-gradient-to-br from-[#f0f7f0] to-[#FDF8F0] flex items-center justify-center p-4 relative overflow-hidden">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->nom_categorie }}" class="w-full h-full object-cover rounded-xl group-hover:scale-110 transition-transform duration-700">
                    @elseif(isset($catImages[$category->nom_categorie]))
                        <img src="{{ asset('storage/assets/' . $catImages[$category->nom_categorie]) }}" alt="{{ $category->nom_categorie }}" class="w-full h-full object-cover rounded-xl group-hover:scale-110 transition-transform duration-700">
                    @else
                        <div class="w-20 h-20 bg-[#4A7C59]/10 rounded-2xl flex items-center justify-center"><span class="paw-icon text-[#4A7C59] text-4xl"></span></div>
                    @endif
                    <div class="absolute top-2 right-2 bg-[#4A7C59] text-white text-xs w-7 h-7 rounded-full font-bold flex items-center justify-center shadow-md">{{ $category->products_count }}</div>
                </div>
                <div class="p-4 text-center">
                    <h3 class="font-bold text-gray-800 text-lg mb-2 group-hover:text-[#4A7C59] transition-colors font-serif">{{ $category->nom_categorie }}</h3>
                    <span class="inline-flex items-center px-4 py-1.5 bg-[#4A7C59] text-white text-sm font-semibold rounded-full group-hover:bg-[#3d6648] transition-all duration-300 shadow-md group-hover:shadow-lg">
                        <i class="bi bi-arrow-right mr-1 group-hover:translate-x-1 transition-transform"></i> Voir la collection
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Meilleures Ventes -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <div class="flex items-center justify-center mb-3"><div class="h-px w-12 bg-[#d4b577]"></div><i class="bi bi-star-fill mx-3 text-[#d4b577]"></i><div class="h-px w-12 bg-[#d4b577]"></div></div>
            <h2 class="text-3xl md:text-4xl font-bold font-serif">Meilleures <span class="text-[#4A7C59]">Ventes</span></h2>
            <p class="text-gray-500 mt-2">Nos produits les plus populaires adore par les maitres</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $index => $product)
            <div class="reveal anim-delay-{{ ($index % 4) + 1 }}">@include('partials.product_card', ['product' => $product])</div>
            @endforeach
        </div>
        <div class="text-center mt-10 reveal">
            <a href="{{ route('shop.index') }}" class="inline-flex items-center px-8 py-3 border-2 border-[#4A7C59] text-[#4A7C59] rounded-full font-bold hover:bg-[#4A7C59] hover:text-white transition-all duration-300 group">
                Voir tous les produits <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</section>

<!-- Offre Speciale -->
<section class="py-0 relative overflow-hidden reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="relative bg-gradient-to-r from-[#4A7C59] via-[#3d6648] to-[#325239] rounded-3xl overflow-hidden shadow-2xl">
            <div class="absolute inset-0 opacity-5 paw-pattern"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 items-center">
                <div class="p-8 md:p-12 relative z-10">
                    <span class="inline-flex items-center gap-1.5 bg-yellow-400 text-yellow-900 px-4 py-1 rounded-full text-sm font-bold mb-4 shadow-md"><i class="bi bi-lightning-fill"></i> Offre Speciale</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-2 font-serif">30<span class="text-yellow-400">%</span> DE REMISE</h2>
                    <p class="text-green-100 text-lg mb-6">Sur tous les accessoires pour animaux - Offre limitee !</p>
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center px-8 py-3.5 bg-white text-[#4A7C59] rounded-full text-base font-bold hover:bg-yellow-400 hover:text-yellow-900 transition-all duration-300 shadow-lg hover:-translate-y-1 transform group">
                        EN PROFITER <i class="bi bi-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
                <div class="hidden md:block relative h-full"><img src="{{ asset('storage/assets/special_offer.png') }}" alt="Offre speciale animaux" class="w-full h-72 object-cover rounded-r-3xl"></div>
            </div>
        </div>
    </div>
</section>

<!-- Nouveautes -->
@if($latestProducts->count() > 0)
<section class="py-16 bg-[#FDF8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl md:text-4xl font-bold font-serif">Nos <span class="text-[#4A7C59]">Nouveautes</span></h2>
            <p class="text-gray-500 mt-2">Les dernieres nouveautes de notre boutique</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($latestProducts->take(4) as $index => $product)
            <div class="reveal anim-delay-{{ ($index % 4) + 1 }}">@include('partials.product_card', ['product' => $product])</div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Pourquoi Nous Choisir -->
<!-- <section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 reveal">
            <h2 class="text-3xl md:text-4xl font-bold font-serif">Pourquoi <span class="text-[#4A7C59]">Nous Choisir</span></h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @foreach([['bi-truck','Livraison Gratuite','Livraison offerte des 50 MAD d\'achat'],['bi-shield-check','Qualite Garantie','Produits 100% premium pour animaux'],['bi-arrow-repeat','Retours Faciles','Garantie satisfait ou rembourse 30 jours'],['bi-headset','Support 24/7','Nous sommes la pour vous et vos animaux']] as $index => $f)
            <div class="text-center p-8 rounded-2xl bg-gradient-to-b from-[#f0f7f0] to-[#FDF8F0] hover:from-[#4A7C59]/10 hover:to-[#4A7C59]/5 transition-all duration-500 group reveal anim-delay-{{ $index + 1 }} hover-shine hover:-translate-y-2 transform">
                <div class="w-16 h-16 bg-[#4A7C59]/10 text-[#4A7C59] rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:bg-[#4A7C59] group-hover:text-white transition-all duration-500 group-hover:scale-110 group-hover:rotate-3 group-hover:shadow-lg">
                    <i class="bi {{ $f[0] }} text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2 font-serif">{{ $f[1] }}</h3>
                <p class="text-gray-500 text-sm">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section> -->
@endsection


