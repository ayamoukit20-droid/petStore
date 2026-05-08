<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="PetStore - Votre boutique en ligne pour tous les produits pour animaux">
    <title>PetStore - @yield('title', 'Accueil')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        :root {
            --green: #4A7C59; --green-dark: #3d6648; --green-light: #e8f5e9;
            --cream: #FDF8F0; --cream-dark: #F5EDDF; --brown: #8B6914;
            --brown-light: #d4b577;
        }
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .paw-pattern { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 24 24' fill='%234A7C59' opacity='0.04'%3E%3Cpath d='M12 21c-1.5 0-3.5-2-3.5-4.5S9 12 12 12s3.5 2.5 3.5 4.5S13.5 21 12 21zM7.5 11C6.12 11 5 9.88 5 8.5S6.12 6 7.5 6 10 7.12 10 8.5 8.88 11 7.5 11zm9 0C15.12 11 14 9.88 14 8.5S15.12 6 16.5 6 19 7.12 19 8.5 17.88 11 16.5 11zM5.5 15C4.12 15 3 13.88 3 12.5S4.12 10 5.5 10 8 11.12 8 12.5 6.88 15 5.5 15zm13 0C17.12 15 16 13.88 16 12.5S17.12 10 18.5 10 21 11.12 21 12.5 19.88 15 18.5 15z'/%3E%3C/svg%3E"); }
        @keyframes fadeInUp { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeInLeft { from { opacity:0; transform:translateX(-30px); } to { opacity:1; transform:translateX(0); } }
        @keyframes fadeInRight { from { opacity:0; transform:translateX(30px); } to { opacity:1; transform:translateX(0); } }
        @keyframes float { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-12px); } }
        @keyframes scaleIn { from { opacity:0; transform:scale(0.9); } to { opacity:1; transform:scale(1); } }
        .anim-fade-up { animation: fadeInUp 0.7s ease-out both; }
        .anim-fade-left { animation: fadeInLeft 0.7s ease-out both; }
        .anim-fade-right { animation: fadeInRight 0.7s ease-out both; }
        .anim-scale { animation: scaleIn 0.6s ease-out both; }
        .anim-float { animation: float 3s ease-in-out infinite; }
        .anim-delay-1 { animation-delay: 0.1s; }
        .anim-delay-2 { animation-delay: 0.2s; }
        .anim-delay-3 { animation-delay: 0.3s; }
        .anim-delay-4 { animation-delay: 0.4s; }
        .reveal { opacity:0; transform:translateY(30px); transition:all 0.8s cubic-bezier(0.16,1,0.3,1); }
        .reveal.active { opacity:1; transform:translateY(0); }
        .hover-shine:hover { box-shadow: 0 0 30px rgba(74,124,89,0.15); }
        .text-gradient { background: linear-gradient(135deg, var(--green) 0%, var(--brown) 100%); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
        .paw-icon { display:inline-block; width:1em; height:1em; background:currentColor; -webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath d='M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7.9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z'/%3E%3C/svg%3E") no-repeat center; mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath d='M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7.9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z'/%3E%3C/svg%3E") no-repeat center; }
    </style>
