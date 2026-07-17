@extends('layouts.site')

@section('title', 'Página não encontrada | Murilo Detail')
@section('meta_description', 'A página solicitada não existe. Volte à Murilo Detail ou fale pelo WhatsApp.')
@section('robots', 'noindex,follow')
@section('canonical', absolute_url('/404'))

@section('content')
    <section class="md-page-hero py-20 sm:py-28" aria-labelledby="erro-404-titulo">
        <div class="md-page-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-2xl px-4 text-center sm:px-6">
            <p class="md-label">Erro 404</p>
            <h1 id="erro-404-titulo"
                class="mt-4 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl">
                Página não encontrada
            </h1>
            <p class="mt-5 text-base leading-relaxed text-md-text-secondary sm:text-lg">
                O endereço que você acessou não existe ou foi movido. Use os links abaixo para continuar.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ route('home') }}" class="md-btn-primary min-h-11 rounded-2xl px-6 py-3">
                    Ir para a página inicial
                </a>
                <a href="{{ route('servicos') }}"
                    class="inline-flex min-h-11 items-center justify-center rounded-2xl border border-md-border bg-md-surface px-6 py-3 text-sm font-semibold text-md-text transition hover:border-md-gold/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                    Ver serviços e pacotes
                </a>
            </div>

            <ul class="mt-10 flex flex-wrap justify-center gap-x-4 gap-y-2 text-sm text-md-text-muted" role="list">
                @foreach (seo_services() as $item)
                    <li>
                        <a href="{{ route('servicos.show', $item['slug']) }}"
                            class="font-medium text-md-gold-dark hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                            {{ $item['short_name'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-10 flex justify-center">
                @include('partials.whatsapp-cta', [
                    'label' => 'Agendar atendimento pelo WhatsApp',
                ])
            </div>
        </div>
    </section>
@endsection
