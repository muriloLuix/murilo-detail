@extends('layouts.site')

@section('title', 'Serviços de estética automotiva e lavagem detalhada em Curitiba | Murilo Detail')
@section('meta_description',
    'Pacotes de estética automotiva em Curitiba: Pacote Essencial, Pacote Completo e Pacote Premium. Valores para sedã e SUV. Agende pelo WhatsApp.')

@section('content')
    @php
        $waBase = 'https://wa.me/5541999999999?text=';
    @endphp

    <section class="md-page-hero py-14 sm:py-16" aria-labelledby="servicos-pagina-titulo">
        <div class="md-page-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6" data-aos="fade-up">
            <p class="md-label">Murilo Detail</p>
            <h1 id="servicos-pagina-titulo"
                class="mt-3 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-white sm:text-4xl">
                Pacotes de estética automotiva
            </h1>
            <p class="md-lead mt-4">
                Lavagem detalhada com capricho artesanal em <span class="text-zinc-200">Curitiba</span> —
                escolha o nível de cuidado e combine adicionais se precisar.
            </p>
        </div>
    </section>

    @include('partials.pricing.section', [
        'waBase' => $waBase,
        'showHeader' => true,
        'headerAlign' => 'center',
        'sectionId' => 'pacotes',
        'linkVerTodos' => false,
    ])

    <section class="md-section-alt" aria-labelledby="servicos-dif-titulo">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
            <div class="md-card-lg overflow-hidden" data-aos="fade-up">
                <div class="space-y-5 p-6 sm:p-8 md:p-10">
                    <h2 id="servicos-dif-titulo" class="md-heading-sm">
                        Por que no meu espaço
                    </h2>
                    <div class="space-y-4 text-sm leading-relaxed text-zinc-400 sm:text-base">
                        <p>
                            O atendimento é feito no <span class="md-text-strong">meu espaço</span>, no bairro
                            <span class="text-zinc-200">Novo Mundo</span>, em Curitiba — com
                            <span class="text-zinc-200">garagem coberta</span>, o que ajuda na qualidade do serviço e protege
                            o carro ao final (inclusive se o tempo fechar).
                        </p>
                        <p>
                            Dependendo da <span class="text-zinc-200">localização</span>, também há opção de
                            <span class="text-zinc-200">buscar e entregar o veículo</span>. Em algumas regiões isso entra sem
                            custo; para trechos maiores, combinamos só o deslocamento (ida e volta), com transparência no
                            WhatsApp.
                        </p>
                    </div>

                    <div class="md-divider pt-5">
                        <p class="text-sm leading-relaxed text-zinc-400 sm:text-base">
                            Utilizo produtos de qualidade como <strong class="font-semibold text-zinc-100">Vonixx</strong> —
                            shampoos, <span class="text-zinc-200">proteção com cera</span>, antibacterianos,
                            <span class="text-zinc-200">microfibra</span> e revitalizadores — escolhidos conforme a necessidade
                            de cada etapa.
                        </p>
                    </div>

                    <div class="md-divider pt-6 text-center">
                        <p class="text-base font-medium text-zinc-100 sm:text-lg">Quer agendar um serviço para o seu carro?
                        </p>
                        <p class="mx-auto mt-2 max-w-md text-sm text-zinc-500">Orçamento final confirmado pelo WhatsApp</p>
                        <a href="{{ $waBase }}{{ rawurlencode('Oi! Quero agendar um serviço. Meu bairro: ____. Carro: ____. Qual pacote me recomenda?') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="mt-6 inline-flex w-full min-h-[3.25rem] items-center justify-center gap-2 rounded-full bg-[#25D366] px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950 sm:w-auto">
                            <i class="fa-brands fa-whatsapp text-lg text-white" aria-hidden="true"></i>
                            Chamar no WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
