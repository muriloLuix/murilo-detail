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
            $heroImg = asset('images/hero/heroSection.webp');
        @endphp

        <section id="inicio" class="md-page-hero">
            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:flex lg:min-h-[min(78vh,52rem)] lg:items-center lg:py-16">
                <div class="grid w-full gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                    <div class="lg:col-span-6">
                        <div class="max-w-[620px]">
                            <h1 data-aos="fade-up"
                                class="font-[family-name:var(--font-display)] text-[clamp(2.5rem,5vw,4.25rem)] font-bold leading-[0.98] tracking-[-0.045em] text-md-text">
                                Estética Automotiva no <span class="text-md-cyan">Novo Mundo</span>, Curitiba
                            </h1>

                            <p data-aos="fade-up" data-aos-delay="90"
                                class="mt-5 max-w-[590px] text-[1.05rem] leading-[1.75] text-md-text-secondary">
                                A Murilo Detail oferece serviços de estética automotiva no bairro Novo Mundo, em Curitiba,
                                com lavagem detalhada, higienização interna, proteção de pintura e cuidados personalizados
                                para cada veículo.
                            </p>

                            <div class="mt-9" data-aos="fade-up" data-aos-delay="180">
                                <a href="{{ $waBase }}{{ rawurlencode($waHero) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="md-btn-whatsapp min-h-[3.25rem] w-full rounded-lg px-8 py-4 text-base sm:w-auto sm:min-w-[18rem]">
                                    <i class="fa-brands fa-whatsapp text-xl text-md-whatsapp" aria-hidden="true"></i>
                                    Agendar no WhatsApp
                                </a>

                                <p class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm font-medium text-md-text-secondary">
                                    <span>5+ anos de experiência</span>
                                    <span class="text-md-border" aria-hidden="true">·</span>
                                    <span>Garagem coberta</span>
                                    <span class="text-md-border" aria-hidden="true">·</span>
                                    <span>Busca e entrega</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-6" data-aos="zoom-in" data-aos-delay="90" data-aos-duration="500">
                        <figure class="md-hero-media relative">
                            <img src="{{ $heroImg }}" width="1600" height="1100"
                                alt="Estética automotiva no Novo Mundo, Curitiba — carro com brilho após lavagem detalhada pela Murilo Detail"
                                fetchpriority="high" decoding="async"
                                class="relative z-0 h-[min(52vh,32rem)] w-full object-cover object-center" />
                        </figure>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.service-links')

        {{-- COMO FUNCIONA — as duas opções de atendimento lado a lado, direto ao ponto. --}}
        <section id="como-funciona" class="md-section-alt" aria-labelledby="como-funciona-titulo">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="como-funciona-titulo" class="md-heading">Como funciona o atendimento</h2>
                    <p class="md-lead mt-4">
                        Chama no WhatsApp, marcamos um horário e você escolhe onde prefere ser atendido.
                    </p>
                </header>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 sm:gap-6" data-aos="fade-up">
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

                <p class="mx-auto mt-8 max-w-2xl text-center text-sm leading-relaxed text-md-text-secondary"
                    data-aos="fade-up">
                    Atendo também bairros próximos mediante agendamento, com avaliação prévia do veículo.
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
                            'cover' => asset('images/resultados/chevette/frenteChevette.webp'),
                            'coverAlt' => 'Chevette após lavagem detalhada e restauração pela Murilo Detail em Curitiba',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisBancoChevette.webp'),
                                    'title' => 'Restauração de bancos',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisBancoForaChevette.webp'),
                                    'title' => 'Restauração de banco',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisMotorChevette.webp'),
                                    'title' => 'Limpeza do motor',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisCintoSegurancaChevette.webp'),
                                    'title' => 'Cinto de segurança',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/chevette/antesDepoisRetiradaFerrugemCinto.webp'),
                                    'title' => 'Retirada de ferrugem no cinto',
                                ],
                            ],
                        ],
                        [
                            'id' => 'renegade',
                            'nome' => 'Renegade',
                            'cover' => asset('images/resultados/renegade/frenteRenegade.webp'),
                            'coverAlt' => 'Higienização interna e externa em Jeep Renegade no Novo Mundo, Curitiba',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/bancoAntesDepoisRenegade.webp'),
                                    'title' => 'Limpeza de bancos',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/bancoAtrasAntesDepoisRenegade.webp'),
                                    'title' => 'Limpeza de bancos traseiros',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/portaRenegadeAntesDepois.webp'),
                                    'title' => 'Limpeza das portas',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/renegade/bancoRenegade.webp'),
                                    'title' => 'Acabamento dos bancos',
                                ],
                            ],
                        ],
                        [
                            'id' => 'onix',
                            'nome' => 'Onix',
                            'cover' => asset('images/resultados/onix/frenteOnix.webp'),
                            'coverAlt' => 'Chevrolet Onix após lavagem detalhada e aplicação de proteção pela Murilo Detail',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/onix/traseiraOnix.webp'),
                                    'title' => 'Vista traseira',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/onix/jogandoEspumaOnix.webp'),
                                    'title' => 'Aplicação de espuma',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/onix/limpandoVidroOnix.webp'),
                                    'title' => 'Limpeza de vidros',
                                ],
                                [
                                    'type' => 'video',
                                    'video' => asset('images/resultados/onix/mostrandoHidrorepelenciaComAgua.mp4'),
                                    'poster' => asset('images/resultados/onix/frenteOnix.webp'),
                                    'title' => 'Demonstração de hidrorrepelência',
                                ],
                                [
                                    'type' => 'video',
                                    'video' => asset('images/resultados/onix/jogandoAguaComRepenciaEPapelLimpo.mp4'),
                                    'poster' => asset('images/resultados/onix/traseiraOnix.webp'),
                                    'title' => 'Hidrorrepelência com água e papel',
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

        {{-- Sobre: editorial --}}
        <section id="sobre" class="md-section-alt" aria-labelledby="sobre-titulo">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 id="sobre-titulo" class="md-heading">Quem está por trás da Murilo Detail</h2>

                <div class="mt-10 md-text sm:text-lg">
                    <figure
                        class="sobre-editorial-float mx-auto mb-6 w-full max-w-[280px] md:mx-0 md:mb-4 md:max-w-none"
                        data-aos="zoom-in" data-aos-duration="750">
                        <img src="{{ asset('images/sobre/muriloLavandoCarro.webp') }}"
                            alt="Murilo realizando lavagem detalhada na Murilo Detail, Novo Mundo, Curitiba"
                            width="600" height="750" loading="lazy"
                            decoding="async"
                            class="aspect-[4/5] w-full rounded-lg object-cover shadow-[var(--shadow-card)] ring-1 ring-md-border" />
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
                    Me diga o bairro, o modelo do carro e o serviço que precisa — eu respondo direto por lá.
                </p>
                <div class="mt-8 flex justify-center">
                    <a href="{{ $waBase }}{{ rawurlencode($waHero) }}" target="_blank" rel="noopener noreferrer"
                        class="md-btn-whatsapp min-h-[3.25rem] rounded-lg px-8 py-4 text-base">
                        <i class="fa-brands fa-whatsapp text-xl text-md-whatsapp" aria-hidden="true"></i>
                        Agendar no WhatsApp
                    </a>
                </div>
            </div>
        </section>
@endsection
