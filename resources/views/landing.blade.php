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

            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-10">
                    {{-- Bloco editorial (texto) --}}
                    <div class="lg:col-span-6 lg:pt-8">
                        <p data-aos="fade-up" class="md-badge">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#C7B08A]"></span>
                            Serviço em local próprio • Curitiba e região
                        </p>

                        <h1 data-aos="fade-up" data-aos-delay="90"
                            class="mt-6 font-[family-name:var(--font-display)] text-4xl leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-[3.25rem]">
                            Seu carro limpo, protegido e com aparência de novo em Curitiba
                        </h1>

                        <p data-aos="fade-up" data-aos-delay="180"
                            class="mt-5 max-w-xl text-base leading-relaxed text-zinc-400 sm:text-lg">
                            Atendimento no meu espaço, com estrutura adequada para um serviço detalhado e seguro para o seu
                            carro. Cuidado nos detalhes, produtos profissionais e conversa direta — padrão de estética
                            automotiva e <span class="font-medium text-zinc-100">lavagem detalhada</span> de verdade.
                        </p>

                        <div id="contato" class="scroll-mt-28 mt-9" data-aos="fade-up" data-aos-delay="270">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <a href="{{ $waBase }}{{ rawurlencode($waHero) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="inline-flex min-h-[3.25rem] w-full items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 text-base font-semibold text-white transition hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950 sm:w-auto sm:min-w-[18rem]"
                                    aria-label="Chamar no WhatsApp para orçamento">
                                    <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                                    Chamar no WhatsApp
                                    <span aria-hidden="true">→</span>
                                </a>

                                <div class="grid gap-1">
                                    <p class="text-sm font-medium text-zinc-100">Resposta rápida • Sem compromisso</p>
                                    <p class="text-xs text-zinc-500">Orçamento direto no WhatsApp</p>
                                </div>
                            </div>

                            {{-- Micro “credenciais” (não-cards; formato linha para não parecer template) --}}
                            <dl class="mt-8 grid gap-4 border-t border-white/[0.06] pt-6 sm:grid-cols-3">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                        aria-hidden="true"><i class="fa-solid fa-car text-sm"></i></span>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500">Volume</dt>
                                        <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-white">
                                            <span data-counter="14">0</span><span class="text-[#8f7a55]" aria-hidden="true">+</span>
                                        </dd>
                                        <p class="mt-0.5 text-sm text-zinc-500">Carros lavados</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                        aria-hidden="true"><i class="fa-solid fa-location-dot text-sm"></i></span>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500">Região</dt>
                                        <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-white">
                                            <span data-counter="20">0</span><span class="text-[#8f7a55]" aria-hidden="true">+</span>
                                        </dd>
                                        <p class="mt-0.5 text-sm text-zinc-500">Clientes atendidos</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                        aria-hidden="true"><i class="fa-solid fa-circle-check text-sm"></i></span>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-500">Confiança</dt>
                                        <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-white">
                                            <span data-counter="100">0</span><span class="text-[#8f7a55]" aria-hidden="true">%</span>
                                        </dd>
                                        <p class="mt-0.5 text-sm text-zinc-500">Atendimento direto</p>
                                    </div>
                                </div>
                            </dl>
                        </div>
                    </div>

                    {{-- Mídia (imagem) com “moldura” metálica + recorte premium --}}
                    <div class="lg:col-span-6" data-aos="zoom-in" data-aos-delay="120" data-aos-duration="750">
                        <div class="relative">
                            <div class="pointer-events-none absolute -inset-3 rounded-[2.25rem] bg-[radial-gradient(700px_420px_at_30%_20%,rgba(199,176,138,0.28),transparent_62%)] blur-2xl"
                                aria-hidden="true"></div>
                            <figure
                                class="relative overflow-hidden rounded-[2.25rem] border border-white/10 bg-zinc-950 shadow-[0_30px_85px_-55px_rgba(0,0,0,0.85)]">
                                <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-black/70 via-black/20 to-black/35"
                                    aria-hidden="true"></div>
                                <div class="pointer-events-none absolute inset-0 z-10 bg-[radial-gradient(800px_520px_at_80%_18%,rgba(199,176,138,0.22),transparent_55%)]"
                                    aria-hidden="true"></div>
                                <img src="{{ $heroImg }}" width="1600" height="1100"
                                    alt="Carro com brilho após lavagem detalhada e estética automotiva em Curitiba"
                                    class="relative z-0 h-[min(52vh,32rem)] w-full object-cover object-center motion-safe:transition motion-safe:duration-700 motion-safe:ease-out hover:scale-[1.03]" />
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

        {{-- RESULTADOS / GALERIA (ratios consistentes + tratamento premium; hover suave) --}}
        <section id="resultados" class="md-section"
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
                            'cover' => asset('images/resultados/frenteChevette.jpeg'),
                            'coverAlt' => 'Chevette — vista frontal após o serviço',
                            'itens' => [
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/antesDepoisBancoChevette.png'),
                                    'title' => 'Restauração de bancos',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/antesDepoisBancoForaChevette.png'),
                                    'title' => 'Restauração de banco',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/antesDepoisMotorChevette.png'),
                                    'title' => 'Limpeza do motor',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/antesDepoisCintoSegurancaChevette.png'),
                                    'title' => 'Cinto de segurança',
                                ],
                                [
                                    'combined' => true,
                                    'image' => asset('images/resultados/antesDepoisRetiradaFerrugemCinto.png'),
                                    'title' => 'Retirada de ferrugem no cinto',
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

        {{-- Sobre: editorial — float + shape-outside no desktop; fluxo contínuo (foto primeiro no DOM = wrap correto)
        --}}
        <section id="sobre" class="md-section-alt" aria-labelledby="sobre-titulo">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 id="sobre-titulo" class="md-heading">Quem está por trás da Murilo Detail</h2>

                <div class="mt-10 md-text sm:text-lg">
                    <figure
                        class="sobre-editorial-float mx-auto mb-6 w-full max-w-[280px] md:mx-0 md:mb-4 md:max-w-none"
                        data-aos="zoom-in" data-aos-duration="750">
                        <img src="{{ asset('images/sobre/muriloLavandoCarro.png') }}"
                            alt="Murilo lavando um carro na Murilo Detail" width="600" height="750" loading="lazy"
                            decoding="async"
                            class="aspect-[4/5] w-full rounded-2xl object-cover shadow-[0_30px_80px_-60px_rgba(0,0,0,0.6)] ring-1 ring-white/10 ring-[#C7B08A]/20" />
                    </figure>

                    <p data-aos="fade-up">
                        Eu sou o <span class="font-medium text-white">Murilo</span> e cuido da Murilo Detail há mais de cinco
                        anos.
                        Tudo começou como hobby, com aquele capricho de quem gosta de ver o carro bem apresentado — e
                        foi
                        ganhando forma até virar o que faço hoje, <strong class="font-semibold text-white">sempre te
                            atendendo direto</strong>, do começo ao fim do serviço.
                    </p>

                    <p class="mt-5" data-aos="fade-up" data-aos-delay="90">
                        Trabalho com <span class="font-medium text-white">cuidado nos detalhes</span>: o que parece pequeno no
                        brilho ou no acabamento muda o resultado final. Busco <span class="font-medium text-white">preço
                            justo</span> e conversa franca — dá para resolver algo mais rápido no dia a dia ou dedicar
                        tempo numa <span class="font-medium text-white">lavagem detalhada</span> quando o carro pede um trato
                        completo.
                    </p>

                    <p class="mt-5" data-aos="fade-up" data-aos-delay="180">
                        O atendimento é no <span class="font-medium text-white">meu espaço</span>, no bairro <span
                            class="font-medium text-white">Novo Mundo</span>, em Curitiba — com <span
                            class="font-medium text-white">garagem coberta</span>, para você levar o carro protegido na hora de
                        buscar (e sem susto se chover logo depois da lavagem). No dia a dia uso <strong
                            class="font-semibold text-white">Vonixx</strong> — shampoo, cera líquida, antibacteriano
                        no
                        interno, microfibra e revitalizador para plásticos quando o veículo pede aquele
                        acabamento a mais. Estética automotiva feita com conversa direta e mão no serviço.
                    </p>

                    <div class="clear-both" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        {{-- Depoimentos: carrossel horizontal com drag (carousel.js); estilo mensagem --}}
        <section id="depoimentos" class="md-section"
            aria-labelledby="depoimentos-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="depoimentos-titulo" class="md-heading">O que estão falando</h2>
                    <p class="md-lead mt-4">
                        Alguns feedbacks de clientes sobre estética automotiva e lavagem detalhada em Curitiba
                    </p>
                </header>

                {{-- Máscara lateral: esconde overscroll visual; rolagem e drag no elemento [data-depoimentos-carousel] --}}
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
                                class="group relative flex w-[min(88vw,20rem)] shrink-0 snap-center gap-3 rounded-2xl border border-transparent p-1 transition-all duration-300 ease-out will-change-transform hover:border-white/[0.08] sm:w-[min(46vw,22rem)] lg:w-[min(32%,24rem)]">
                                <div class="flex w-14 shrink-0 flex-col items-center gap-1 pt-1">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-[#C7B08A]/15 text-sm font-semibold text-[#E8DCC4] ring-1 ring-[#C7B08A]/35">
                                        {{ $d['inicial'] }}
                                    </div>
                                    <span
                                        class="max-w-[3.5rem] text-center text-xs font-medium text-zinc-300">{{ $d['nome'] }}</span>
                                    <span
                                        class="text-center text-[0.65rem] leading-tight text-zinc-500">{{ $d['tempo'] }}</span>
                                </div>
                                <div
                                    class="min-w-0 flex-1 rounded-xl border border-white/[0.08] bg-zinc-900/50 p-4 transition duration-300 group-hover:border-[#C7B08A]/30 group-hover:bg-zinc-900/70">
                                    <p class="text-sm leading-relaxed text-zinc-300">“{{ $d['texto'] }}”</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Como funciona: timeline horizontal (scroll no mobile, sem barra visível) --}}
        <section id="como-funciona" class="md-section-alt"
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
                    {{-- Trilha horizontal --}}
                    <div class="pointer-events-none absolute left-6 right-6 top-[1.45rem] z-0 h-px bg-gradient-to-r from-transparent via-[#C7B08A]/70 to-transparent"
                        aria-hidden="true"></div>

                    <ol class="relative z-10 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth px-1 pb-4 [-ms-overflow-style:none] [scrollbar-width:none] overscroll-x-contain [&::-webkit-scrollbar]:hidden [&::-webkit-scrollbar]:h-0 [&::-webkit-scrollbar-thumb]:bg-transparent"
                        role="list" aria-label="Passo a passo do atendimento">
                        @foreach ($passosTimeline as $passo)
                            <li class="snap-start" data-aos="fade-up" data-aos-delay="{{ min($loop->index * 80, 240) }}">
                                <div class="w-[min(82vw,18rem)] sm:w-[18rem] md:w-[16rem] lg:w-[15.5rem]">
                                    <div class="flex items-start gap-4">
                                        <span
                                            class="relative z-10 flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#C7B08A]/40 bg-zinc-900 text-base text-[#E8DCC4] shadow-[0_18px_40px_-28px_rgba(0,0,0,0.5)] ring-[3px] ring-zinc-950 transition duration-300 ease-out hover:border-[#C7B08A]/70 hover:bg-[#C7B08A]/10 md:h-12 md:w-12 md:text-lg md:ring-4">
                                            <i class="{{ $passo['icone'] }}" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="text-sm font-semibold tracking-wide text-white">
                                                {{ $passo['titulo'] }}</h3>
                                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-400">
                                                {{ $passo['texto'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-3 text-center text-xs text-zinc-500">Arraste para o lado para ver o passo a passo.</p>
                </div>

                <p class="mx-auto mt-8 max-w-2xl px-1 text-center text-xs leading-relaxed text-zinc-500 sm:mt-10 sm:text-sm">
                    Para algumas regiões, o serviço de busca e entrega é gratuito. Para locais mais distantes, é
                    cobrado apenas o custo de deslocamento (ida e volta).
                </p>

                <p
                    class="mx-auto mt-8 max-w-2xl rounded-r-xl border-l-2 border-[#C7B08A]/50 bg-zinc-900/40 py-3 pl-4 pr-3 text-sm leading-relaxed text-zinc-300 sm:mt-10 sm:pl-5 sm:text-base">
                    Atendimento realizado em espaço próprio, com garagem coberta para maior segurança e qualidade no
                    serviço.
                </p>
            </div>
        </section>

        {{-- FAQ: accordion exclusivo (faq.js); max-height animado --}}
        <section id="faq" class="md-section"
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
                            class="rounded-2xl border border-white/[0.08] bg-zinc-900/40 transition-colors duration-300 hover:border-white/[0.12] [&.is-open]:border-[#C7B08A]/35"
                            data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 240) }}">
                            <button type="button" data-faq-trigger
                                class="flex w-full items-center justify-between gap-4 p-4 text-left text-base font-semibold text-white sm:p-5"
                                aria-expanded="false" id="faq-trigger-{{ $i }}" aria-controls="faq-panel-{{ $i }}">
                                <span class="min-w-0 pr-2">{{ $faq['pergunta'] }}</span>
                                <i data-faq-icon
                                    class="fa-solid fa-chevron-down shrink-0 text-[0.7rem] text-[#8f7a55]"
                                    aria-hidden="true"></i>
                            </button>
                            <div id="faq-panel-{{ $i }}" data-faq-panel role="region" aria-labelledby="faq-trigger-{{ $i }}"
                                class="overflow-hidden">
                                <div data-faq-panel-inner
                                    class="mt-0 border-t border-white/[0.06] px-4 pb-4 pt-3 text-sm leading-relaxed text-zinc-400 sm:px-5 sm:pb-5">
                                    <p>{{ $faq['resposta'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
@endsection