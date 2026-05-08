@extends('layouts.admin')
@section('page-title', 'Clients')
@section('content')
<h1 class="text-2xl font-extrabold font-serif mb-6">Gestion des <span class="text-[#4A7C59]">Clients</span></h1>
<div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-[#f0f7f0]"><tr>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Client</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Email</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Telephone</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Inscrit le</th>
                <th class="text-left px-5 py-3 text-gray-600 font-semibold">Commandes</th>
                <th class="text-right px-5 py-3 text-gray-600 font-semibold">Actions</th>
            </tr></thead>
            <tbody>
            @forelse($clients as $client)
            <tr class="border-b border-gray-50 hover:bg-[#FDF8F0] transition-colors">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-full bg-[#4A7C59] text-white flex items-center justify-center font-bold text-xs">{{ strtoupper(substr($client->name, 0, 1)) }}</div>
                        <span class="font-semibold">{{ $client->name }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $client->email }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $client->telephone ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $client->created_at->format('d/m/Y') }}</td>
                <td class="px-5 py-3"><span class="bg-[#4A7C59]/10 text-[#4A7C59] px-2.5 py-0.5 rounded-full text-xs font-bold">{{ $client->orders_count ?? $client->orders()->count() }}</span></td>
                <td class="px-5 py-3 text-right">
                    <div class="flex justify-end gap-1">
                        <a href="{{ route('admin.clients.show', $client->id) }}" class="inline-flex items-center px-3 py-1.5 bg-[#4A7C59]/10 text-[#4A7C59] rounded-lg text-xs font-semibold hover:bg-[#4A7C59] hover:text-white transition-all"><i class="bi bi-eye mr-1"></i> Voir</a>
                        <form action="{{ route('admin.clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Supprimer ce client ?')">@csrf @method('DELETE')
                            <button class="w-8 h-8 bg-red-50 text-red-600 rounded-lg flex items-center justify-center hover:bg-red-100 transition-colors" title="Supprimer"><i class="bi bi-trash3 text-xs"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Aucun client enregistre.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
