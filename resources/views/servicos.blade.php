@extends('layouts.site')

@section('title', 'Serviços de estética automotiva e lavagem detalhada em Curitiba | Murilo Detail')
@section('meta_description',
    'Pacotes de estética automotiva em Curitiba: Pacote Essencial, Pacote Completo e Pacote Premium. Valores para sedã e SUV. Agende pelo WhatsApp.')
@section('canonical', absolute_url('/servicos'))
@section('og_title', 'Serviços de estética automotiva e lavagem detalhada em Curitiba | Murilo Detail')
@section('og_description',
    'Pacotes de estética automotiva em Curitiba: Pacote Essencial, Pacote Completo e Pacote Premium. Valores para sedã e SUV. Agende pelo WhatsApp.')

@push('jsonld')
    @include('partials.jsonld-page', [
        'breadcrumbs' => [
            ['label' => 'Início', 'url' => absolute_url('/')],
            ['label' => 'Serviços e pacotes', 'url' => absolute_url('/servicos')],
        ],
        'pageName' => 'Pacotes de estética automotiva em Curitiba',
        'pageDesc' => 'Pacote Essencial, Completo e Premium com valores para sedã e SUV, além dos serviços adicionais da Murilo Detail.',
    ])
@endpush

@section('content')
    @php
        $waBase = wa_base();
    @endphp

    <section class="md-page-hero py-12 sm:py-16" aria-labelledby="servicos-pagina-titulo">
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => 'Início', 'url' => route('home')],
                    ['label' => 'Serviços e pacotes', 'url' => route('servicos')],
                ],
            ])

            <div class="mx-auto mt-8 max-w-3xl text-center" data-aos="fade-up">
                <h1 id="servicos-pagina-titulo"
                    class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl">
                    Pacotes de estética automotiva
                </h1>
                <p class="md-lead mt-4">
                    Lavagem detalhada com capricho artesanal em <span class="md-text-strong">Curitiba</span> —
                    escolha o nível de cuidado e combine adicionais se precisar.
                </p>
            </div>
        </div>
    </section>

    @include('partials.pricing.section', [
        'waBase' => $waBase,
        'showHeader' => true,
        'headerAlign' => 'center',
        'sectionId' => 'pacotes',
        'linkVerTodos' => false,
        'heading' => 'Conheça nossos planos',
        'lead' => 'Lavagem detalhada com capricho artesanal — escolha o nível de cuidado e combine adicionais se precisar.',
    ])

    @include('partials.quote-simulator')

    @include('partials.maintenance-plans')

    @include('partials.service-links')

    <section class="md-section-alt" aria-labelledby="servicos-dif-titulo">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
            <div class="md-card-lg overflow-hidden" data-aos="fade-up">
                <div class="space-y-5 p-6 sm:p-8 md:p-10">
                    <h2 id="servicos-dif-titulo" class="md-heading-sm">
                        Por que no meu espaço
                    </h2>
                    <div class="space-y-4 text-sm leading-relaxed text-md-text-secondary sm:text-base">
                        <p>
                            O atendimento é feito no <span class="md-text-strong">meu espaço</span>, no bairro
                            <span class="md-text-strong">Novo Mundo</span>, em Curitiba — com
                            <span class="md-text-strong">garagem coberta</span>, o que ajuda na qualidade do serviço e protege
                            o carro ao final (inclusive se o tempo fechar).
                        </p>
                        <p>
                            Dependendo da <span class="md-text-strong">localização</span>, também há opção de
                            <span class="md-text-strong">buscar e entregar o veículo</span>. Em algumas regiões isso entra sem
                            custo; para trechos maiores, combinamos só o deslocamento (ida e volta), com transparência no
                            WhatsApp.
                        </p>
                    </div>

                    <div class="md-divider pt-5">
                        <p class="text-sm leading-relaxed text-md-text-secondary sm:text-base">
                            Utilizo produtos de qualidade como <strong class="font-semibold text-md-text">Vonixx</strong> —
                            shampoos, <span class="md-text-strong">proteção com cera</span>, antibacterianos,
                            <span class="md-text-strong">microfibra</span> e revitalizadores — escolhidos conforme a necessidade
                            de cada etapa.
                        </p>
                    </div>

                    <div class="md-divider pt-6 text-center">
                        <p class="text-base font-medium text-md-text sm:text-lg">Quer agendar um serviço para o seu carro?
                        </p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-md-text-muted">Orçamento final confirmado pelo WhatsApp</p>
                        <a href="{{ $waBase }}{{ rawurlencode('Oi! Quero agendar um serviço. Meu bairro: ____. Carro: ____. Qual pacote me recomenda?') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="md-btn-whatsapp mt-6 w-full rounded-lg px-7 py-3.5 sm:w-auto">
                            <i class="fa-brands fa-whatsapp text-lg text-md-whatsapp" aria-hidden="true"></i>
                            Chamar no WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
