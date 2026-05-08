@extends('layouts.store')
@section('title', 'Contact')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12 anim-fade-up">
        <h1 class="text-4xl font-extrabold mb-4 font-serif">Contactez-<span class="text-[#4A7C59]">nous</span></h1>
        <p class="text-gray-600 max-w-2xl mx-auto">Une question ? Nous serions ravis de vous entendre !</p>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 anim-fade-left">
            <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-100">
                <form>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Nom</label><input type="text" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30 focus:border-[#4A7C59]" placeholder="Votre nom"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="votre@email.com"></div>
                    </div>
                    <div class="mb-4"><label class="block text-sm font-medium text-gray-700 mb-1">Sujet</label><input type="text" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="Comment pouvons-nous vous aider ?"></div>
                    <div class="mb-6"><label class="block text-sm font-medium text-gray-700 mb-1">Message</label><textarea rows="5" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#4A7C59]/30" placeholder="Votre message..."></textarea></div>
                    <button type="button" onclick="showToast('Message envoye ! Nous vous repondrons bientot.','success')" class="w-full py-3 bg-[#4A7C59] text-white rounded-full font-bold hover:bg-[#3d6648] transition-all shadow-lg group"><i class="bi bi-send mr-2 group-hover:translate-x-1 inline-block transition-transform"></i>Envoyer le message</button>
                </form>
            </div>
        </div>
        <div class="anim-fade-right">
            <div class="bg-white rounded-2xl shadow-md p-8 border border-gray-100 space-y-6">
                @foreach([['bi-geo-alt-fill','Adresse','123 Avenue AlKhayri, Sale 11000'],['bi-telephone-fill','Telephone','+212 5 22 123 456'],['bi-envelope-fill','Email','petStore@gmail.com'],['bi-clock-fill','Horaires','Lun-Ven: 9h-18h / Sam-Dim: 10h-16h']] as $c)
                <div class="flex items-start"><div class="w-12 h-12 bg-[#4A7C59]/10 text-[#4A7C59] rounded-xl flex items-center justify-center mr-4 flex-shrink-0"><i class="bi {{ $c[0] }} text-xl"></i></div><div><h4 class="font-bold text-sm">{{ $c[1] }}</h4><p class="text-gray-600 text-sm">{{ $c[2] }}</p></div></div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
