@extends('layouts.site')

@section('title', 'Sobre Murilo Detail | Estética automotiva e lavagem detalhada em Curitiba')
@section('meta_description',
    'Conheça o Murilo Detail: mais de 5 anos com carros, estética automotiva em Curitiba, lavagem detalhada no Novo Mundo com Vonixx, atendimento direto e estrutura coberta. Chame no WhatsApp.')

@section('content')
    @php
        $waUrl =
            'https://wa.me/5541999999999?text=Oi%21%20Conheci%20a%20p%C3%A1gina%20%E2%80%9CSobre%E2%80%9D%20e%20quero%20um%20or%C3%A7amento%20de%20lavagem%20detalhada%20%2F%20est%C3%A9tica%20automotiva%20em%20Curitiba.%20';
        $imgMuriloTrabalhando =
            'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?auto=format&fit=crop&w=1200&h=900&q=80';
    @endphp

    {{-- Hero da página: identidade + keywords naturais (estética automotiva Curitiba, lavagem detalhada) --}}
    <section class="relative scroll-mt-28 overflow-hidden border-b border-zinc-900/10 bg-gradient-to-b from-[#F6F2ED] via-[#FDFBF7] to-[#F6F2ED] py-14 sm:py-20"
        aria-labelledby="sobre-hero-titulo">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(900px_600px_at_20%_20%,rgba(199,176,138,0.18),transparent_55%),radial-gradient(900px_700px_at_85%_15%,rgba(24,24,27,0.06),transparent_60%)]"
            aria-hidden="true"></div>
        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6 lg:max-w-4xl" data-aos="fade-up">
            <p
                class="inline-flex items-center gap-2 rounded-full border border-zinc-900/10 bg-white/70 px-3.5 py-1.5 text-xs font-medium tracking-wide text-zinc-800">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#C7B08A]"></span>
                Estética automotiva Curitiba • lavagem detalhada de verdade
            </p>
            <h1 id="sobre-hero-titulo"
                class="mt-6 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl lg:text-[2.65rem] lg:leading-tight">
                Sobre Murilo Detail
            </h1>
            <p class="mt-5 text-base leading-relaxed text-zinc-700 sm:text-lg">
                Mais do que uma lavagem — cuidado real com cada detalhe do seu carro.
            </p>
        </div>
    </section>

    {{-- História + perfil profissional: layout editorial (imagem | texto) --}}
    <section class="scroll-mt-28 border-t border-zinc-900/10 bg-[#FBF8F3] py-14 sm:py-20 lg:py-24"
        aria-labelledby="sobre-historia-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
                <div class="relative order-2 lg:order-none" data-aos="zoom-in" data-aos-duration="750">
                    <div class="pointer-events-none absolute -inset-3 rounded-3xl bg-[#C7B08A]/[0.22] blur-2xl"
                        aria-hidden="true"></div>
                    <figure
                        class="relative overflow-hidden rounded-3xl border border-zinc-900/10 bg-zinc-950 shadow-[0_30px_85px_-55px_rgba(0,0,0,0.85)]">
                        <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-black/60 via-transparent to-black/25"
                            aria-hidden="true"></div>
                        <img src="{{ $imgMuriloTrabalhando }}" width="1200" height="900"
                            alt="Ambiente de cuidado automotivo e atenção aos detalhes na pintura — substitua por foto do Murilo no trabalho"
                            class="relative z-0 aspect-[4/3] w-full object-cover object-center sm:aspect-[3/2] lg:aspect-[4/3]" />
                        <figcaption class="relative z-20 border-t border-white/10 bg-black/55 px-4 py-3 text-xs text-white/60 sm:px-5">
                            Troque por foto real sua no espaço — reforça confiança e mostra o cuidado no serviço.
                        </figcaption>
                    </figure>
                </div>
                <div class="order-1 min-w-0 lg:order-none" data-aos="fade-up">
                    <h2 id="sobre-historia-titulo"
                        class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">
                        Quem está por trás do trabalho
                    </h2>
                    <p class="mt-3 text-sm font-medium uppercase tracking-wide text-[#8f7a55]">
                        Murilo • mais de 5 anos com carros
                    </p>
                    <div class="mt-6 space-y-4 text-base leading-relaxed text-zinc-700">
                        <p>
                            Tudo começou como <span class="text-zinc-950">hobby</span>: gosto de ver o carro limpo,
                            alinhado e com pintura viva — aquele capricho que a gente faz no fim de semana, passo a passo,
                            sem pressa.
                        </p>
                        <p>
                            Com o tempo, virou rotina cuidar não só do meu, mas de carros de amigos e conhecidos. Vi que
                            dava para unir <span class="text-zinc-950">prazer com seriedade</span>: mesma atenção que
                            tenho com o próprio veículo, agora como serviço — <strong
                                class="font-semibold text-zinc-950">estética automotiva em Curitiba</strong> com foco em
                            <span class="text-zinc-950">lavagem detalhada</span>, sem atalho.
                        </p>
                        <p>
                            Hoje estou <span class="text-zinc-950">profissionalizando a operação</span>: processos mais
                            claros, produtos consistentes e um espaço pensado para o carro sair melhor do que entrou —
                            sempre com conversa direta, sem discurso enrolado.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Como eu trabalho: pilares em cards escaneáveis --}}
    <section class="border-t border-zinc-900/10 bg-[#F6F2ED] py-14 sm:py-20 lg:py-24"
        aria-labelledby="sobre-como-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                <h2 id="sobre-como-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">
                    Como eu trabalho
                </h2>
                <p class="mt-3 text-sm text-zinc-600 sm:text-base">
                    Transparência antes de promessa — você sabe com quem fala e como o serviço é feito.
                </p>
            </header>
            <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" role="list">
                <li
                    class="rounded-2xl border border-zinc-900/10 bg-white/70 p-5 backdrop-blur-sm transition hover:border-zinc-900/15"
                    data-aos="fade-up" data-aos-delay="0">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]">
                        <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Atendimento direto</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Quem combina o serviço sou eu. Sem terceirizar o cuidado — a conversa e a execução ficam com a
                        mesma pessoa.
                    </p>
                </li>
                <li
                    class="rounded-2xl border border-zinc-900/10 bg-white/70 p-5 backdrop-blur-sm transition hover:border-zinc-900/15"
                    data-aos="fade-up" data-aos-delay="90">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]">
                        <i class="fa-solid fa-eye" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Olho nos detalhes</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Cantos, vincos, plásticos e acabamentos entram no pacote do “capricho”, não são opcionais
                        esquecidos.
                    </p>
                </li>
                <li
                    class="rounded-2xl border border-zinc-900/10 bg-white/70 p-5 backdrop-blur-sm transition hover:border-zinc-900/15"
                    data-aos="fade-up" data-aos-delay="180">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]">
                        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Flexível no ritmo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Precisa de algo mais rápido para o dia a dia ou um passe mais profundo? Ajusto o nível conforme a
                        sua necessidade — com previsão honesta de tempo.
                    </p>
                </li>
                <li
                    class="rounded-2xl border border-zinc-900/10 bg-white/70 p-5 backdrop-blur-sm transition hover:border-zinc-900/15"
                    data-aos="fade-up" data-aos-delay="270">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]">
                        <i class="fa-solid fa-scale-balanced" aria-hidden="true"></i>
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Preço justo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Cobrança alinhada ao trabalho real e tamanho do veículo — sem surpresa escondida na hora de
                        pagar.
                    </p>
                </li>
            </ul>
        </div>
    </section>

    {{-- Estrutura física: local, bairro, cobertura --}}
    <section class="border-t border-zinc-900/10 bg-[#FBF8F3] py-14 sm:py-20 lg:py-24" aria-labelledby="sobre-estrutura-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center lg:gap-14">
                <div class="min-w-0" data-aos="fade-up">
                    <h2 id="sobre-estrutura-titulo"
                        class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">
                        Onde o serviço acontece
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-zinc-700">
                        O atendimento é no <span class="text-zinc-950">meu espaço</span>, pensado para você não precisar
                        improvisar calçada ou garagem apertada em casa.
                    </p>
                    <ul class="mt-8 flex flex-col gap-4" role="list">
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#C7B08A]/18 text-[#8f7a55]"
                                aria-hidden="true"><i class="fa-solid fa-location-dot text-sm"></i></span>
                            <div>
                                <p class="font-medium text-zinc-950">Novo Mundo, Curitiba</p>
                                <p class="mt-0.5 text-sm text-zinc-600">Endereço exato combinado no WhatsApp após o
                                    contato.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#C7B08A]/18 text-[#8f7a55]"
                                aria-hidden="true"><i class="fa-solid fa-warehouse text-sm"></i></span>
                            <div>
                                <p class="font-medium text-zinc-950">Garagem coberta</p>
                                <p class="mt-0.5 text-sm text-zinc-600">Proteção durante o trabalho e mais controle do
                                    resultado.</p>
                            </div>
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#C7B08A]/18 text-[#8f7a55]"
                                aria-hidden="true"><i class="fa-solid fa-cloud-rain text-sm"></i></span>
                            <div>
                                <p class="font-medium text-zinc-950">Menos stress com clima</p>
                                <p class="mt-0.5 text-sm text-zinc-600">Em dia de chuva, o carro não fica exposto no fim
                                    do serviço como em lava-rápido aberto.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div
                    class="rounded-2xl border border-zinc-900/10 bg-white/70 p-6 sm:p-8 backdrop-blur-sm lg:max-w-md lg:justify-self-end"
                    data-aos="fade-up" data-aos-delay="90">
                    <p class="text-xs font-semibold uppercase tracking-wide text-[#8f7a55]">Resumo</p>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-700">
                        <span class="text-zinc-950">Espaço próprio</span> + <span class="text-zinc-950">estrutura
                            coberta</span> = mais segurança para pintura e acabamentos, especialmente em lavagem detalhada
                        e etapas que pedem tempo.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Produtos: marca Vonixx + itens usados --}}
    <section class="border-t border-zinc-900/10 bg-[#F6F2ED] py-14 sm:py-20 lg:py-24"
        aria-labelledby="sobre-produtos-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                <h2 id="sobre-produtos-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">
                    Produtos que entram no seu carro
                </h2>
                <p class="mt-3 text-sm text-zinc-600 sm:text-base">
                    Trabalho com linha <span class="font-medium text-[#8f7a55]">Vonixx</span> — referência para quem leva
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
                            class="flex gap-3 rounded-xl border border-zinc-900/10 bg-white/70 p-4 backdrop-blur-sm sm:items-start"
                            data-aos="fade-up" data-aos-delay="{{ min($loop->index * 70, 210) }}">
                            <i class="fa-solid fa-flask mt-0.5 shrink-0 text-sm text-[#8f7a55]" aria-hidden="true"></i>
                            <div>
                                <p class="font-medium text-zinc-950">{{ $nome }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-zinc-600">{{ $desc }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 text-center text-xs text-zinc-500 sm:text-sm">
                    A combinação exata varia conforme o pacote — na conversa eu explico o que entra e por quê.
                </p>
            </div>
        </div>
    </section>

    {{-- Diferencial: curto e direto --}}
    <section class="border-t border-zinc-900/10 bg-[#FBF8F3] py-12 sm:py-16" aria-labelledby="sobre-diferencial-titulo">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <h2 id="sobre-diferencial-titulo" class="sr-only">Por que escolher o Murilo Detail</h2>
            <div
                class="rounded-2xl border border-[#C7B08A]/35 bg-gradient-to-br from-[#C7B08A]/[0.18] to-transparent px-6 py-8 sm:px-8 sm:py-10"
                data-aos="fade-up">
                <p class="text-center font-[family-name:var(--font-display)] text-lg font-semibold text-zinc-950 sm:text-xl">
                    Capricho, atenção e transparência
                </p>
                <p class="mx-auto mt-4 max-w-xl text-center text-sm leading-relaxed text-zinc-700 sm:text-base">
                    Não prometo milagre em cinco minutos. Prometo <span class="text-zinc-950">cuidado de verdade</span>,
                    produto certo para cada etapa e conversa clara sobre o que dá para melhorar no seu carro — dentro do
                    realismo.
                </p>
            </div>
        </div>
    </section>

    {{-- Público-alvo: três perfis --}}
    <section class="border-t border-zinc-900/10 bg-[#F6F2ED] py-14 sm:py-20"
        aria-labelledby="sobre-publico-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="text-center" data-aos="fade-up">
                <h2 id="sobre-publico-titulo"
                    class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950 sm:text-3xl">
                    Para quem é meu serviço
                </h2>
                <p class="mx-auto mt-3 max-w-lg text-sm text-zinc-600 sm:text-base">
                    Se você se identifica com um desses perfis, provavelmente a gente combina.
                </p>
            </header>
            <ul class="mt-10 grid gap-5 md:grid-cols-3" role="list">
                <li class="rounded-2xl border border-zinc-900/10 bg-white/70 p-6 text-center backdrop-blur-sm" data-aos="fade-up" data-aos-delay="0">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#C7B08A]/18 text-[#8f7a55]"
                        aria-hidden="true"><i class="fa-solid fa-car-side"></i></span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Rotina de carro limpo</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Quer manter apresentável sem depender de “lava e some” que risca painel ou deixa marca na pintura.
                    </p>
                </li>
                <li class="rounded-2xl border border-zinc-900/10 bg-white/70 p-6 text-center backdrop-blur-sm" data-aos="fade-up" data-aos-delay="90">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#C7B08A]/18 text-[#8f7a55]"
                        aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Mania de detalhe</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Se incomoda com vidro embaçado, retrovisor sujo ou interior com “aspecto cansado”.
                    </p>
                </li>
                <li class="rounded-2xl border border-zinc-900/10 bg-white/70 p-6 text-center backdrop-blur-sm" data-aos="fade-up" data-aos-delay="180">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#C7B08A]/18 text-[#8f7a55]"
                        aria-hidden="true"><i class="fa-solid fa-calendar-check"></i></span>
                    <h3 class="mt-4 text-base font-semibold text-zinc-950">Praticidade com respeito</h3>
                    <p class="mt-2 text-sm leading-relaxed text-zinc-700">
                        Prefere combinar horário, levar o carro a um espaço preparado e receber explicação do que foi feito.
                    </p>
                </li>
            </ul>
        </div>
    </section>

    {{-- CTA final: conversão WhatsApp --}}
    <section class="border-t border-zinc-900/10 bg-[#FBF8F3] py-14 sm:py-20" aria-labelledby="sobre-cta-titulo">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
            <h2 id="sobre-cta-titulo" class="sr-only">Contato</h2>
            <p class="font-[family-name:var(--font-display)] text-xl font-bold text-zinc-950 sm:text-2xl" data-aos="fade-up">
                Quer deixar seu carro com aparência de novo?
            </p>
            <p class="mt-3 text-sm text-zinc-600 sm:text-base" data-aos="fade-up" data-aos-delay="90">
                Me chama no WhatsApp — falo de valores, tempo e o melhor pacote para o seu caso.
            </p>
            <a href="{{ $waUrl }}"
                class="mt-8 inline-flex min-h-[3.25rem] w-full items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 text-base font-semibold text-white shadow-[0_18px_45px_-28px_rgba(0,0,0,0.28)] transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white sm:w-auto sm:min-w-[17rem]"
                aria-label="Chamar no WhatsApp para orçamento">
                <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                Chamar no WhatsApp
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </section>
@endsection
