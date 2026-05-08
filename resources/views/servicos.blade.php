@extends('layouts.site')

@section('title', 'Serviços de estética automotiva e lavagem detalhada em Curitiba | Murilo Detail')
@section('meta_description',
    'Pacotes de estética automotiva em Curitiba: Pacote Essencial, Pacote Completo e Pacote Premium, com valores para sedã e SUV/caminhonete. Agende pelo WhatsApp.')

@section('content')
    {{-- Hero: identidade clara premium (consistente com a home) --}}
    <section class="relative scroll-mt-28 border-b border-zinc-900/10 bg-gradient-to-b from-[#F6F2ED] via-[#FDFBF7] to-[#F6F2ED] py-16 sm:py-20"
        aria-labelledby="servicos-pagina-titulo">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(900px_600px_at_20%_20%,rgba(199,176,138,0.18),transparent_55%),radial-gradient(900px_700px_at_85%_15%,rgba(24,24,27,0.06),transparent_60%)]"
            aria-hidden="true"></div>
        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6" data-aos="fade-up">
            <h1 id="servicos-pagina-titulo"
                class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl lg:text-[2.5rem] lg:leading-tight">
                Serviços de estética automotiva
            </h1>
            <p class="mt-5 text-base leading-relaxed text-zinc-700 sm:text-lg">
                Escolha o melhor cuidado para o seu carro em <span class="text-zinc-950">Curitiba</span> — da manutenção
                rápida à <span class="font-medium text-zinc-950">lavagem detalhada</span> com acabamento profissional.
            </p>
            <p class="mx-auto mt-4 max-w-xl text-sm text-zinc-600">
                Referência de valores, serviço no meu espaço e conversa direta no WhatsApp.
            </p>
            <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-zinc-600">
                Os valores apresentados são base e podem variar de acordo com o estado do veículo, tamanho e nível de
                detalhamento necessário.
            </p>
        </div>
    </section>

    @php
        $waBase = 'https://wa.me/5541999999999?text=';
        // imagens: Unsplash (mesmo padrão da landing) — reforçam escaneabilidade sem alterar copy
        $servicosPagina = [
            [
                'id' => 'pacote-essencial',
                'nome' => 'Pacote Essencial',
                'destaque' => false,
                'imagem' =>
                    'https://images.unsplash.com/photo-1520340356584-f9917d1eea6f?auto=format&fit=crop&w=960&h=640&q=80',
                'resumo' =>
                    'Manutenção completa para o dia a dia, com externa bem feita + interior básico e finalização com cera líquida.',
                'precos' => [
                    ['label' => 'Carros pequenos/sedã', 'valor' => 100],
                    ['label' => 'SUV/caminhonete', 'valor' => 130],
                ],
                'inclui' => [
                    'Pré-lavagem',
                    'Aplicação de snow foam',
                    'Lavagem externa completa',
                    'Limpeza de rodas e pneus',
                    'Aspiração interna',
                    'Limpeza básica de painel e console',
                    'Limpeza dos vidros',
                    'Aplicação de cera líquida',
                    'Pretinho nos pneus',
                    'Aromatização leve',
                ],
                'para_quem' => 'Manutenção e limpeza geral do dia a dia.',
                'tempo' => 'A combinar',
                'wa_msg' => 'Oi! Quero agendar o Pacote Essencial. Meu carro: ____. (Sedã ou SUV?)',
            ],
            [
                'id' => 'pacote-completo',
                'nome' => 'Pacote Completo',
                'destaque' => true,
                'imagem' =>
                    'https://images.unsplash.com/photo-1502877338535-766e1452684a?auto=format&fit=crop&w=960&h=640&q=80',
                'resumo' =>
                    'Para quem quer o carro visualmente renovado: mais detalhamento interno, mais capricho e acabamento.',
                'precos' => [
                    ['label' => 'Carros pequenos/sedã', 'valor' => 150],
                    ['label' => 'SUV/caminhonete', 'valor' => 190],
                ],
                'inclui' => [
                    'Tudo do Pacote Essencial',
                    'Limpeza detalhada interna',
                    'Limpeza de portas e laterais',
                    'Limpeza detalhada de painel, volante e console',
                    'Limpeza de saídas de ar',
                    'Limpeza mais detalhada de cantos',
                    'Acabamento interno',
                    'Atenção extra em detalhes e acabamento',
                ],
                'para_quem' => 'Quem quer o carro visualmente renovado e mais detalhado.',
                'tempo' => 'A combinar',
                'wa_msg' => 'Oi! Quero agendar o Pacote Completo. Meu carro: ____. (Sedã ou SUV?)',
            ],
            [
                'id' => 'pacote-premium',
                'nome' => 'Pacote Premium',
                'destaque' => false,
                'imagem' =>
                    'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=960&h=640&q=80',
                'resumo' =>
                    'Mais tempo de serviço e foco total em acabamento: pintura mais “lisinha”, frestas/emblemas e finalização premium.',
                'precos' => [
                    ['label' => 'Carros pequenos/sedã', 'valor' => 220],
                    ['label' => 'SUV/caminhonete', 'valor' => 290],
                ],
                'inclui' => [
                    'Tudo do Pacote Completo',
                    'Descontaminação leve da pintura',
                    'Limpeza profunda de emblemas, frestas e áreas difíceis',
                    'Limpeza mais refinada das rodas',
                    'Tratamento mais completo dos pneus e plásticos',
                    'Finalização premium com foco em acabamento',
                    'Maior tempo dedicado ao detalhamento do veículo',
                ],
                'para_quem' => 'Veículos mais sujos ou clientes que querem acabamento acima da média.',
                'tempo' => 'A combinar',
                'wa_msg' => 'Oi! Quero agendar o Pacote Premium. Meu carro: ____. (Sedã ou SUV?)',
            ],
        ];
    @endphp

    {{--
        Grid 2 colunas no desktop: reduz altura da página e força síntese visual.
        Cada article com h-full; corpo flex-1 + texto agrupado + CTA com mt-auto alinha a base na linha.
    --}}
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16 lg:max-w-7xl lg:py-20">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-10">
            @foreach ($servicosPagina as $s)
                @php
                    // Alternância 1/3 base vs 2/4 destaque leve — quebra monotonia sem poluir
                    $faixaDestaque = $loop->index % 2 === 1;
                @endphp
                {{-- h-full: card estica na linha da grid; corpo em coluna + mt-auto no CTA alinha a base --}}
                <article id="{{ $s['id'] }}" @class([
                    'group flex h-full flex-col overflow-hidden rounded-2xl border bg-white/70 transition duration-300 ease-out',
                    'scroll-mt-28',
                    'hover:-translate-y-1 hover:shadow-xl hover:shadow-black/50',
                    'border-zinc-900/10' => !$faixaDestaque,
                    'border-[#C7B08A]/40 bg-[linear-gradient(135deg,rgba(199,176,138,0.18),rgba(255,255,255,0.75),rgba(255,255,255,0.75))] shadow-lg shadow-black/[0.08] ring-1 ring-[#C7B08A]/20' =>
                        $faixaDestaque,
                ]) data-aos="fade-up" data-aos-delay="{{ min($loop->index * 90, 270) }}">
                    {{-- Mídia no topo: âncora visual + overlay para legibilidade se houver texto sobre foto --}}
                    <div class="relative h-48 shrink-0 overflow-hidden sm:h-56">
                        <img src="{{ $s['imagem'] }}" alt="{{ $s['nome'] }}" loading="lazy" decoding="async"
                            class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-[1.04]"
                            width="960" height="640" />
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-black/10"
                            aria-hidden="true"></div>
                    </div>

                    {{-- gap-4: respiro mínimo entre bloco de texto e CTA quando mt-auto empurra o botão --}}
                    <div class="flex min-h-0 flex-1 flex-col gap-4 p-6 sm:p-7">
                        {{-- Bloco 1: só texto — o CTA fica irmão com mt-auto no bloco 2 --}}
                        <div class="min-w-0">
                            {{-- Título + preço próximos: escaneio em F --}}
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-baseline sm:justify-between sm:gap-4">
                                <h2
                                    class="font-[family-name:var(--font-display)] text-xl font-bold tracking-tight text-zinc-950 sm:text-2xl">
                                    {{ $s['nome'] }}</h2>
                                <div class="shrink-0">
                                    <dl class="text-left sm:text-right">
                                        @foreach ($s['precos'] as $p)
                                            <div class="leading-tight">
                                                <dt class="text-[0.7rem] font-semibold uppercase tracking-wide text-zinc-500">
                                                    {{ $p['label'] }}
                                                </dt>
                                                <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-zinc-950 sm:text-3xl">
                                                    R$&nbsp;{{ $p['valor'] }}
                                                </dd>
                                            </div>
                                            @if (!$loop->last)
                                                <div class="my-3 h-px w-full bg-zinc-900/10"></div>
                                            @endif
                                        @endforeach
                                    </dl>
                                </div>
                            </div>

                            @if ($s['destaque'])
                                <p
                                    class="mt-3 inline-flex w-fit max-w-full rounded-full border border-[#C7B08A]/45 bg-[#C7B08A]/14 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-zinc-900">
                                    Mais equilíbrio entre resultado e investimento</p>
                            @endif

                            {{-- Resumo = parágrafo único do array (copy intacto); hierarquia por tipografia --}}
                            <p class="mt-4 text-sm leading-relaxed text-zinc-700 sm:text-base">{{ $s['resumo'] }}</p>

                            <div class="mt-5">
                                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-600">O que inclui</p>
                                <ul class="mt-3 flex flex-col gap-2 text-sm text-zinc-700" role="list">
                                    @foreach ($s['inclui'] as $item)
                                        <li class="flex gap-2.5">
                                            <i class="fa-solid fa-check mt-0.5 shrink-0 text-xs text-[#8f7a55]"
                                                aria-hidden="true"></i>
                                            <span>{{ $item }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-6 grid gap-4 border-t border-zinc-900/10 pt-5 sm:grid-cols-2">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-zinc-600">Para quem é</p>
                                    <p class="mt-1.5 text-sm leading-relaxed text-zinc-700">{{ $s['para_quem'] }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-zinc-600">Tempo médio</p>
                                    <p class="mt-1.5 text-sm font-medium text-zinc-950">{{ $s['tempo'] }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Bloco 2: CTA colado na base do card (margin-top: auto) --}}
                        <a href="{{ $waBase }}{{ rawurlencode($s['wa_msg']) }}"
                            target="_blank" rel="noopener noreferrer"
                            class="mt-auto inline-flex min-h-[2.75rem] w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] px-5 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                            <i class="fa-brands fa-whatsapp text-lg text-white" aria-hidden="true"></i>
                            Agendar no WhatsApp
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

    {{--
        Bloco de fechamento único: menos seções repetitivas = sensação de página mais curta.
        Copy preservada; apenas estrutura em card único com ritmo vertical claro.
    --}}
    <section class="border-t border-zinc-900/10 bg-[#FBF8F3] py-14 sm:py-16" aria-labelledby="servicos-dif-titulo">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
            {{--
                Padding generoso (principalmente horizontal): evita texto colado na borda do card.
                Dois wrappers: borda/arredondado no pai; padding só no filho — margem interna sempre respeitada.
            --}}
            <div class="overflow-hidden rounded-2xl border border-zinc-900/10 bg-white/70">
                {{-- p-8 + space-y-6: mais respiro e ritmo vertical — leading-relaxed na leitura longa --}}
                <div class="space-y-6 p-8 sm:p-10 md:p-12 lg:px-14 lg:py-12" data-aos="fade-up">
                    <h2 id="servicos-dif-titulo"
                        class="font-[family-name:var(--font-display)] text-xl font-bold text-zinc-950 sm:text-2xl">Por que no
                        meu espaço</h2>
                    <div class="space-y-6 text-sm text-zinc-700 sm:text-base">
                        <p class="leading-relaxed">
                            O atendimento é feito no <span class="font-medium text-zinc-950">meu espaço</span>, no bairro <span
                                class="text-zinc-950">Novo Mundo</span>, em Curitiba — com <span
                                class="text-zinc-950">garagem coberta</span>, o que ajuda na qualidade do serviço e protege o
                            carro ao final (inclusive se o tempo fechar).
                        </p>
                        <p class="leading-relaxed">
                            Dependendo da <span class="text-zinc-950">localização</span>, também há opção de <span
                                class="text-zinc-950">buscar e entregar o veículo</span>. Em algumas regiões isso entra sem
                            custo; para trechos maiores, combinamos só o deslocamento (ida e volta), com transparência no
                            WhatsApp.
                        </p>
                    </div>

                    <div class="border-t border-zinc-900/10 pt-6">
                        <h3 id="servicos-prod-titulo" class="sr-only">Produtos utilizados</h3>
                        <p class="text-sm leading-relaxed text-zinc-700 sm:text-base">
                            Utilizo produtos de qualidade como <strong class="font-semibold text-zinc-950">Vonixx</strong> —
                            shampoos,
                            <span class="text-zinc-950">proteção com cera</span>, antibacterianos, <span
                                class="text-zinc-950">microfibra</span> e revitalizadores — escolhidos conforme a necessidade
                            de cada etapa.
                        </p>
                    </div>

                    {{-- mt-8 + divisória leve: CTA separado do corpo textual --}}
                    <div class="mt-8 border-t border-zinc-900/10 pt-8 text-center">
                        <p class="text-lg font-medium leading-relaxed text-zinc-950 sm:text-xl">Quer agendar um serviço para o seu carro?</p>
                        <p class="mx-auto mt-3 max-w-md text-sm text-zinc-600">Orçamento final confirmado pelo WhatsApp</p>
                        <a href="{{ $waBase }}{{ rawurlencode('Oi! Quero agendar um serviço. Meu bairro: ____. Carro: ____. Qual pacote me recomenda?') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="mt-8 inline-flex w-full min-h-[3.25rem] items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 text-base font-semibold text-white shadow-[0_18px_45px_-28px_rgba(0,0,0,0.28)] transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white sm:w-auto">
                            <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                            Chamar no WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
