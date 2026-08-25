@extends('layouts.site')

@section('title', 'Sobre Murilo Detail | Estética automotiva e lavagem detalhada em Curitiba')
@section('meta_description',
    'Conheça o Murilo Detail: mais de 5 anos com carros, estética automotiva em Curitiba, lavagem detalhada no Novo Mundo com Vonixx, atendimento direto e estrutura coberta. Chame no WhatsApp.')
@section('canonical', absolute_url('/sobre'))

@push('jsonld')
    @include('partials.jsonld-page', [
        'breadcrumbs' => [
            ['label' => 'Início', 'url' => absolute_url('/')],
            ['label' => 'Sobre', 'url' => absolute_url('/sobre')],
        ],
        'pageName' => 'Sobre a Murilo Detail',
        'pageDesc' => 'Quem está por trás da Murilo Detail, como o serviço é feito, onde acontece o atendimento e quais produtos são usados.',
    ])
@endpush

@section('content')
    @php
        $waUrl = wa_url(
            'Oi! Conheci a página “Sobre” e quero um orçamento de lavagem detalhada / estética automotiva em Curitiba. ',
        );
        $imgMuriloTrabalhando = asset('images/sobre/muriloLavandoCarro.png');
    @endphp

    <section class="md-page-hero py-12 sm:py-16" aria-labelledby="sobre-hero-titulo">
        <div class="md-page-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => 'Início', 'url' => route('home')],
                    ['label' => 'Sobre', 'url' => route('sobre')],
                ],
            ])

            <div class="mx-auto mt-8 max-w-3xl text-center lg:max-w-4xl" data-aos="fade-up">
                <p class="md-badge">
                    <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-md-gold"></span>
                    Estética automotiva Curitiba • lavagem detalhada de verdade
                </p>
                <h1 id="sobre-hero-titulo"
                    class="mt-6 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl lg:text-[2.65rem] lg:leading-tight">
                    Sobre Murilo Detail
                </h1>
                <p class="mt-5 text-base leading-relaxed text-md-text-secondary sm:text-lg">
                    Mais do que uma lavagem — cuidado real com cada detalhe do seu carro.
                </p>
            </div>
        </div>
    </section>

    <section class="md-section-alt" aria-labelledby="sobre-historia-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
                <div class="relative order-2 mx-auto w-full max-w-[280px] sm:max-w-[320px] lg:order-none lg:mx-0 lg:max-w-[360px] lg:justify-self-center"
                    data-aos="zoom-in" data-aos-duration="750">
                    <div class="pointer-events-none absolute -inset-3 rounded-3xl bg-md-gold-soft/70 blur-2xl"
                        aria-hidden="true"></div>
                    <figure class="md-hero-media relative">
                        <img src="{{ $imgMuriloTrabalhando }}" width="720" height="960"
                            alt="Murilo realizando estética automotiva na Murilo Detail"
                            class="relative z-0 aspect-[3/4] w-full object-cover object-top" />
                    </figure>
                </div>
                <div class="order-1 min-w-0 lg:order-none" data-aos="fade-up">
                    <h2 id="sobre-historia-titulo"
                        class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-md-text sm:text-3xl">
                        Quem está por trás do trabalho
                    </h2>
                    <p class="mt-3 text-sm font-medium uppercase tracking-wide text-md-gold-dark">
                        Murilo • mais de 5 anos com carros
                    </p>
                    <div class="mt-6 space-y-4 text-base leading-relaxed text-md-text-secondary">
                        <p>
                            Tudo começou como <span class="md-text-strong">hobby</span>: gosto de ver o carro limpo,
                            alinhado e com pintura viva — aquele capricho que a gente faz no fim de semana, passo a passo,
                            sem pressa.
                        </p>
                        <p>
                            Com o tempo, virou rotina cuidar não só do meu, mas de carros de amigos e conhecidos. Vi que
                            dava para unir <span class="md-text-strong">prazer com seriedade</span>: mesma atenção que
                            tenho com o próprio veículo, agora como serviço — <strong
                                class="font-semibold text-md-text">estética automotiva em Curitiba</strong> com foco em
                            <span class="md-text-strong">lavagem detalhada</span>, sem atalho.
                        </p>
                        <p>
                            Hoje estou <span class="md-text-strong">profissionalizando a operação</span>: processos mais
                            claros, produtos consistentes e um espaço pensado para o carro sair melhor do que entrou —
                            sempre com conversa direta, sem discurso enrolado.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="md-section" aria-labelledby="sobre-como-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                <h2 id="sobre-como-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-md-text sm:text-3xl">
                    Como eu trabalho
                </h2>
                <p class="mt-3 text-sm text-md-text-muted sm:text-base">
                    Transparência antes de promessa — você sabe com quem fala e como o serviço é feito.
                </p>
            </header>
            <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" role="list">
                <li
                    class="md-card md-card-hover p-5"
                    data-aos="fade-up" data-aos-delay="0">
                    <span class="md-icon-tile h-10 w-10">
                        <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Atendimento direto</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Quem combina o serviço sou eu. Sem terceirizar o cuidado — a conversa e a execução ficam com a
                        mesma pessoa.
                    </p>
                </li>
                <li
                    class="md-card md-card-hover p-5"
                    data-aos="fade-up" data-aos-delay="90">
                    <span class="md-icon-tile h-10 w-10">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Olho nos detalhes</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Cantos, vincos, plásticos e acabamentos entram no pacote do “capricho”, não são opcionais
                        esquecidos.
                    </p>
                </li>
                <li
                    class="md-card md-card-hover p-5"
                    data-aos="fade-up" data-aos-delay="180">
                    <span class="md-icon-tile h-10 w-10">
                        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Flexível no ritmo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Precisa de algo mais rápido para o dia a dia ou um passe mais profundo? Ajusto o nível conforme a
                        sua necessidade — com previsão honesta de tempo.
                    </p>
                </li>
                <li
                    class="md-card md-card-hover p-5"
                    data-aos="fade-up" data-aos-delay="270">
                    <span class="md-icon-tile h-10 w-10">
                        <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Preço justo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Cobrança alinhada ao trabalho real e tamanho do veículo — sem surpresa escondida na hora de
                        pagar.
                    </p>
                </li>
            </ul>
        </div>
    </section>

    <section class="md-section-alt" aria-labelledby="sobre-estrutura-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-14">
                <div class="min-w-0" data-aos="fade-up">
                    <h2 id="sobre-estrutura-titulo"
                        class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-md-text sm:text-3xl">
                        Onde o serviço acontece
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-md-text-secondary">
                        O atendimento é no <span class="md-text-strong">meu espaço</span>, pensado para você não precisar
                        improvisar calçada ou garagem apertada em casa.
                    </p>
                    <ul class="mt-8 flex flex-col gap-4" role="list">
                        <li class="flex gap-3">
                            <span class="md-icon-tile mt-0.5 h-8 w-8 shrink-0 rounded-lg"
                                aria-hidden="true"><i class="fa-solid fa-location-dot text-sm"></i></span>
                            <div>
                                <p class="font-medium text-md-text">Novo Mundo, Curitiba</p>
                                <p class="mt-0.5 text-sm text-md-text-muted">Endereço exato combinado no WhatsApp após o
                                    contato.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="md-icon-tile mt-0.5 h-8 w-8 shrink-0 rounded-lg"
                                aria-hidden="true"><i class="fa-solid fa-warehouse text-sm"></i></span>
                            <div>
                                <p class="font-medium text-md-text">Garagem coberta</p>
                                <p class="mt-0.5 text-sm text-md-text-muted">Proteção durante o trabalho e mais controle do
                                    resultado.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="md-icon-tile mt-0.5 h-8 w-8 shrink-0 rounded-lg"
                                aria-hidden="true"><i class="fa-solid fa-cloud-rain text-sm"></i></span>
                            <div>
                                <p class="font-medium text-md-text">Menos stress com clima</p>
                                <p class="mt-0.5 text-sm text-md-text-muted">Em dia de chuva, o carro não fica exposto no fim
                                    do serviço como em lava-rápido aberto.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div
                    class="md-card p-6 sm:p-8 lg:max-w-md lg:justify-self-end"
                    data-aos="fade-up" data-aos-delay="90">
                    <p class="text-xs font-semibold uppercase tracking-wide text-md-gold-dark">Resumo</p>
                    <p class="mt-3 text-sm leading-relaxed text-md-text-secondary">
                        <span class="md-text-strong">Espaço próprio</span> + <span class="md-text-strong">estrutura
                            coberta</span> = mais segurança para pintura e acabamentos, especialmente em lavagem detalhada
                        e etapas que pedem tempo.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="md-section"
        aria-labelledby="sobre-produtos-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                <h2 id="sobre-produtos-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-md-text sm:text-3xl">
                    Produtos que entram no seu carro
                </h2>
                <p class="mt-3 text-sm text-md-text-muted sm:text-base">
                    Trabalho com linha <span class="font-medium text-md-gold-dark">Vonixx</span> — referência para quem leva
                    estética automotiva a sério, com química adequada para cada superfície.
                </p>
            </header>
            <div class="mx-auto mt-10 max-w-3xl">
                <ul class="grid gap-3 sm:grid-cols-2" role="list">
                    @foreach ([
        ['Shampoos', 'Limpeza eficiente sem “agredir” a pintura quando usado corretamente.'],
        ['Ceras e proteção', 'Camada que ajuda no brilho e na defesa contra sujeira do dia a dia.'],
        ['Antibacterianos', 'Higienização com foco em odor e superfícies do habitáculo.'],
        ['Microfibras', 'Secagem e passadas com menos risco de micro-riscos por material inadequado.'],
        ['Revitalizadores', 'Plásticos internos e externos com aspecto mais uniforme e vivo.'],
    ] as [$nome, $desc])
                        <li
                            class="md-card flex gap-3 p-4 sm:items-start"
                            data-aos="fade-up" data-aos-delay="{{ min($loop->index * 70, 210) }}">
                            <i class="fa-solid fa-flask mt-0.5 shrink-0 text-sm text-md-gold-dark" aria-hidden="true"></i>
                            <div>
                                <p class="font-medium text-md-text">{{ $nome }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-md-text-muted">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 text-center text-xs text-md-text-muted sm:text-sm">
                    A combinação exata varia conforme o pacote — na conversa eu explico o que entra e por quê.
                </p>
            </div>
        </div>
    </section>

    <section class="md-section-alt" aria-labelledby="sobre-diferencial-titulo">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 id="sobre-diferencial-titulo" class="sr-only">Por que escolher o Murilo Detail</h2>
            <div class="md-card rounded-2xl border-md-gold/30 px-6 py-8 sm:px-8 sm:py-10" data-aos="fade-up">
                <p class="text-center font-[family-name:var(--font-display)] text-lg font-semibold text-md-text sm:text-xl">
                    Capricho, atenção e transparência
                </p>
                <p class="mx-auto mt-4 max-w-xl text-center text-sm leading-relaxed text-md-text-secondary sm:text-base">
                    Não prometo milagre em cinco minutos. Prometo <span class="md-text-strong">cuidado de verdade</span>,
                    produto certo para cada etapa e conversa clara sobre o que dá para melhorar no seu carro — dentro do
                    realismo.
                </p>
            </div>
        </div>
    </section>

    <section class="md-section"
        aria-labelledby="sobre-publico-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="text-center" data-aos="fade-up">
                <h2 id="sobre-publico-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-md-text sm:text-3xl">
                    Para quem é meu serviço
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-sm text-md-text-muted sm:text-base">
                    Se você se identifica com um desses perfis, provavelmente a gente combina.
                </p>
            </header>
            <ul class="mt-10 grid gap-5 md:grid-cols-3" role="list">
                <li class="md-card md-card-hover p-6 text-center" data-aos="fade-up" data-aos-delay="0">
                    <span class="md-icon-tile mx-auto h-12 w-12 rounded-full text-lg"
                        aria-hidden="true"><i class="fa-solid fa-car-side"></i></span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Rotina de carro limpo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Quer manter apresentável sem depender de “lava e some” que risca painel ou deixa marca na pintura.
                    </p>
                </li>
                <li class="md-card md-card-hover p-6 text-center" data-aos="fade-up" data-aos-delay="90">
                    <span class="md-icon-tile mx-auto h-12 w-12 rounded-full text-lg"
                        aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Mania de detalhe</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Se incomoda com vidro embaçado, retrovisor sujo ou interior com “aspecto cansado”.
                    </p>
                </li>
                <li class="md-card md-card-hover p-6 text-center" data-aos="fade-up" data-aos-delay="180">
                    <span class="md-icon-tile mx-auto h-12 w-12 rounded-full text-lg"
                        aria-hidden="true"><i class="fa-solid fa-calendar-check"></i></span>
                    <h3 class="mt-4 text-base font-semibold text-md-text">Praticidade com respeito</h3>
                    <p class="mt-2 text-sm leading-relaxed text-md-text-secondary">
                        Prefere combinar horário, levar o carro a um espaço preparado e receber explicação do que foi feito.
                    </p>
                </li>
            </ul>
        </div>
    </section>

    <section class="md-section-dark" aria-labelledby="sobre-cta-titulo">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
            <h2 id="sobre-cta-titulo" class="sr-only">Contato</h2>
            <p class="font-[family-name:var(--font-display)] text-xl font-bold text-white sm:text-2xl" data-aos="fade-up">
                Quer deixar seu carro com aparência de novo?
            </p>
            <p class="mt-3 text-sm text-md-text-on-dark-muted sm:text-base" data-aos="fade-up" data-aos-delay="90">
                Me chama no WhatsApp — falo de valores, tempo e o melhor pacote para o seu caso.
            </p>
            <a href="{{ $waUrl }}"
                class="md-btn-whatsapp mt-8 w-full rounded-2xl px-8 py-4 text-base sm:w-auto sm:min-w-[17rem]"
                aria-label="Chamar no WhatsApp para orçamento">
                <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                Chamar no WhatsApp
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>
@endsection
