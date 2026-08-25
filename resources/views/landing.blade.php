@extends('layouts.site')

@php
    $homeFaqsForSchema = [
        [
            'pergunta' => 'Quanto tempo demora uma lavagem detalhada?',
            'resposta' =>
                'O tempo varia conforme o pacote e o estado do veículo. Em média, leva de cerca de 1h30 a algumas horas — o prazo é combinado no agendamento.',
        ],
        [
            'pergunta' => 'É necessário agendar o atendimento?',
            'resposta' =>
                'Sim. O atendimento é feito com horário marcado para garantir o melhor cuidado com cada veículo.',
        ],
        [
            'pergunta' => 'A Murilo Detail atende fora do Novo Mundo?',
            'resposta' =>
                'Sim, mediante agendamento. O atendimento principal é no Novo Mundo, Curitiba, e também há opção de busca e entrega ou atendimento com deslocamento conforme disponibilidade e localização.',
        ],
        [
            'pergunta' => 'Qual é a diferença entre lavagem detalhada e higienização interna?',
            'resposta' =>
                'A lavagem detalhada cobre limpeza externa e interna em diferentes níveis de pacote. A higienização interna aprofunda o cuidado do habitáculo e pode incluir adicionais como bancos, pelos ou odores.',
        ],
        [
            'pergunta' => 'A aplicação de cera protege a pintura?',
            'resposta' =>
                'Sim. A cera líquida forma uma camada protetora superficial que ajuda no brilho e na manutenção após a lavagem. A durabilidade depende do uso do carro e dos cuidados posteriores.',
        ],
        [
            'pergunta' => 'O serviço pode ser realizado em qualquer veículo?',
            'resposta' =>
                'Atendo sedãs, SUVs e a maioria dos veículos de passeio. O pacote e o tempo são definidos conforme o tipo e o estado do carro.',
        ],
        [
            'pergunta' => 'Como saber qual plano é mais indicado?',
            'resposta' =>
                'No WhatsApp, descreva o estado do carro e o que mais incomoda (interno, externo ou ambos). Indico o pacote Essencial, Completo ou Premium com base nisso.',
        ],
        [
            'pergunta' => 'Quais formas de pagamento são aceitas?',
            'resposta' =>
                'As formas de pagamento são combinadas no momento do agendamento pelo WhatsApp.',
        ],
    ];
@endphp

@section('title', business('seo.home_title'))
@section('meta_description', business('seo.home_description'))
@section('canonical', absolute_url('/'))
@section('og_title', business('seo.og_title'))
@section('og_description', business('seo.og_description'))
@section('og_url', absolute_url('/'))
@section('twitter_title', business('seo.twitter_title'))
@section('twitter_description', business('seo.twitter_description'))

