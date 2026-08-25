@extends('layouts.site')

@section('title', $service['title'])
@section('meta_description', $service['meta_description'])
@section('canonical', absolute_url('/servicos/'.$service['slug']))
@section('og_title', $service['title'])
@section('og_description', $service['meta_description'])
@section('og_image', business_asset_url($service['image'] ?? business('og_image_path')))

@push('jsonld')
    @include('partials.jsonld-service', ['service' => $service])
@endpush

@section('content')
    @php
        $waMsg = $service['wa_message'] ?? null;
    @endphp

    <article>
        {{-- HERO — mesmo padrão das demais páginas internas: breadcrumb dentro do hero --}}
        <section class="md-page-hero py-12 sm:py-16" aria-labelledby="servico-titulo">
            <div class="md-page-hero-glow" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                @include('partials.breadcrumb', [
                    'items' => [
                        ['label' => 'Início', 'url' => route('home')],
                        ['label' => 'Serviços', 'url' => route('servicos')],
                        ['label' => $service['short_name'] ?? $service['name'], 'url' => route('servicos.show', $service['slug'])],
                    ],
                ])

                <div class="mt-8 grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-6" data-aos="fade-up">
                        <p class="md-badge">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-md-gold"></span>
                            {{ business('name') }} · {{ business('neighborhood') }}, {{ business('city') }}
                        </p>
                        <h1 id="servico-titulo"
                            class="mt-6 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl lg:text-[2.5rem] lg:leading-tight">
                            {{ $service['h1'] }}
                        </h1>
                        <p class="mt-5 text-base leading-relaxed text-md-text-secondary sm:text-lg">
                            {{ $service['intro'] }}
                        </p>
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center">
                            @include('partials.whatsapp-cta', [
                                'message' => $waMsg,
                                'label' => 'Agendar atendimento pelo WhatsApp',
                            ])
                            <a href="{{ route('servicos') }}#pacotes"
                                class="inline-flex min-h-11 items-center justify-center text-sm font-semibold text-md-gold-dark transition hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                                Ver planos e pacotes
                                <span aria-hidden="true" class="ml-1">→</span>
                            </a>
                        </div>
                    </div>
                    <div class="lg:col-span-6" data-aos="zoom-in" data-aos-delay="80">
                        <figure class="md-hero-media overflow-hidden rounded-2xl">
                            <img src="{{ asset($service['image']) }}" width="960" height="640"
                                alt="{{ $service['image_alt'] }}"
                                class="aspect-[3/2] w-full object-cover" decoding="async" />
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        {{-- BENEFÍCIOS — cards em grade, não uma lista corrida --}}
        <section class="md-section-alt" aria-labelledby="beneficios-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <p class="md-label">O que você ganha</p>
                    <h2 id="beneficios-titulo" class="md-heading mt-3">Principais benefícios</h2>
                </header>

                <ul class="mt-12 grid gap-5 sm:grid-cols-2 lg:gap-6" role="list">
                    @foreach ($service['benefits'] as $benefit)
                        <li class="md-card md-card-hover flex items-start gap-4 p-5 sm:p-6"
                            data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 180) }}">
                            <span class="md-icon-tile mt-0.5 h-10 w-10 shrink-0" aria-hidden="true">
                                <i class="fa-solid fa-check text-sm"></i>
                            </span>
                            <p class="text-sm leading-relaxed text-md-text-secondary sm:text-base">{{ $benefit }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- COMO / QUANDO + aside com cuidados e área de atendimento --}}
        <section class="md-section" aria-labelledby="como-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
                    <div class="lg:col-span-7">
                        <header data-aos="fade-up">
                            <p class="md-label">Passo a passo</p>
                            <h2 id="como-titulo" class="md-heading mt-3">Como o serviço é realizado</h2>
                        </header>
                        <p class="mt-6 text-base leading-relaxed text-md-text-secondary sm:text-lg" data-aos="fade-up"
                            data-aos-delay="60">
                            {{ $service['how'] }}
                        </p>

                        <div class="mt-12 border-t border-md-border-light pt-10" data-aos="fade-up">
                            <h2 id="quando-titulo" class="md-heading-sm">Quando é recomendado</h2>
                            <p class="mt-5 text-base leading-relaxed text-md-text-secondary">
                                {{ $service['when'] }}
                            </p>
                        </div>
                    </div>

                    <aside class="lg:col-span-5 lg:sticky lg:top-28 lg:self-start" data-aos="fade-up"
                        data-aos-delay="90">
                        <div class="grid gap-5">
                            {{-- Cuidados: informação honesta merece destaque visual, não rodapé --}}
                            <div class="rounded-2xl border border-md-gold-border bg-md-gold-soft/50 p-5 sm:p-6">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-md-gold text-white"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                                    </span>
                                    <h2 class="font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                                        Cuidados e limitações
                                    </h2>
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-md-text-secondary">
                                    {{ $service['care'] }}
                                </p>
                            </div>

                            <div class="md-card p-5 sm:p-6">
                                <div class="flex items-center gap-3">
                                    <span class="md-icon-tile h-9 w-9 shrink-0" aria-hidden="true">
                                        <i class="fa-solid fa-location-dot text-sm"></i>
                                    </span>
                                    <h2 class="font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                                        Área de atendimento
                                    </h2>
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-md-text-secondary">
                                    {{ $service['area'] }}
                                </p>
                                <div class="mt-5 border-t border-md-border-light pt-5">
                                    @include('partials.whatsapp-cta', [
                                        'message' => $waMsg,
                                        'label' => 'Agendar atendimento pelo WhatsApp',
                                        'text' => 'Tirar dúvidas no WhatsApp',
                                        'class' => 'md-btn-whatsapp w-full rounded-xl px-5 py-3',
                                    ])
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>

        @include('partials.faq-section', [
            'faqs' => $service['faqs'] ?? [],
            'sectionId' => 'faq-servico',
            'altBackground' => true,
        ])

        <section class="md-section" aria-labelledby="relacionados-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <p class="md-label">Continue explorando</p>
                    <h2 id="relacionados-titulo" class="md-heading mt-3">Serviços relacionados</h2>
                </header>
                <ul class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-3" role="list">
                    @foreach ($relatedServices as $related)
                        <li data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 180) }}">
                            <a href="{{ route('servicos.show', $related['slug']) }}"
                                class="md-card md-card-hover flex h-full flex-col p-5 sm:p-6"
                                aria-label="Conheça {{ $related['name'] }} em Curitiba">
                                <h3 class="font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                                    {{ $related['short_name'] }}
                                </h3>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-md-text-secondary">
                                    {{ \Illuminate\Support\Str::limit($related['intro'], 90) }}
                                </p>
                                <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-md-gold-dark">
                                    Ver serviço
                                    <span aria-hidden="true">→</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-10 text-center text-sm text-md-text-muted" data-aos="fade-up">
                    <a href="{{ route('servicos') }}" class="font-semibold text-md-gold-dark hover:text-md-text">Ver todos os pacotes</a>
                    <span class="mx-2 text-md-border" aria-hidden="true">·</span>
                    <a href="{{ route('home') }}#avaliacoes" class="font-semibold text-md-gold-dark hover:text-md-text">Avaliações dos clientes</a>
                    <span class="mx-2 text-md-border" aria-hidden="true">·</span>
                    <a href="{{ route('politicas') }}" class="font-semibold text-md-gold-dark hover:text-md-text">Políticas de atendimento</a>
                </p>
            </div>
        </section>

        {{-- CTA final em fundo escuro: quebra a alternância clara e fecha a página com contraste --}}
        <section class="md-section-dark" aria-labelledby="cta-final-titulo">
            <div class="mx-auto max-w-2xl px-4 text-center sm:px-6" data-aos="fade-up">
                <h2 id="cta-final-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-white sm:text-3xl">
                    Agende seu atendimento pelo WhatsApp
                </h2>
                <p class="mt-4 text-base leading-relaxed text-md-text-on-dark-muted">
                    Conte o modelo do carro, o bairro e o serviço desejado — retorno direto pelo WhatsApp.
                </p>
                <div class="mt-8 flex justify-center">
                    @include('partials.whatsapp-cta', [
                        'message' => $waMsg,
                        'label' => 'Agendar atendimento pelo WhatsApp',
                        'class' => 'md-btn-whatsapp min-h-[3.25rem] rounded-2xl px-8 py-4 text-base',
                    ])
                </div>
            </div>
        </section>
    </article>
@endsection
