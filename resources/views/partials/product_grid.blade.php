@forelse($products as $product)
<div class="col-span-1">
    @include('partials.product_card', ['product' => $product])
</div>
@empty
<div class="col-span-full text-center py-12">
    <div class="inline-block bg-white rounded-2xl p-8 shadow-md">
        <div class="w-16 h-16 bg-[#4A7C59]/10 rounded-full flex items-center justify-center mx-auto mb-4"><i class="bi bi-search text-[#4A7C59] text-2xl"></i></div>
        <h4 class="text-xl font-bold text-gray-700 mb-2">Aucun produit trouve</h4>
        <p class="text-gray-500">Essayez de modifier vos filtres ou votre recherche.</p>
    </div>
</div>
@endforelse
