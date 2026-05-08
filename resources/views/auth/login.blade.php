@extends('layouts.store')
@section('title', 'Connexion')
@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 anim-scale">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-[#4A7C59]/10 rounded-full flex items-center justify-center mx-auto mb-4"><span class="paw-icon text-[#4A7C59] text-3xl"></span></div>
            <h1 class="text-2xl font-extrabold font-serif"><span class="text-[#4A7C59]">Bon retour</span> !</h1>
            <p class="text-gray-500 text-sm mt-1">Connectez-vous a votre compte PetStore</p>
        </div>
        <x-auth-session-status class="mb-4" :status="session('status')" />
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4"><label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59] transition-all" placeholder="votre@email.com"><x-input-error :messages="$errors->get('email')" class="mt-1" /></div>
            <div class="mb-4"><label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label><input id="password" type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59] transition-all" placeholder="********"><x-input-error :messages="$errors->get('password')" class="mt-1" /></div>
            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center"><input type="checkbox" name="remember" class="rounded text-[#4A7C59] focus:ring-[#4A7C59]/40 mr-2"><span class="text-sm text-gray-600">Se souvenir de moi</span></label>
                @if(Route::has('password.request'))<a href="{{ route('password.request') }}" class="text-sm text-[#4A7C59] hover:underline">Mot de passe oublie ?</a>@endif
            </div>
            <button type="submit" class="w-full py-3 bg-[#4A7C59] text-white rounded-full font-bold text-lg hover:bg-[#3d6648] transition-all shadow-lg hover:shadow-xl"><i class="bi bi-box-arrow-in-right mr-2"></i> Se connecter</button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-6">Pas encore de compte ? <a href="{{ route('register') }}" class="text-[#4A7C59] font-semibold hover:underline">S'inscrire</a></p>
    </div>
</div>
@endsection
