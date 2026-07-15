@extends('layouts.site')

@section('title', 'Estética automotiva em Curitiba | Lavagem detalhada em local próprio — Murilo Detail')
@section('meta_description',
    'Estética automotiva em Curitiba: lavagem detalhada, cera e higienização no meu espaço, com estrutura adequada. Atendimento direto. Chame no WhatsApp e peça um orçamento rápido.')

@section('content')
        @php
            $waBase = 'https://wa.me/5541999999999?text=';
            $waHero = 'Oi! Quero orçar uma lavagem detalhada em Curitiba. Meu bairro: ____. Carro: ____.';

            $heroImg = asset('images/hero/heroSection.png');
        @endphp

        <section id="inicio" class="md-page-hero">
            <div class="md-page-hero-glow" aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:flex lg:min-h-[min(78vh,52rem)] lg:items-center lg:py-16">
                <div class="grid w-full gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                    {{-- Bloco editorial (texto) --}}
                    <div class="lg:col-span-6">
                        <div class="max-w-[620px]">
                            <p data-aos="fade-up" class="md-badge">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-md-gold"></span>
                                Serviço em local próprio • Curitiba e região
                            </p>

                            <h1 data-aos="fade-up" data-aos-delay="90"
                                class="mt-6 font-[family-name:var(--font-display)] text-[clamp(2.5rem,5vw,4.25rem)] font-bold leading-[0.98] tracking-[-0.045em] text-md-text">
                                Seu carro limpo, protegido e com aparência de novo em <span class="text-md-gold-dark">Curitiba</span>
                            </h1>

                            <p data-aos="fade-up" data-aos-delay="180"
                                class="mt-5 max-w-[590px] text-[1.05rem] leading-[1.75] text-md-text-secondary">
                                Atendimento no meu espaço, com estrutura adequada para um serviço detalhado e seguro para o seu
                                carro. Cuidado nos detalhes, produtos profissionais e conversa direta — padrão de estética
                                automotiva e <span class="md-text-strong">lavagem detalhada</span> de verdade.
                            </p>

                            <div id="contato" class="scroll-mt-28 mt-9" data-aos="fade-up" data-aos-delay="270">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                    <a href="{{ $waBase }}{{ rawurlencode($waHero) }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="md-btn-whatsapp min-h-[3.25rem] w-full rounded-2xl px-8 py-4 text-base sm:w-auto sm:min-w-[18rem]"
                                        aria-label="Chamar no WhatsApp para orçamento">
                                        <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                                        Chamar no WhatsApp
                                        <span aria-hidden="true">→</span>
                                    </a>

                                    <div class="grid gap-1">
                                        <p class="text-sm font-semibold text-md-text-muted">Resposta rápida • Sem compromisso</p>
                                        <p class="text-sm text-md-text-muted">Orçamento direto no WhatsApp</p>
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

                    {{-- Mídia (imagem) --}}
                    <div class="lg:col-span-6" data-aos="zoom-in" data-aos-delay="120" data-aos-duration="750">
                        <div class="relative">
                            <div class="pointer-events-none absolute -inset-4 rounded-[2rem] bg-[radial-gradient(600px_380px_at_40%_30%,rgba(238,225,197,0.7),transparent_65%)] blur-2xl"
                                aria-hidden="true"></div>
                            <figure class="md-hero-media relative">
                                <img src="{{ $heroImg }}" width="1600" height="1100"
                                    alt="Carro com brilho após lavagem detalhada e estética automotiva em Curitiba"
                                    class="relative z-0 h-[min(52vh,32rem)] w-full object-cover object-center motion-safe:transition motion-safe:duration-700 motion-safe:ease-out hover:scale-[1.02]" />
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @include('partials.pricing.section', [
            'waBase' => $waBase,
            'showHeader' => true,
            'headerAlign' => 'center',
            'sectionId' => 'servicos',
            'linkVerTodos' => true,
        ])

        {{-- RESULTADOS / GALERIA --}}
        <section id="resultados" class="md-section-alt"
            aria-labelledby="resultados-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="resultados-titulo" class="md-heading">Resultados reais</h2>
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
                            'coverAlt' => 'Chevette — vista frontal após o serviço',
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
                            'coverAlt' => 'Jeep Renegade — vista frontal após o serviço',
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
                            'coverAlt' => 'Chevrolet Onix — vista frontal após o serviço',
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

        {{-- Sobre: editorial --}}
        <section id="sobre" class="md-section" aria-labelledby="sobre-titulo">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 id="sobre-titulo" class="md-heading">Quem está por trás da Murilo Detail</h2>

                <div class="mt-10 md-text sm:text-lg">
                    <figure
                        class="sobre-editorial-float mx-auto mb-6 w-full max-w-[280px] md:mx-0 md:mb-4 md:max-w-none"
                        data-aos="zoom-in" data-aos-duration="750">
                        <img src="{{ asset('images/sobre/muriloLavandoCarro.png') }}"
                            alt="Murilo lavando um carro na Murilo Detail" width="600" height="750" loading="lazy"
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
                        acabamento a mais. Estética automotiva feita com conversa direta e mão no serviço.
                    </p>

                    <div class="clear-both" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        {{-- Depoimentos --}}
        <section id="depoimentos" class="md-section-alt"
            aria-labelledby="depoimentos-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="depoimentos-titulo" class="md-heading">O que estão falando</h2>
                    <p class="md-lead mt-4">
                        Alguns feedbacks de clientes sobre estética automotiva e lavagem detalhada em Curitiba
                    </p>
                </header>

                <div class="relative -mx-4 mt-12 overflow-x-hidden py-4 sm:-mx-6 sm:px-0 sm:py-5">
                    <div data-depoimentos-carousel
                        class="flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth px-4 pt-8 pb-10 [-ms-overflow-style:none] [scrollbar-width:none] overscroll-x-contain sm:gap-5 sm:px-6 sm:pt-10 sm:pb-12 lg:gap-6 lg:px-8 lg:pt-11 lg:pb-12 [&::-webkit-scrollbar]:hidden [&::-webkit-scrollbar]:h-0 [&::-webkit-scrollbar-thumb]:bg-transparent [&::-webkit-scrollbar-track]:bg-transparent">
                        @php
                            $depoimentos = [
                                [
                                    'inicial' => 'J',
                                    'nome' => 'João',
                                    'tempo' => 'há 2 dias',
                                    'texto' =>
                                        'Ficou muito melhor do que eu esperava, carro saiu brilhando. Valeu demais o capricho.',
                                ],
                                [
                                    'inicial' => 'L',
                                    'nome' => 'Lucas',
                                    'tempo' => 'há 4 dias',
                                    'texto' => 'Atendimento top, dá pra ver o cuidado nos detalhes. Recomendo de olhos fechados.',
                                ],
                                [
                                    'inicial' => 'M',
                                    'nome' => 'Mariana',
                                    'tempo' => 'há 1 semana',
                                    'texto' =>
                                        'Vale muito a pena, preço justo e serviço caprichado. Voltarei quando precisar de novo.',
                                ],
                                [
                                    'inicial' => 'R',
                                    'nome' => 'Rafael',
                                    'tempo' => 'há 1 semana',
                                    'texto' =>
                                        'Deixei o carro e peguei outro praticamente novo. O brilho da pintura impressionou.',
                                ],
                                [
                                    'inicial' => 'C',
                                    'nome' => 'Camila',
                                    'tempo' => 'há 2 semanas',
                                    'texto' =>
                                        'Murilo explica direitinho o que vai fazer. Transparência e resultado na hora de buscar.',
                                ],
                                [
                                    'inicial' => 'P',
                                    'nome' => 'Pedro',
                                    'tempo' => 'há 3 semanas',
                                    'texto' =>
                                        'Serviço rápido quando combinei, mas sem parecer corrido. Interior e externa impecáveis.',
                                ],
                            ];
                        @endphp
                        @foreach ($depoimentos as $d)
                            <article data-depoimento-card
                                class="group relative flex w-[min(88vw,20rem)] shrink-0 snap-center gap-3 rounded-2xl border border-transparent p-1 transition-all duration-300 ease-out will-change-transform hover:border-md-border sm:w-[min(46vw,22rem)] lg:w-[min(32%,24rem)]">
                                <div class="flex w-14 shrink-0 flex-col items-center gap-1 pt-1">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-md-gold-soft text-sm font-semibold text-md-gold-dark ring-1 ring-md-gold-border">
                                        {{ $d['inicial'] }}
                                    </div>
                                    <span
                                        class="max-w-[3.5rem] text-center text-xs font-medium text-md-text">{{ $d['nome'] }}</span>
                                    <span
                                        class="text-center text-[0.65rem] leading-tight text-md-text-muted">{{ $d['tempo'] }}</span>
                                </div>
                                <div
                                    class="min-w-0 flex-1 rounded-xl border border-md-border bg-md-surface p-4 shadow-[var(--shadow-soft)] transition duration-300 group-hover:border-md-gold/35 group-hover:shadow-[var(--shadow-card)]">
                                    <p class="text-sm leading-relaxed text-md-text-secondary">“{{ $d['texto'] }}”</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Como funciona --}}
        <section id="como-funciona" class="md-section"
            aria-labelledby="como-funciona-titulo">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="como-funciona-titulo" class="md-heading">Como funciona o atendimento</h2>
                    <p class="md-lead mt-4">
                        Simples, rápido e direto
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
                                'Você pode levar o carro até meu espaço no bairro Novo Mundo ou, dependendo da localização, posso buscar e devolver o veículo para você.',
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
                    <div class="pointer-events-none absolute left-6 right-6 top-[1.45rem] z-0 h-px bg-gradient-to-r from-transparent via-md-gold/70 to-transparent"
                        aria-hidden="true"></div>

                    <ol class="relative z-10 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth px-1 pb-4 [-ms-overflow-style:none] [scrollbar-width:none] overscroll-x-contain [&::-webkit-scrollbar]:hidden [&::-webkit-scrollbar]:h-0 [&::-webkit-scrollbar-thumb]:bg-transparent"
                        role="list" aria-label="Passo a passo do atendimento">
                        @foreach ($passosTimeline as $passo)
                            <li class="snap-start" data-aos="fade-up" data-aos-delay="{{ min($loop->index * 80, 240) }}">
                                <div class="w-[min(82vw,18rem)] sm:w-[18rem] md:w-[16rem] lg:w-[15.5rem]">
                                    <div class="flex items-start gap-4">
                                        <span
                                            class="relative z-10 flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-md-gold-border bg-md-surface text-base text-md-gold-dark shadow-[var(--shadow-soft)] ring-[3px] ring-md-bg-secondary transition duration-300 ease-out hover:border-md-gold hover:bg-md-gold-soft md:h-12 md:w-12 md:text-lg md:ring-4">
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

                <p class="mx-auto mt-8 max-w-2xl px-1 text-center text-xs leading-relaxed text-md-text-muted sm:mt-10 sm:text-sm">
                    Para algumas regiões, o serviço de busca e entrega é gratuito. Para locais mais distantes, é
                    cobrado apenas o custo de deslocamento (ida e volta).
                </p>

                <p
                    class="mx-auto mt-8 max-w-2xl rounded-r-xl border-l-2 border-md-gold bg-md-gold-soft/60 py-3 pl-4 pr-3 text-sm leading-relaxed text-md-text-secondary sm:mt-10 sm:pl-5 sm:text-base">
                    Atendimento realizado em espaço próprio, com garagem coberta para maior segurança e qualidade no
                    serviço.
                </p>
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="md-section-alt"
            aria-labelledby="faq-titulo">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <header class="text-center" data-aos="fade-up">
                    <h2 id="faq-titulo" class="md-heading">Perguntas frequentes</h2>
                    <p class="md-lead mt-4">
                        Tire suas dúvidas antes de agendar
                    </p>
                </header>

                @php
                    $faqs = [
                        [
                            'pergunta' => 'Você vai até minha casa?',
                            'resposta' =>
                                'Sim. Posso atender em casa, desde que tenha tomada e torneira próximas do local da lavagem para conseguir executar o serviço com qualidade.',
                        ],
                        [
                            'pergunta' => 'Precisa agendar?',
                            'resposta' =>
                                'Sim. O atendimento é feito com horário marcado para garantir o melhor cuidado com cada veículo.',
                        ],
                        [
                            'pergunta' => 'Quanto tempo demora?',
                            'resposta' =>
                                'O tempo varia conforme o serviço escolhido, mas em média leva de 1 a 3 horas.',
                        ],
                        [
                            'pergunta' => 'Quais produtos você utiliza?',
                            'resposta' =>
                                'Utilizo produtos de qualidade como Vonixx, incluindo shampoo, cera, antibacterianos, revitalizadores e materiais adequados para cada etapa.',
                        ],
                        [
                            'pergunta' => 'E se chover no dia?',
                            'resposta' =>
                                'O carro pode permanecer em local coberto após o serviço, garantindo proteção mesmo em caso de chuva.',
                        ],
                    ];
                @endphp

                <div class="mt-10 flex flex-col gap-3 sm:gap-4" data-faq-root>
                    @foreach ($faqs as $i => $faq)
                        <div data-faq-item
                            class="rounded-2xl border border-md-border bg-md-surface shadow-[var(--shadow-soft)] transition-colors duration-300 hover:border-md-gold/30 [&.is-open]:border-md-gold/40"
                            data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 240) }}">
                            <button type="button" data-faq-trigger
                                class="flex w-full items-center justify-between gap-4 p-4 text-left text-base font-semibold text-md-text sm:p-5"
                                aria-expanded="false" id="faq-trigger-{{ $i }}" aria-controls="faq-panel-{{ $i }}">
                                <span class="min-w-0 pr-2">{{ $faq['pergunta'] }}</span>
                                <i data-faq-icon
                                    class="fa-solid fa-chevron-down shrink-0 text-[0.7rem] text-md-gold-dark"
                                    aria-hidden="true"></i>
                            </button>
                            <div id="faq-panel-{{ $i }}" data-faq-panel role="region" aria-labelledby="faq-trigger-{{ $i }}"
                                class="overflow-hidden">
                                <div data-faq-panel-inner
                                    class="mt-0 border-t border-md-border-light px-4 pb-4 pt-3 text-sm leading-relaxed text-md-text-secondary sm:px-5 sm:pb-5">
                                    <p>{{ $faq['resposta'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
@endsection