</head>
<body class="bg-[#FDF8F0] text-gray-800 min-h-screen flex flex-col">

    <!-- Bandeau supérieur -->
    <div class="bg-[#4A7C59] text-white text-center py-2.5 text-sm font-medium tracking-wide">
        <div class="flex items-center justify-center gap-2">
            <i class="bi bi-truck text-white/80"></i>
            <span>LIVRAISON GRATUITE pour toute commande de plus de 50 MAD</span>
            <span class="paw-icon text-white/60 text-xs"></span>
        </div>
    </div>

    <!-- Barre de navigation -->
    <nav class="bg-white/95 backdrop-blur-md sticky top-0 z-50 shadow-sm border-b border-gray-100" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center space-x-1.5 group">
                    <span class="paw-icon text-[#4A7C59] text-2xl group-hover:scale-110 transition-transform duration-300"></span>
                    <span class="text-2xl font-bold font-serif"><span class="text-[#4A7C59]">Pet</span><span class="text-[#8B6914]">Store</span></span>
                </a>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="font-medium transition-colors relative {{ request()->routeIs('home') ? 'text-[#4A7C59] font-semibold' : 'text-gray-600 hover:text-[#4A7C59]' }}">
                        Accueil
                        @if(request()->routeIs('home'))<span class="absolute -bottom-1 left-0 right-0 h-0.5 bg-[#4A7C59] rounded-full"></span>@endif
                    </a>
                    <a href="{{ route('shop.index') }}" class="font-medium transition-colors relative {{ request()->routeIs('shop.*') ? 'text-[#4A7C59] font-semibold' : 'text-gray-600 hover:text-[#4A7C59]' }}">Boutique</a>
                    <a href="{{ route('about') }}" class="font-medium transition-colors {{ request()->routeIs('about') ? 'text-[#4A7C59]' : 'text-gray-600 hover:text-[#4A7C59]' }}">A propos</a>
                    <a href="{{ route('contact') }}" class="font-medium transition-colors {{ request()->routeIs('contact') ? 'text-[#4A7C59]' : 'text-gray-600 hover:text-[#4A7C59]' }}">Contact</a>
                </div>

                <div class="hidden lg:flex items-center relative w-72">
                    <form action="{{ route('shop.index') }}" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="search" placeholder="Rechercher un produit..." class="w-full pl-10 pr-4 py-2.5 rounded-full border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59] text-sm transition-all" value="{{ request('search') }}">
                            <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </form>
                </div>

                <div class="flex items-center space-x-3">
                    @auth
                    <a href="{{ route('wishlist.index') }}" class="relative text-gray-500 hover:text-[#4A7C59] transition-colors p-2 hover:bg-[#4A7C59]/5 rounded-full" title="Favoris">
                        <i class="bi bi-heart text-xl"></i>
                    </a>
                    @endauth
                    <a href="{{ route('cart.index') }}" class="relative text-gray-500 hover:text-[#4A7C59] transition-colors p-2 hover:bg-[#4A7C59]/5 rounded-full" title="Panier">
                        <i class="bi bi-bag text-xl"></i>
                        <span id="cart-count" class="absolute -top-0.5 -right-0.5 bg-[#4A7C59] text-white text-[10px] rounded-full w-5 h-5 flex items-center justify-center font-bold">{{ count(session('cart', [])) }}</span>
                    </a>

                    @guest
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-5 py-2 border-2 border-[#4A7C59] text-[#4A7C59] rounded-full text-sm font-semibold hover:bg-[#4A7C59] hover:text-white transition-all duration-300">Connexion</a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-5 py-2 bg-[#4A7C59] text-white rounded-full text-sm font-semibold hover:bg-[#3d6648] transition-all duration-300 shadow-md hover:shadow-lg">S'inscrire</a>
                    @else
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-2 text-gray-600 hover:text-[#4A7C59] transition-colors">
                            <div class="w-9 h-9 rounded-full bg-[#4A7C59] text-white flex items-center justify-center font-bold text-sm shadow">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                            <span class="hidden lg:block text-sm font-medium">{{ Auth::user()->name }}</span>
                            <i class="bi bi-chevron-down text-xs hidden lg:block transition-transform" :class="open ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 -translate-y-1" x-transition:enter-end="opacity-100 scale-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                            @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm text-amber-700 hover:bg-amber-50 font-medium"><i class="bi bi-shield-lock me-2"></i> Administration</a>
                            <hr class="my-1 border-gray-100">
                            @endif
                            <a href="{{ route('client.dashboard') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-[#4A7C59]/5"><i class="bi bi-speedometer2 me-2 text-[#4A7C59]"></i> Tableau de bord</a>
                            <a href="{{ route('client.orders') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-[#4A7C59]/5"><i class="bi bi-bag-check me-2 text-[#4A7C59]"></i> Mes commandes</a>
                            <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-[#4A7C59]/5"><i class="bi bi-heart me-2 text-[#4A7C59]"></i> Favoris</a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-[#4A7C59]/5"><i class="bi bi-person-gear me-2 text-[#4A7C59]"></i> Mon profil</a>
                            <hr class="my-1 border-gray-100">
                            <form method="POST" action="{{ route('logout') }}">@csrf
                                <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 font-medium"><i class="bi bi-box-arrow-right me-2"></i> Deconnexion</button>
                            </form>
                        </div>
                    </div>
                    @endguest

                    <button @click="mobileOpen = !mobileOpen" class="md:hidden text-gray-600 hover:text-[#4A7C59] p-2"><i class="bi bi-list text-2xl"></i></button>
                </div>
            </div>

            <div x-show="mobileOpen" x-transition class="md:hidden pb-4 border-t border-gray-100 pt-3">
                <form action="{{ route('shop.index') }}" method="GET" class="mb-3"><input type="text" name="search" placeholder="Rechercher..." class="w-full px-4 py-2 rounded-full border border-gray-200 bg-gray-50 text-sm" value="{{ request('search') }}"></form>
                <a href="{{ route('home') }}" class="block py-2 px-3 rounded-lg text-gray-700 hover:bg-[#4A7C59]/5 font-medium">Accueil</a>
                <a href="{{ route('shop.index') }}" class="block py-2 px-3 rounded-lg text-gray-700 hover:bg-[#4A7C59]/5 font-medium">Boutique</a>
                <a href="{{ route('about') }}" class="block py-2 px-3 rounded-lg text-gray-700 hover:bg-[#4A7C59]/5 font-medium">A propos</a>
                <a href="{{ route('contact') }}" class="block py-2 px-3 rounded-lg text-gray-700 hover:bg-[#4A7C59]/5 font-medium">Contact</a>
                @guest
                <div class="flex space-x-2 mt-3">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 border-2 border-[#4A7C59] text-[#4A7C59] rounded-full text-sm font-semibold">Connexion</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 bg-[#4A7C59] text-white rounded-full text-sm font-semibold">S'inscrire</a>
                </div>
                @endguest
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 mt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center"><i class="bi bi-check-circle-fill text-green-500 mr-2"></i><span class="font-medium">{{ session('success') }}</span></div>
            <button @click="show = false" class="text-green-400 hover:text-green-600"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 mt-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center justify-between shadow-sm">
            <div class="flex items-center"><i class="bi bi-exclamation-triangle-fill text-red-500 mr-2"></i><span class="font-medium">{{ session('error') }}</span></div>
            <button @click="show = false" class="text-red-400 hover:text-red-600"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
    @endif

    <main class="flex-grow">@yield('content')</main>

    <!-- Pied de page -->
    <footer class="bg-gradient-to-b from-[#2a422f] to-[#1a2e1f] text-white mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center space-x-1.5 mb-4">
                        <span class="paw-icon text-[#86c986] text-2xl"></span>
                        <span class="text-2xl font-bold font-serif"><span class="text-[#86c986]">Pet</span><span class="text-[#d4b577]">Store</span></span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">Votre boutique en ligne pour des produits de qualite pour vos animaux. Nourriture, jouets, couchages et soins pour vos compagnons.</p>
                    <div class="flex space-x-3">
                        @foreach(['facebook','instagram','twitter-x'] as $s)
                        <a href="#" class="w-9 h-9 bg-white/10 hover:bg-[#4A7C59] rounded-full flex items-center justify-center transition-all duration-300 hover:scale-110"><i class="bi bi-{{ $s }} text-sm"></i></a>
                        @endforeach
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-base mb-4 text-[#d4b577]">Liens Rapides</h4>
                    <ul class="space-y-2.5">
                        @foreach([['home','Accueil'],['shop.index','Boutique'],['about','A propos'],['contact','Contact']] as $l)
                        <li><a href="{{ route($l[0]) }}" class="text-gray-400 hover:text-white transition-colors text-sm flex items-center gap-1.5"><i class="bi bi-chevron-right text-xs text-[#4A7C59]"></i>{{ $l[1] }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-base mb-4 text-[#d4b577]">Categories</h4>
                    <ul class="space-y-2.5">
                        @foreach(['Tous les produits','Nourriture','Jouets','Couchages','Toilettage'] as $c)
                        <li><a href="{{ route('shop.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm flex items-center gap-1.5"><i class="bi bi-chevron-right text-xs text-[#4A7C59]"></i>{{ $c }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-base mb-4 text-[#d4b577]">Contactez-nous</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start text-sm text-gray-400"><i class="bi bi-geo-alt-fill mr-2.5 mt-0.5 text-[#4A7C59]"></i>123 Avenue AlKhayri, Sale</li>
                        <li class="flex items-center text-sm text-gray-400"><i class="bi bi-telephone-fill mr-2.5 text-[#4A7C59]"></i>+212 5 22 123 456</li>
                        <li class="flex items-center text-sm text-gray-400"><i class="bi bi-envelope-fill mr-2.5 text-[#4A7C59]"></i>petStore@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 mt-10 pt-8 text-center">
                <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} PetStore. Tous droits reserves.</p>
            </div>
        </div>
    </footer>

    <div id="toast-container" class="fixed bottom-4 right-4 z-50 space-y-2"></div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reveals = document.querySelectorAll('.reveal');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(e => { if(e.isIntersecting) { e.target.classList.add('active'); observer.unobserve(e.target); } });
            }, { threshold: 0.15 });
            reveals.forEach(el => observer.observe(el));

            // Wishlist Toggle Logic
            document.querySelectorAll('.btn-wishlist-card').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const id = this.dataset.id, el = this, orig = el.innerHTML;
                    el.innerHTML = '<i class="bi bi-arrow-repeat animate-spin text-sm"></i>'; el.disabled = true;
                    fetch('{{ route("wishlist.toggle") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ product_id: id })
                    })
                    .then(r => r.json())
                    .then(d => {
                        el.innerHTML = orig; el.disabled = false;
                        if(d.success) {
                            showToast(d.message, 'success');
                            if(d.added) { el.classList.add('text-red-500'); }
                            else { el.classList.remove('text-red-500'); }
                        } else { showToast(d.message || 'Erreur', 'error'); }
                    })
                    .catch(() => { el.innerHTML = orig; el.disabled = false; showToast('Erreur de connexion', 'error'); });
                });
            });

            // Add to Cart Logic
            document.querySelectorAll('.btn-add-cart').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const id = this.dataset.id, el = this, orig = el.innerHTML;
                    el.innerHTML = '<i class="bi bi-arrow-repeat animate-spin text-sm"></i>'; el.disabled = true;
                    fetch('{{ route("cart.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ product_id: id, quantity: 1 })
                    })
                    .then(r => r.json())
                    .then(d => {
                        el.innerHTML = orig; el.disabled = false;
                        if(d.success) {
                            showToast(d.message, 'success');
                            const counter = document.getElementById('cart-count');
                            if(counter) counter.innerText = Object.keys(d.cart).length;
                        } else { showToast(d.message || 'Erreur', 'error'); }
                    })
                    .catch(() => { el.innerHTML = orig; el.disabled = false; showToast('Erreur de connexion', 'error'); });
                });
            });
        });

        function showToast(message, type) {
            const c = document.getElementById('toast-container');
            const bg = type === 'success' ? 'bg-[#4A7C59]' : 'bg-red-500';
            const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-octagon';
            const t = document.createElement('div');
            t.className = `${bg} text-white px-5 py-3 rounded-xl shadow-2xl flex items-center space-x-2.5 transform transition-all duration-300 translate-x-full opacity-0`;
            t.innerHTML = `<i class="bi ${icon}"></i><span class="font-medium text-sm">${message}</span>`;
            c.appendChild(t);
            requestAnimationFrame(() => { t.classList.remove('translate-x-full', 'opacity-0'); });
            setTimeout(() => { t.classList.add('translate-x-full', 'opacity-0'); setTimeout(() => t.remove(), 300); }, 3000);
        }
    </script>
    @stack('scripts')
</body>
</html>