@push('jsonld')
    @include('partials.jsonld-home')
    @php
        $faqLd = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(
                fn ($f) => [
                    '@type' => 'Question',
                    'name' => $f['pergunta'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $f['resposta'],
                    ],
                ],
                $homeFaqsForSchema
            ),
        ];
    @endphp
    <script type="application/ld+json">
    {!! json_encode($faqLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}
    </script>
@endpush

@section('content')
        @php
            $waBase = wa_base();
            $waHero = business('whatsapp_default_message');
            $heroImg = asset('images/hero/heroSection.png');
        @endphp

        <section id="inicio" class="md-page-hero">
            <div class="md-page-hero-glow" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:flex lg:min-h-[min(78vh,52rem)] lg:items-center lg:py-16">
                <div class="grid w-full gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                    <div class="lg:col-span-6">
                        <div class="max-w-[620px]">
                            <p data-aos="fade-up" class="md-badge">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-md-gold"></span>
                                Murilo Detail · Novo Mundo, Curitiba
                            </p>

                            <h1 data-aos="fade-up" data-aos-delay="90"
                                class="mt-6 font-[family-name:var(--font-display)] text-[clamp(2.5rem,5vw,4.25rem)] font-bold leading-[0.98] tracking-[-0.045em] text-md-text">
                                Estética Automotiva no <span class="text-md-gold-dark">Novo Mundo</span>, Curitiba
                            </h1>

                            <p data-aos="fade-up" data-aos-delay="180"
                                class="mt-5 max-w-[590px] text-[1.05rem] leading-[1.75] text-md-text-secondary">
                                A Murilo Detail oferece serviços de estética automotiva no bairro Novo Mundo, em Curitiba,
                                com lavagem detalhada, higienização interna, proteção de pintura e cuidados personalizados
                                para cada veículo.
                            </p>

                            <div id="contato" class="scroll-mt-28 mt-9" data-aos="fade-up" data-aos-delay="270">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                    <a href="{{ $waBase }}{{ rawurlencode($waHero) }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="md-btn-whatsapp min-h-[3.25rem] w-full rounded-2xl px-8 py-4 text-base sm:w-auto sm:min-w-[18rem]"
                                        aria-label="Agendar atendimento pelo WhatsApp">
                                        <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                                        Agendar no WhatsApp
                                        <span aria-hidden="true">→</span>
                                    </a>

                                    <div class="grid gap-1">
                                        <p class="text-sm font-semibold text-md-text-muted">Resposta rápida · Sem compromisso</p>
                                        <p class="text-sm text-md-text-muted">Atendimento mediante agendamento</p>
                                    </div>
                                </div>

                                <dl class="mt-8 grid gap-3 border-t border-md-border-light pt-6 sm:grid-cols-3 sm:gap-4">
                                    <div class="md-stat-card flex items-start gap-3">
                                        <span class="md-icon-tile mt-0.5 shrink-0" aria-hidden="true">
                                            <i class="fa-solid fa-car text-sm"></i>
                                        </span>
                                        <div>
                                            <dt class="text-xs font-semibold uppercase tracking-wide text-md-text-muted">Volume</dt>
                                            <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-md-text">
                                                <span data-counter="14">0</span><span class="text-md-gold-dark" aria-hidden="true">+</span>
                                            </dd>
                                            <p class="mt-0.5 text-sm text-[#666159]">Carros lavados</p>
                                        </div>
                                    </div>
                                    <div class="md-stat-card flex items-start gap-3">
                                        <span class="md-icon-tile mt-0.5 shrink-0" aria-hidden="true">
                                            <i class="fa-solid fa-location-dot text-sm"></i>
                                        </span>
                                        <div>
                                            <dt class="text-xs font-semibold uppercase tracking-wide text-md-text-muted">Região</dt>
                                            <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-md-text">
                                                <span data-counter="20">0</span><span class="text-md-gold-dark" aria-hidden="true">+</span>
                                            </dd>
                                            <p class="mt-0.5 text-sm text-[#666159]">Clientes atendidos</p>
                                        </div>
                                    </div>
                                    <div class="md-stat-card flex items-start gap-3">
                                        <span class="md-icon-tile mt-0.5 shrink-0" aria-hidden="true">
                                            <i class="fa-solid fa-circle-check text-sm"></i>
                                        </span>
                                        <div>
                                            <dt class="text-xs font-semibold uppercase tracking-wide text-md-text-muted">Confiança</dt>
                                            <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-md-text">
                                                <span data-counter="100">0</span><span class="text-md-gold-dark" aria-hidden="true">%</span>
                                            </dd>
                                            <p class="mt-0.5 text-sm text-[#666159]">Atendimento direto</p>
                                        </div>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6" data-aos="zoom-in" data-aos-delay="120" data-aos-duration="750">
                        <div class="relative">
                            <div class="pointer-events-none absolute -inset-4 rounded-[2rem] bg-[radial-gradient(600px_380px_at_40%_30%,rgba(238,225,197,0.7),transparent_65%)] blur-2xl"
                                aria-hidden="true"></div>
                            <figure class="md-hero-media relative">
                                <img src="{{ $heroImg }}" width="1600" height="1100"
                                    alt="Estética automotiva no Novo Mundo, Curitiba — carro com brilho após lavagem detalhada pela Murilo Detail"
                                    fetchpriority="high" decoding="async"
                                    class="relative z-0 h-[min(52vh,32rem)] w-full object-cover object-center motion-safe:transition motion-safe:duration-700 motion-safe:ease-out hover:scale-[1.02]" />
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.service-links')

        {{-- COMO FUNCIONA — explica a mecânica (e onde o serviço acontece) ANTES de falar de preço.
             Absorve a antiga seção "Atendimento no Novo Mundo e região", que repetia esta informação. --}}
        <section id="como-funciona" class="md-section-alt" aria-labelledby="como-funciona-titulo">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <p class="md-label">Passo a passo</p>
                    <h2 id="como-funciona-titulo" class="md-heading mt-3">Como funciona o atendimento</h2>
                    <p class="md-lead mt-4">
                        Do primeiro contato até a entrega do carro
                    </p>
                </header>

                @php
                    $passosTimeline = [
                        [
                            'icone' => 'fa-brands fa-whatsapp',
                            'titulo' => 'Contato',
                            'texto' => 'Você chama no WhatsApp e escolhe o serviço',
                        ],
                        [
                            'icone' => 'fa-solid fa-calendar-check',
                            'titulo' => 'Agendamento',
                            'texto' => 'Marcamos um horário que funcione para você',
                        ],
                        [
                            'icone' => 'fa-solid fa-car',
                            'titulo' => 'Atendimento',
                            'texto' =>
                                'Você leva o carro até meu espaço no Novo Mundo ou, dependendo da localização, eu busco e devolvo o veículo.',
                        ],
                        [
                            'icone' => 'fa-solid fa-circle-check',
                            'titulo' => 'Finalização',
                            'texto' =>
                                'O carro é entregue limpo, protegido e pode ficar em local coberto',
                        ],
                    ];
                @endphp

                <div class="relative mx-auto mt-14 md:mt-16">
                    {{--
                        A <ol> abaixo usa overflow-x-auto (scroll horizontal). Por especificação CSS,
                        quando overflow-x != visible e overflow-y não é definido, overflow-y é
                        computado como "auto" também — ou seja, a lista vira uma caixa que recorta
                        verticalmente. Os círculos numerados usam `ring-*` (box-shadow), que sangra
                        para fora da caixa do elemento; sem padding-top na <ol>, esse anel ficava
                        cortado na borda superior. O pt-2 abaixo dá esse respiro; a linha decorativa
                        precisa acompanhar o deslocamento para continuar centralizada nos círculos.
                    --}}
                    <div class="pointer-events-none absolute left-6 right-6 top-[1.95rem] z-0 h-px bg-gradient-to-r from-transparent via-md-gold/70 to-transparent"
                        aria-hidden="true"></div>

                    <ol class="relative z-10 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth px-1 pb-4 pt-2 [-ms-overflow-style:none] [scrollbar-width:none] overscroll-x-contain [&::-webkit-scrollbar]:hidden [&::-webkit-scrollbar]:h-0 [&::-webkit-scrollbar-thumb]:bg-transparent"
                        role="list" aria-label="Passo a passo do atendimento">
                        @foreach ($passosTimeline as $passo)
                            <li class="snap-start" data-aos="fade-up" data-aos-delay="{{ min($loop->index * 80, 240) }}">
                                <div class="w-[min(82vw,18rem)] sm:w-[18rem] md:w-[16rem] lg:w-[15.5rem]">
                                    <div class="flex items-start gap-4">
                                        <span
                                            class="relative z-10 flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-md-gold-border bg-md-surface text-base text-md-gold-dark shadow-[var(--shadow-soft)] ring-[3px] ring-md-bg-soft transition duration-300 ease-out hover:border-md-gold hover:bg-md-gold-soft md:h-12 md:w-12 md:text-lg md:ring-4">
                                            <i class="{{ $passo['icone'] }}" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="text-sm font-semibold tracking-wide text-md-text">
                                                {{ $passo['titulo'] }}</h3>
                                            <p class="mt-1.5 text-sm leading-relaxed text-md-text-secondary">
                                                {{ $passo['texto'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-3 text-center text-xs text-md-text-muted">Arraste para o lado para ver o passo a passo.</p>
                </div>

                {{-- Onde o serviço acontece: as DUAS opções lado a lado, sem dar a entender que é só delivery --}}
                <div class="mt-14 grid gap-5 sm:grid-cols-2 sm:gap-6" data-aos="fade-up">
                    <div class="md-card md-card-hover flex h-full flex-col p-6">
                        <span class="md-icon-tile h-11 w-11" aria-hidden="true">
                            <i class="fa-solid fa-warehouse"></i>
                        </span>
                        <h3 class="mt-4 font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                            No meu espaço
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                            Atendimento no bairro <span class="md-text-strong">Novo Mundo</span>, em Curitiba, com
                            <span class="md-text-strong">garagem coberta</span> — mais controle do resultado e o carro
                            protegido na hora de buscar, mesmo se chover logo depois.
                        </p>
                    </div>

                    <div class="md-card md-card-hover flex h-full flex-col p-6">
                        <span class="md-icon-tile h-11 w-11" aria-hidden="true">
                            <i class="fa-solid fa-truck"></i>
                        </span>
                        <h3 class="mt-4 font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                            Busca e entrega
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                            Prefere não se deslocar? Dependendo da região, eu
                            <span class="md-text-strong">busco e devolvo o veículo</span>. Em algumas regiões sai sem
                            custo; para trechos maiores, combinamos apenas o deslocamento (ida e volta).
                        </p>
                    </div>
                </div>

                <p class="mx-auto mt-10 max-w-3xl text-center text-sm leading-relaxed text-md-text-secondary"
                    data-aos="fade-up">
                    A Murilo Detail atende também clientes de bairros próximos mediante agendamento, com avaliação prévia
                    das necessidades do veículo e produtos adequados para cada superfície.
                </p>

                <p class="mt-6 text-center" data-aos="fade-up">
                    <a href="{{ route('servicos.show', 'lavagem-detalhada-curitiba') }}"
                        class="text-sm font-semibold text-md-gold-dark hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                        Conheça nossa lavagem detalhada em Curitiba
                    </a>
                    <span class="mx-2 text-md-border" aria-hidden="true">·</span>
                    <a href="{{ route('servicos.show', 'higienizacao-interna-curitiba') }}"
                        class="text-sm font-semibold text-md-gold-dark hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                        Higienização interna automotiva
                    </a>
                </p>
            </div>
        </section>

        {{-- RESULTADOS / GALERIA — prova visual antes de apresentar preço --}}
        <section id="resultados" class="md-section"
            aria-labelledby="resultados-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="resultados-titulo" class="md-heading">Resultados e transformações</h2>
                    <p class="md-lead mt-4">
                        Escolha um veículo e veja os antes e depois de cada projeto
                    </p>
                </header>

                @php
                    $projetos = [
                        [
                            'id' => 'chevette',
                            'nome' => 'Chevette',
                            'cover' => asset('images/resultados/chevette/frenteChevette.jpeg'),
                            'coverAlt' => 'Chevette após lavagem detalhada e restauração pela Murilo Detail em Curitiba',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisBancoChevette.png'),
                                    'title' => 'Restauração de bancos',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisBancoForaChevette.png'),
                                    'title' => 'Restauração de banco',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisMotorChevette.png'),
                                    'title' => 'Limpeza do motor',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisCintoSegurancaChevette.png'),
                                    'title' => 'Cinto de segurança',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisRetiradaFerrugemCinto.png'),
                                    'title' => 'Retirada de ferrugem no cinto',
                                ],
                            ],
                        ],
                        [
                            'id' => 'renegade',
                            'nome' => 'Renegade',
                            'cover' => asset('images/resultados/renegade/frenteRenegade.png'),
                            'coverAlt' => 'Higienização interna e externa em Jeep Renegade no Novo Mundo, Curitiba',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/bancoAntesDepoisRenegade.png'),
                                    'title' => 'Limpeza de bancos',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/bancoAtrasAntesDepoisRenegade.png'),
                                    'title' => 'Limpeza de bancos traseiros',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/portaRenegadeAntesDepois.png'),
                                    'title' => 'Limpeza das portas',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/bancoRenegade.png'),
                                    'title' => 'Acabamento dos bancos',
                                ],
                            ],
                        ],
                        [
                            'id' => 'onix',
                            'nome' => 'Onix',
                            'cover' => asset('images/resultados/onix/frenteOnix.jpg'),
                            'coverAlt' => 'Chevrolet Onix após lavagem detalhada e aplicação de proteção pela Murilo Detail',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/onix/traseiraOnix.png'),
                                    'title' => 'Vista traseira',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/onix/jogandoEspumaOnix.jpg'),
                                    'title' => 'Aplicação de espuma',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/onix/limpandoVidroOnix.jpg'),
                                    'title' => 'Limpeza de vidros',
                                ],
                                [
                                    'type' => 'video',
                                    'video' => asset('images/resultados/onix/mostrandoHidrorepelenciaComAgua.mp4'),
                                    'poster' => asset('images/resultados/onix/frenteOnix.jpg'),
                                    'title' => 'Demonstração de hidrorepelência',
                                ],
                                [
                                    'type' => 'video',
                                    'video' => asset('images/resultados/onix/jogandoAguaComRepenciaEPapelLimpo.mp4'),
                                    'poster' => asset('images/resultados/onix/traseiraOnix.png'),
                                    'title' => 'Hidrorepelência com água e papel',
                                ],
                            ],
                        ],
                    ];
                @endphp

                <div class="mt-12 grid grid-cols-1 gap-8 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3 lg:gap-8"
                    data-aos="fade-up" data-aos-delay="60">
                    @foreach ($projetos as $projeto)
                        @include('partials.gallery-project-folder', ['projeto' => $projeto])
                    @endforeach
                </div>
            </div>

            @include('partials.gallery-project-modal', ['projetos' => $projetos])
            @include('partials.gallery-lightbox-modal')
        </section>

        {{-- Prova social logo após a galeria, ainda antes do preço --}}
        @include('partials.google-reviews')

        @include('partials.pricing.section', [
            'waBase' => $waBase,
            'showHeader' => true,
            'headerAlign' => 'center',
            'sectionId' => 'pacotes',
            'linkVerTodos' => true,
            'heading' => 'Conheça nossos planos',
            'lead' => 'Três níveis de cuidado — do uso diário ao acabamento refinado. No meu espaço ou com busca e entrega, conforme a sua região.',
        ])

        @include('partials.quote-simulator')

        @include('partials.maintenance-plans')

        {{-- Sobre: editorial --}}
        <section id="sobre" class="md-section-alt" aria-labelledby="sobre-titulo">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 id="sobre-titulo" class="md-heading">Quem está por trás da Murilo Detail</h2>

                <div class="mt-10 md-text sm:text-lg">
                    <figure
                        class="sobre-editorial-float mx-auto mb-6 w-full max-w-[280px] md:mx-0 md:mb-4 md:max-w-none"
                        data-aos="zoom-in" data-aos-duration="750">
                        <img src="{{ asset('images/sobre/muriloLavandoCarro.png') }}"
                            alt="Murilo realizando lavagem detalhada na Murilo Detail, Novo Mundo, Curitiba"
                            width="600" height="750" loading="lazy"
                            decoding="async"
                            class="aspect-[4/5] w-full rounded-2xl object-cover shadow-[var(--shadow-card)] ring-1 ring-md-border" />
                    </figure>

                    <p data-aos="fade-up">
                        Eu sou o <span class="md-text-strong">Murilo</span> e cuido da Murilo Detail há mais de cinco
                        anos.
                        Tudo começou como hobby, com aquele capricho de quem gosta de ver o carro bem apresentado — e
                        foi
                        ganhando forma até virar o que faço hoje, <strong class="font-semibold text-md-text">sempre te
                            atendendo direto</strong>, do começo ao fim do serviço.
                    </p>

                    <p class="mt-5" data-aos="fade-up" data-aos-delay="90">
                        Trabalho com <span class="md-text-strong">cuidado nos detalhes</span>: o que parece pequeno no
                        brilho ou no acabamento muda o resultado final. Busco <span class="md-text-strong">preço
                            justo</span> e conversa franca — dá para resolver algo mais rápido no dia a dia ou dedicar
                        tempo numa <span class="md-text-strong">lavagem detalhada</span> quando o carro pede um trato
                        completo.
                    </p>

                    <p class="mt-5" data-aos="fade-up" data-aos-delay="180">
                        O atendimento é no <span class="md-text-strong">meu espaço</span>, no bairro <span
                            class="md-text-strong">Novo Mundo</span>, em Curitiba — com <span
                            class="md-text-strong">garagem coberta</span>, para você levar o carro protegido na hora de
                        buscar (e sem susto se chover logo depois da lavagem). No dia a dia uso <strong
                            class="font-semibold text-md-text">Vonixx</strong> — shampoo, cera líquida, antibacteriano
                        no
                        interno, microfibra e revitalizador para plásticos quando o veículo pede aquele
                        acabamento a mais.
                    </p>

                    <div class="clear-both" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        @include('partials.faq-section', [
            'faqs' => $homeFaqsForSchema,
            'title' => 'Perguntas frequentes',
            'lead' => 'Tire suas dúvidas antes de agendar',
            'sectionId' => 'faq',
            'altBackground' => false,
        ])

        <section id="agendar" class="md-section-alt" aria-labelledby="agendar-titulo">
            <div class="mx-auto max-w-2xl px-4 text-center sm:px-6" data-aos="fade-up">
                <h2 id="agendar-titulo" class="md-heading">Agende seu atendimento pelo WhatsApp</h2>
                <p class="md-lead mt-4">
                    Informe o bairro, o modelo do carro e o serviço desejado. Retorno direto, sem formulários longos.
                </p>
                <div class="mt-8 flex justify-center">
                    <a href="{{ $waBase }}{{ rawurlencode($waHero) }}" target="_blank" rel="noopener noreferrer"
                        class="md-btn-whatsapp min-h-[3.25rem] rounded-2xl px-8 py-4 text-base"
                        aria-label="Agendar atendimento pelo WhatsApp">
                        <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                        Agendar no WhatsApp
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>
@endsection
