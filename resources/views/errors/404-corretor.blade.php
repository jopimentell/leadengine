@extends('layouts.app')

@php
    $isImovel = request()->segment(2) === 'imovel';
    $sugestoes = \App\Models\Property::where('user_id', $user->id)
        ->active()
        ->with('images')
        ->latest()
        ->limit(3)
        ->get();
    $whatsapp = preg_replace('/\D/', '', (string) $user->phone);
@endphp

@section('title', ($isImovel ? 'Imóvel não encontrado' : 'Página não encontrada') . ' - ' . $user->name)
@section('meta_description', 'Este conteúdo não está mais disponível. Veja outros imóveis de ' . $user->name . '.')

@push('styles')
    <meta name="robots" content="noindex">
@endpush

@section('hide-global-header')
@endsection

@section('content')
@include('public.partials.agent-header')

<section class="bg-surface-soft">
    <div class="max-w-5xl mx-auto px-4 md:px-8 py-16 md:py-24">

        <div class="text-center">
            <div class="w-16 h-16 mx-auto rounded-full bg-primary/10 flex items-center justify-center">
                <i class="fa-solid {{ $isImovel ? 'fa-house-circle-xmark' : 'fa-map-signs' }} text-2xl text-primary"></i>
            </div>

            <h1 class="font-display text-3xl md:text-4xl text-ink mt-5">
                {{ $isImovel ? 'Este imóvel não está mais disponível' : 'Página não encontrada' }}
            </h1>
            <p class="text-body mt-3 max-w-xl mx-auto">
                @if ($isImovel)
                    Ele pode ter sido vendido, alugado ou removido do portfólio de {{ $user->name }}.
                    Veja outras opções abaixo ou fale direto com o corretor.
                @else
                    O endereço que você acessou não existe no site de {{ $user->name }}.
                @endif
            </p>

            <div class="flex flex-wrap justify-center gap-3 mt-8">
                <a href="{{ route('public.home', $user->slug) }}#imoveis"
                   class="bg-primary text-white rounded-pill px-6 py-3 text-sm font-semibold hover:bg-primary-active transition-soft inline-flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i> Ver todos os imóveis
                </a>
                @if ($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}?text={{ urlencode('Olá! Estava no seu site e não encontrei o que procurava. Pode me ajudar?') }}"
                       target="_blank" rel="noopener"
                       class="bg-white text-ink rounded-pill px-6 py-3 text-sm font-semibold border border-hairline hover:bg-gray-50 transition-soft inline-flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-semantic-up"></i> Falar com {{ \Illuminate\Support\Str::before($user->name, ' ') }}
                    </a>
                @endif
            </div>
        </div>

        @if ($sugestoes->isNotEmpty())
            <div class="mt-16">
                <h2 class="font-semibold text-ink text-lg mb-4">
                    {{ $isImovel ? 'Você também pode gostar' : 'Imóveis disponíveis' }}
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($sugestoes as $imovel)
                        <a href="{{ route('public.imovel.detalhe', [$user->slug, $imovel->slug]) }}"
                           class="group bg-white rounded-2xl border border-hairline overflow-hidden hover:shadow-soft hover:-translate-y-0.5 transition-all duration-300">
                            <div class="aspect-[4/3] bg-gray-200 overflow-hidden">
                                @if ($imovel->images->first())
                                    <img src="{{ $imovel->images->first()->url }}" alt="{{ $imovel->title }}" loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="fa-solid fa-image text-3xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="font-semibold text-ink truncate">{{ $imovel->title }}</p>
                                <p class="text-sm text-muted truncate mt-0.5">
                                    <i class="fa-solid fa-location-dot text-xs"></i>
                                    {{ collect([$imovel->neighborhood, $imovel->city])->filter()->join(', ') ?: 'Localização sob consulta' }}
                                </p>
                                <p class="font-mono font-medium text-primary mt-2">
                                    {{ $imovel->price ? $imovel->formatted_price : 'Preço sob consulta' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
