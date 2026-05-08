@extends('layouts.store')
@section('title', 'Mon Profil')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm mb-6"><a href="{{ route('client.dashboard') }}" class="text-[#4A7C59] hover:underline">Tableau de bord</a> <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i> <span class="text-gray-600 font-medium">Profil</span></nav>
    <h1 class="text-3xl font-extrabold mb-8 font-serif"><i class="bi bi-person-gear text-[#4A7C59] mr-2"></i>Mon <span class="text-[#4A7C59]">Profil</span></h1>
    @if(session('status') === 'profile-updated')
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition>
        <i class="bi bi-check-circle-fill"></i> <span class="font-medium">Profil mis a jour avec succes !</span>
        <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600"><i class="bi bi-x-lg"></i></button>
    </div>
    @endif
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 mb-6">
        <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-person-fill text-[#4A7C59]"></i> Informations personnelles</h3>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf @method('PATCH')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Nom</label><input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]"><x-input-error :messages="$errors->get('name')" class="mt-1" /></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]"><x-input-error :messages="$errors->get('email')" class="mt-1" /></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Telephone</label><input type="text" name="telephone" value="{{ old('telephone', $user->telephone) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]" placeholder="+212 6 12 34 56 78"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label><input type="text" name="adresse" value="{{ old('adresse', $user->adresse) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]" placeholder="Votre adresse"></div>
            </div>
            <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-check-lg mr-1"></i> Enregistrer</button></div>
        </form>
    </div>
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 mb-6">
        <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-lock-fill text-[#4A7C59]"></i> Changer le mot de passe</h3>
        <form method="POST" action="{{ route('password.update') }}">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe actuel</label><input type="password" name="current_password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]"><x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" /></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Nouveau mot de passe</label><input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]"><x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" /></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Confirmer</label><input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]"></div>
            </div>
            <div class="flex justify-end"><button type="submit" class="px-6 py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-shield-lock mr-1"></i> Mettre a jour</button></div>
        </form>
    </div>
    <div class="bg-white rounded-2xl shadow-md p-6 border border-red-100" x-data="{ confirmDelete: false }">
        <h3 class="font-bold text-lg mb-2 font-serif flex items-center gap-2 text-red-600"><i class="bi bi-exclamation-triangle-fill"></i> Zone dangereuse</h3>
        <p class="text-gray-500 text-sm mb-4">Une fois votre compte supprime, toutes les donnees seront definitivement perdues.</p>
        <button @click="confirmDelete = true" class="px-6 py-2.5 bg-red-500 text-white rounded-full font-bold hover:bg-red-600 transition-all shadow-md"><i class="bi bi-trash3 mr-1"></i> Supprimer le compte</button>
        <div x-show="confirmDelete" x-transition class="mt-4 bg-red-50 border border-red-200 rounded-xl p-4">
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf @method('DELETE')
                <p class="text-sm text-red-700 mb-3 font-medium">Entrez votre mot de passe pour confirmer la suppression :</p>
                <input type="password" name="password" class="w-full px-4 py-2.5 rounded-xl border border-red-300 focus:ring-2 focus:ring-red-300 mb-3" placeholder="Votre mot de passe" required>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mb-2" />
                <div class="flex gap-3">
                    <button type="button" @click="confirmDelete = false" class="px-4 py-2 border border-gray-300 rounded-full text-sm font-medium hover:bg-gray-100 transition-all">Annuler</button>
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-full text-sm font-bold hover:bg-red-700 transition-all">Confirmer la suppression</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
