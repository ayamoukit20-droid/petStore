<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administration - PetStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .paw-icon { display:inline-block; width:1em; height:1em; background:currentColor; -webkit-mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath d='M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7.9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z'/%3E%3C/svg%3E") no-repeat center; mask:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath d='M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7.9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z'/%3E%3C/svg%3E") no-repeat center; }
    </style>
    @stack('styles')
</head>
<body class="bg-[#F5F0E8] text-gray-800 min-h-screen" x-data="{ sidebarOpen: true }">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-[#2a422f] to-[#1a2e1f] text-white flex-shrink-0 fixed h-full z-40 transition-transform duration-300 shadow-2xl"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" >
            <div class="p-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
                    <span class="paw-icon text-[#86c986] text-2xl"></span>
                    <span class="text-xl font-bold font-serif"><span class="text-[#86c986]">Pet</span><span class="text-[#d4b577]">Store</span></span>
                </a>
                <p class="text-xs text-gray-400 mt-1 ml-8">Administration</p>
            </div>
            <nav class="p-4 space-y-1">
                @php
                $links = [
                    ['admin.dashboard', 'bi-speedometer2', 'Tableau de bord'],
                    ['admin.products.index', 'bi-box-seam', 'Produits'],
                    ['admin.categories.index', 'bi-tags', 'Categories'],
                    ['admin.orders.index', 'bi-receipt', 'Commandes'],
                    ['admin.clients.index', 'bi-people', 'Clients'],
                ];
                @endphp
                @foreach($links as $link)
                <a href="{{ route($link[0]) }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-medium transition-all duration-200 group {{ request()->routeIs($link[0].'*') ? 'bg-[#4A7C59] text-white shadow-lg' : 'text-gray-300 hover:bg-white/10 hover:text-white' }}">
                    <i class="bi {{ $link[1] }} mr-3 text-lg {{ request()->routeIs($link[0].'*') ? 'text-white' : 'text-[#86c986] group-hover:text-white' }}"></i>
                    {{ $link[2] }}
                </a>
                @endforeach
            </nav>
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-white/10">
                <a href="{{ route('home') }}" class="flex items-center px-4 py-2.5 rounded-xl text-sm text-gray-400 hover:bg-white/10 hover:text-white transition-all">
                    <i class="bi bi-shop mr-3 text-[#86c986]"></i> Voir la boutique
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-1">@csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2.5 rounded-xl text-sm text-gray-400 hover:bg-red-500/20 hover:text-red-300 transition-all">
                        <i class="bi bi-box-arrow-right mr-3"></i> Deconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- Contenu principal -->
        <div class="flex-1 transition-all duration-300" :class="sidebarOpen ? 'ml-64' : 'ml-0'">
            <!-- Barre superieure -->
            <header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 border-b border-gray-200/50 px-6 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-[#4A7C59] transition-colors p-2 rounded-lg hover:bg-[#4A7C59]/5">
                            <i class="bi bi-list text-xl"></i>
                        </button>
                        <h2 class="text-lg font-bold text-gray-800 font-serif">@yield('page-title', 'Administration')</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-400">Administrateur</p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#4A7C59] text-white flex items-center justify-center font-bold shadow">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Messages flash -->
            <div class="px-6 pt-4">
                @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center justify-between mb-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
                    <div class="flex items-center"><i class="bi bi-check-circle-fill mr-2"></i><span class="font-medium">{{ session('success') }}</span></div>
                    <button @click="show = false"><i class="bi bi-x-lg text-green-400"></i></button>
                </div>
                @endif
                @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center justify-between mb-4" x-data="{ show: true }" x-show="show" x-transition>
                    <div class="flex items-center"><i class="bi bi-exclamation-triangle-fill mr-2"></i><span class="font-medium">{{ session('error') }}</span></div>
                    <button @click="show = false"><i class="bi bi-x-lg text-red-400"></i></button>
                </div>
                @endif
            </div>

            <!-- Contenu de la page -->
            <main class="p-6">@yield('content')</main>

            <footer class="px-6 py-4 text-center text-xs text-gray-400 border-t border-gray-200/50">
                &copy; {{ date('Y') }} PetStore Administration. Tous droits reserves.
            </footer>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
