@extends('layouts.app')

@section('title', 'Página não encontrada - Larnex')
@section('meta_description', 'A página que você procura não existe ou foi removida.')

@push('styles')
    <meta name="robots" content="noindex">
@endpush

@section('content')
<section class="bg-surface-soft">
    <div class="max-w-3xl mx-auto px-4 md:px-8 py-20 md:py-28 text-center">

        <p class="font-mono text-7xl md:text-8xl font-medium text-primary leading-none tracking-tight">404</p>

        <h1 class="font-display text-3xl md:text-4xl text-ink mt-6">Página não encontrada</h1>
        <p class="text-body mt-3 max-w-xl mx-auto">
            O endereço que você acessou não existe, mudou de lugar ou foi digitado com algum erro.
        </p>

        <div class="flex flex-wrap justify-center gap-3 mt-8">
            <a href="{{ route('landing') }}"
               class="bg-primary text-white rounded-pill px-6 py-3 text-sm font-semibold hover:bg-primary-active transition-soft inline-flex items-center gap-2">
                <i class="fa-solid fa-house"></i> Ir para o início
            </a>
            <a href="javascript:history.back()"
               class="bg-white text-ink rounded-pill px-6 py-3 text-sm font-semibold border border-hairline hover:bg-gray-50 transition-soft inline-flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Voltar
            </a>
        </div>

        <div class="mt-14 grid grid-cols-1 sm:grid-cols-3 gap-3 text-left">
            <a href="{{ route('recursos') }}" class="bg-white rounded-xl border border-hairline p-5 hover:shadow-soft transition-soft">
                <i class="fa-solid fa-layer-group text-primary"></i>
                <p class="font-semibold text-ink mt-2">Recursos</p>
                <p class="text-sm text-muted mt-1">Veja o que o Larnex faz pelo corretor.</p>
            </a>
            <a href="{{ route('landing') }}#precos" class="bg-white rounded-xl border border-hairline p-5 hover:shadow-soft transition-soft">
                <i class="fa-solid fa-tags text-primary"></i>
                <p class="font-semibold text-ink mt-2">Planos</p>
                <p class="text-sm text-muted mt-1">Escolha o plano ideal e teste 7 dias grátis.</p>
            </a>
            <a href="{{ route('contato') }}" class="bg-white rounded-xl border border-hairline p-5 hover:shadow-soft transition-soft">
                <i class="fa-solid fa-headset text-primary"></i>
                <p class="font-semibold text-ink mt-2">Fale conosco</p>
                <p class="text-sm text-muted mt-1">Procurando um corretor? Podemos ajudar.</p>
            </a>
        </div>

    </div>
</section>
@endsection
