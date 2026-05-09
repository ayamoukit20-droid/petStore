@extends('layouts.admin')
@section('page-title', 'Tableau de bord')
@section('content')
<!-- Cartes de statistiques -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    @foreach([
        ['bi-box-seam', 'Produits en stock', $produitsEnStock, '#4A7C59', '#e8f5e9'],
        ['bi-receipt', 'Commandes', $totalCommandes, '#2563eb', '#dbeafe'],
        ['bi-people', 'Clients', $nombreClients, '#7c3aed', '#ede9fe'],
        ['bi-wallet2', 'Chiffre d\'affaires', number_format($totalVentes, 2).' MAD', '#d97706', '#fef3c7'],
    ] as $s)
    <div class="bg-white rounded-2xl shadow-md p-5 border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
        <div class="flex items-center justify-between">
            <div><p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">{{ $s[1] }}</p><p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $s[2] }}</p></div>
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background:{{ $s[4] }};color:{{ $s[3] }}"><i class="bi {{ $s[0] }} text-xl"></i></div>
        </div>
    </div>
    @endforeach
</div>

<!-- Alertes stock -->
@if($stockFaible > 0 || $rupture > 0)
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
    @if($commandesEnAttente > 0)
    <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center"><i class="bi bi-clock text-yellow-600 text-lg"></i></div>
        <div><p class="font-bold text-yellow-800">{{ $commandesEnAttente }} commande(s) en attente</p><p class="text-xs text-yellow-600">Necessitent votre attention</p></div>
    </div>
    @endif
    @if($rupture > 0)
    <div class="bg-red-50 border border-red-200 rounded-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center"><i class="bi bi-exclamation-triangle text-red-600 text-lg"></i></div>
        <div><p class="font-bold text-red-800">{{ $rupture }} produit(s) en rupture de stock</p><p class="text-xs text-red-600">{{ $stockFaible }} produit(s) avec stock faible</p></div>
    </div>
    @endif
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Graphique des ventes -->
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-graph-up text-[#4A7C59]"></i> Ventes mensuelles</h3>
        <canvas id="salesChart" height="220"></canvas>
    </div>
    <!-- Statuts des commandes -->
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-pie-chart text-[#4A7C59]"></i> Repartition des commandes</h3>
        <canvas id="statusChart" height="220"></canvas>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Commandes recentes -->
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-lg font-serif">Commandes recentes</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-[#4A7C59] text-sm font-semibold hover:underline">Voir tout <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-100"><th class="text-left py-2 text-gray-500 font-semibold">ID</th><th class="text-left py-2 text-gray-500 font-semibold">Client</th><th class="text-left py-2 text-gray-500 font-semibold">Total</th><th class="text-left py-2 text-gray-500 font-semibold">Statut</th></tr></thead>
                <tbody>
                @forelse($commandesReccentes as $order)
                <tr class="border-b border-gray-50 hover:bg-[#FDF8F0] transition-colors">
                    <td class="py-2.5 font-bold">#{{ $order->id_commande }}</td>
                    <td class="py-2.5">{{ $order->client->name ?? 'N/A' }}</td>
                    <td class="py-2.5 font-semibold text-[#4A7C59]">{{ number_format($order->total, 2) }} MAD</td>
                    <td class="py-2.5">
                        @if($order->statut == 'en attente')<span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">En attente</span>
                        @elseif($order->statut == 'confirmée')<span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full text-xs font-semibold">Confirmée</span>
                        @elseif($order->statut == 'expédiée')<span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-semibold">Expédiée</span>
                        @elseif($order->statut == 'livrée')<span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">Livrée</span>
                        @elseif($order->statut == 'annulée')<span class="bg-red-100 text-red-700 px-2 py-0.5 rounded-full text-xs font-semibold">Annulée</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="py-6 text-center text-gray-400">Aucune commande recente.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <!-- Produits les plus vendus -->
    <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
        <h3 class="font-bold text-lg mb-4 font-serif">Produits les plus vendus</h3>
        @forelse($topProduits as $item)
        <div class="flex items-center gap-3 py-2.5 border-b border-gray-50 last:border-0">
            <div class="w-10 h-10 rounded-lg bg-[#f0f7f0] flex items-center justify-center flex-shrink-0 overflow-hidden">
                @if($item->product && $item->product->image)<img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover" alt="">
                @else<span class="paw-icon text-[#4A7C59]/30 text-lg"></span>@endif
            </div>
            <div class="flex-1 min-w-0"><p class="font-semibold text-sm truncate">{{ $item->product->nom_produit ?? 'Produit supprime' }}</p><p class="text-xs text-gray-400">{{ $item->total_vendu }} vendus</p></div>
            <span class="text-sm font-bold text-[#4A7C59]">{{ number_format($item->total_ca, 2) }} MAD</span>
        </div>
        @empty
        <p class="text-gray-400 text-center py-6">Aucune vente enregistree.</p>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const moisNoms = ['Jan','Fev','Mar','Avr','Mai','Jun','Jul','Aout','Sep','Oct','Nov','Dec'];
    @php
        $labels = $ventesParMois->map(fn($v) => ['Jan','Fev','Mar','Avr','Mai','Jun','Jul','Aout','Sep','Oct','Nov','Dec'][$v->mois - 1] . ' ' . $v->annee)->values();
        $data = $ventesParMois->pluck('total_ventes')->values();
            $statusArr = [
                $commandesParStatut['en attente'] ?? 0,
                $commandesParStatut['confirmée'] ?? 0,
                $commandesParStatut['expédiée'] ?? 0,
                $commandesParStatut['livrée'] ?? 0,
                $commandesParStatut['annulée'] ?? 0,
            ];
    @endphp

    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Ventes (MAD)',
                data: {!! json_encode($data) !!},
                borderColor: '#4A7C59', backgroundColor: 'rgba(74,124,89,0.1)',
                fill: true, tension: 0.4, borderWidth: 3, pointBackgroundColor: '#4A7C59', pointRadius: 5
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f0f0f0' } }, x: { grid: { display: false } } } }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'Confirmée', 'Expédiée', 'Livrée', 'Annulée'],
            datasets: [{ data: {!! json_encode($statusArr) !!}, backgroundColor: ['#f59e0b','#a855f7','#3b82f6','#22c55e','#ef4444'], borderWidth: 0, hoverOffset: 8 }]
        },
        options: { responsive: true, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true, pointStyle: 'circle' } } } }
    });
});
</script>
@endpush
