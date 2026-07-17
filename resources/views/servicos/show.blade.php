@extends('layouts.site')

@section('title', $service['title'])
@section('meta_description', $service['meta_description'])
@section('canonical', route('servicos.show', $service['slug']))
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

    @include('partials.breadcrumb', [
        'items' => [
            ['label' => 'Início', 'url' => route('home')],
            ['label' => 'Serviços', 'url' => route('servicos')],
            ['label' => $service['short_name'] ?? $service['name'], 'url' => route('servicos.show', $service['slug'])],
        ],
    ])

    <article>
        <section class="md-page-hero py-12 sm:py-16" aria-labelledby="servico-titulo">
            <div class="md-page-hero-glow" aria-hidden="true"></div>
            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-6" data-aos="fade-up">
                        <p class="md-label">{{ business('name') }} · {{ business('neighborhood') }}, {{ business('city') }}</p>
                        <h1 id="servico-titulo"
                            class="mt-3 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl lg:text-[2.5rem] lg:leading-tight">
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

        <section class="md-section-alt" aria-labelledby="beneficios-titulo">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <h2 id="beneficios-titulo" class="md-heading" data-aos="fade-up">Principais benefícios</h2>
                <ul class="mt-8 grid gap-3" role="list" data-aos="fade-up" data-aos-delay="60">
                    @foreach ($service['benefits'] as $benefit)
                        <li
                            class="flex gap-3 rounded-xl border border-md-border bg-md-surface px-4 py-3.5 text-sm leading-relaxed text-md-text-secondary sm:text-base">
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-md-gold" aria-hidden="true"></span>
                            <span>{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="md-section" aria-labelledby="como-titulo">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <h2 id="como-titulo" class="md-heading" data-aos="fade-up">Como o serviço é realizado</h2>
                <p class="mt-6 text-base leading-relaxed text-md-text-secondary sm:text-lg" data-aos="fade-up"
                    data-aos-delay="60">
                    {{ $service['how'] }}
                </p>
            </div>
        </section>

        <section class="md-section-alt" aria-labelledby="quando-titulo">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <h2 id="quando-titulo" class="md-heading" data-aos="fade-up">Quando é recomendado</h2>
                <p class="mt-6 text-base leading-relaxed text-md-text-secondary sm:text-lg" data-aos="fade-up"
                    data-aos-delay="60">
                    {{ $service['when'] }}
                </p>
                <h3 class="mt-10 font-[family-name:var(--font-display)] text-xl font-bold text-md-text" data-aos="fade-up">
                    Cuidados e limitações
                </h3>
                <p class="mt-4 text-base leading-relaxed text-md-text-secondary" data-aos="fade-up" data-aos-delay="40">
                    {{ $service['care'] }}
                </p>
            </div>
        </section>

        <section class="md-section" aria-labelledby="area-servico-titulo">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <h2 id="area-servico-titulo" class="md-heading" data-aos="fade-up">Área de atendimento</h2>
                <p class="mt-6 text-base leading-relaxed text-md-text-secondary sm:text-lg" data-aos="fade-up"
                    data-aos-delay="60">
                    {{ $service['area'] }}
                </p>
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
                    <h2 id="relacionados-titulo" class="md-heading">Serviços relacionados</h2>
                    <p class="md-lead mt-4">Continue explorando os cuidados da Murilo Detail.</p>
                </header>
                <ul class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-3" role="list">
                    @foreach ($relatedServices as $related)
                        <li data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 180) }}">
                            <a href="{{ route('servicos.show', $related['slug']) }}"
                                class="flex h-full flex-col rounded-2xl border border-md-border bg-md-surface p-5 transition hover:border-md-gold/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50"
                                aria-label="Conheça {{ $related['name'] }} em Curitiba">
                                <h3 class="font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                                    {{ $related['short_name'] }}
                                </h3>
                                <p class="mt-2 flex-1 text-sm text-md-text-secondary">
                                    {{ \Illuminate\Support\Str::limit($related['intro'], 90) }}
                                </p>
                                <span class="mt-4 text-sm font-semibold text-md-gold-dark">Ver serviço →</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-8 text-center text-sm text-md-text-muted" data-aos="fade-up">
                    <a href="{{ route('home') }}" class="font-semibold text-md-gold-dark hover:text-md-text">Voltar à página inicial</a>
                    ·
                    <a href="{{ route('servicos') }}" class="font-semibold text-md-gold-dark hover:text-md-text">Ver todos os pacotes</a>
                    ·
                    <a href="{{ route('home') }}#avaliacoes" class="font-semibold text-md-gold-dark hover:text-md-text">Avaliações dos clientes</a>
                </p>
            </div>
        </section>

        <section class="md-section-alt" aria-labelledby="cta-final-titulo">
            <div class="mx-auto max-w-2xl px-4 text-center sm:px-6" data-aos="fade-up">
                <h2 id="cta-final-titulo" class="md-heading">Agende seu atendimento pelo WhatsApp</h2>
                <p class="md-lead mt-4">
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
