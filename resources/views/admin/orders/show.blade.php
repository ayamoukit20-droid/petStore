@extends('layouts.admin')
@section('page-title', 'Commande #'.$order->id_commande)
@section('content')
<div class="flex items-center mb-6"><a href="{{ route('admin.orders.index') }}" class="text-[#4A7C59] hover:underline mr-2"><i class="bi bi-arrow-left"></i></a><h1 class="text-2xl font-extrabold font-serif">Commande <span class="text-[#4A7C59]">#{{ $order->id_commande }}</span></h1></div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <!-- Articles -->
        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 mb-6">
            <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-bag text-[#4A7C59]"></i> Articles commandes</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b border-gray-100"><th class="text-left py-2 text-gray-500 font-semibold">Produit</th><th class="text-left py-2 text-gray-500 font-semibold">Prix unitaire</th><th class="text-left py-2 text-gray-500 font-semibold">Qte</th><th class="text-right py-2 text-gray-500 font-semibold">Sous-total</th></tr></thead>
                    <tbody>
                    @foreach($order->items as $item)
                    <tr class="border-b border-gray-50">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-[#f0f7f0] flex items-center justify-center overflow-hidden flex-shrink-0">
                                    @if($item->product && $item->product->image)<img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover" alt="">
                                    @else<span class="paw-icon text-[#4A7C59]/20"></span>@endif
                                </div>
                                <span class="font-medium">{{ $item->product->nom_produit ?? 'Produit supprime' }}</span>
                            </div>
                        </td>
                        <td class="py-3">{{ number_format($item->prix_unitaire, 2) }} MAD</td>
                        <td class="py-3">{{ $item->quantite }}</td>
                        <td class="py-3 text-right font-semibold">{{ number_format($item->prix_unitaire * $item->quantite, 2) }} MAD</td>
                    </tr>
                    @endforeach
                    </tbody>
                    <tfoot><tr class="border-t-2 border-[#4A7C59]/20"><td colspan="3" class="py-3 text-right font-bold text-lg">Total</td><td class="py-3 text-right font-extrabold text-lg text-[#4A7C59]">{{ number_format($order->total, 2) }} MAD</td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
    <div>
        <!-- Infos client -->
        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100 mb-6">
            <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-person text-[#4A7C59]"></i> Client</h3>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#4A7C59] text-white flex items-center justify-center font-bold">{{ strtoupper(substr($order->client->name ?? 'N', 0, 1)) }}</div>
                    <div><p class="font-semibold">{{ $order->client->name ?? 'N/A' }}</p><p class="text-xs text-gray-400">{{ $order->client->email ?? '' }}</p></div>
                </div>
                @if($order->client->telephone ?? false)<p class="text-sm text-gray-600 flex items-center gap-2"><i class="bi bi-telephone text-[#4A7C59]"></i> {{ $order->client->telephone }}</p>@endif
                @if($order->client->adresse ?? false)<p class="text-sm text-gray-600 flex items-center gap-2"><i class="bi bi-geo-alt text-[#4A7C59]"></i> {{ $order->client->adresse }}</p>@endif
            </div>
        </div>
        <!-- Modifier le statut -->
        <div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
            <h3 class="font-bold text-lg mb-4 font-serif flex items-center gap-2"><i class="bi bi-arrow-repeat text-[#4A7C59]"></i> Mettre a jour le statut</h3>
            <form action="{{ route('admin.orders.update', $order->id_commande) }}" method="POST">
                @csrf @method('PUT')
                <select name="statut" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 mb-3">
                    <option value="en attente" {{ $order->statut=='en attente'?'selected':'' }}>En attente</option>
                    <option value="confirmée" {{ $order->statut=='confirmée'?'selected':'' }}>Confirmée</option>
                    <option value="expédiée" {{ $order->statut=='expédiée'?'selected':'' }}>Expédiée</option>
                    <option value="livrée" {{ $order->statut=='livrée'?'selected':'' }}>Livrée</option>
                    <option value="annulée" {{ $order->statut=='annulée'?'selected':'' }}>Annulée</option>
                </select>
                <button class="w-full py-2.5 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-md"><i class="bi bi-check-lg mr-1"></i> Mettre a jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
