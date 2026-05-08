@extends('layouts.store')
@section('title', 'Inscription')
@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 anim-scale">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-[#4A7C59]/10 rounded-full flex items-center justify-center mx-auto mb-4"><span class="paw-icon text-[#4A7C59] text-3xl"></span></div>
            <h1 class="text-2xl font-extrabold font-serif">Creer un <span class="text-[#4A7C59]">Compte</span></h1>
            <p class="text-gray-500 text-sm mt-1">Rejoignez la famille PetStore !</p>
        </div>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div><label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom *</label><input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="Nom complet"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
                <div><label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="votre@email.com"><x-input-error :messages="$errors->get('email')" class="mt-1" /></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div><label for="telephone" class="block text-sm font-medium text-gray-700 mb-1">Telephone</label><input id="telephone" type="text" name="telephone" value="{{ old('telephone') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="+212 6 12 34 56 78"></div>
                <div><label for="adresse" class="block text-sm font-medium text-gray-700 mb-1">Adresse</label><input id="adresse" type="text" name="adresse" value="{{ old('adresse') }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="Votre adresse"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div><label for="password" class="block text-sm font-medium text-gray-700 mb-1">Mot de passe *</label><input id="password" type="password" name="password" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="********"><x-input-error :messages="$errors->get('password')" class="mt-1" /></div>
                <div><label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirmer *</label><input id="password_confirmation" type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="********"></div>
            </div>
            <button type="submit" class="w-full py-3 bg-[#4A7C59] text-white rounded-full font-bold text-lg hover:bg-[#3d6648] transition-all shadow-lg hover:shadow-xl"><i class="bi bi-person-plus mr-2"></i> Creer mon compte</button>
        </form>
        <p class="text-center text-sm text-gray-500 mt-6">Deja un compte ? <a href="{{ route('login') }}" class="text-[#4A7C59] font-semibold hover:underline">Se connecter</a></p>
    </div>
</div>
@endsection
