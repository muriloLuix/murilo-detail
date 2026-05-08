@extends('layouts.site')

@section('title', 'Estética automotiva em Curitiba | Lavagem detalhada em local próprio — Murilo Detail')
@section('meta_description',
    'Estética automotiva em Curitiba: lavagem detalhada, cera e higienização no meu espaço, com estrutura adequada. Atendimento direto. Chame no WhatsApp e peça um orçamento rápido.')

@section('content')
        @php
            $waBase = 'https://wa.me/5541999999999?text=';
            $waHero = 'Oi! Quero orçar uma lavagem detalhada em Curitiba. Meu bairro: ____. Carro: ____.';
            $waServicoRecomendacao = 'Oi! Quero agendar um serviço. Meu bairro: ____. Carro: ____. Qual pacote me recomenda?';

            // Hero: use uma foto real aqui (WebP/AVIF ideal). Mantive placeholder leve para não “quebrar” layout.
            $heroImg =
                'data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20width=%271600%27%20height=%271100%27%20viewBox=%270%200%201600%201100%27%3E%3Cdefs%3E%3CradialGradient%20id=%27r%27%20cx=%2775%25%27%20cy=%2720%25%27%20r=%2785%25%27%3E%3Cstop%20offset=%270%25%27%20stop-color=%27%2326262b%27%20stop-opacity=%270.85%27/%3E%3Cstop%20offset=%2755%25%27%20stop-color=%27%23121214%27%20stop-opacity=%270.95%27/%3E%3Cstop%20offset=%27100%25%27%20stop-color=%27%230a0a0b%27/%3E%3C/radialGradient%3E%3ClinearGradient%20id=%27l%27%20x1=%270%27%20y1=%270%27%20x2=%271%27%20y2=%271%27%3E%3Cstop%20offset=%270%25%27%20stop-color=%27%23c7b08a%27%20stop-opacity=%270.18%27/%3E%3Cstop%20offset=%27100%25%27%20stop-color=%27%23ffffff%27%20stop-opacity=%270%27/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect%20width=%271600%27%20height=%271100%27%20fill=%27url(%23r)%27/%3E%3Cpath%20d=%27M190%20720c120-220%20340-350%20660-390%20330-41%20610%2090%20760%20330%27%20fill=%27none%27%20stroke=%27url(%23l)%27%20stroke-width=%2712%27%20stroke-linecap=%27round%27/%3E%3Cpath%20d=%27M330%20790h980%27%20fill=%27none%27%20stroke=%27%23ffffff%27%20stroke-opacity=%270.12%27%20stroke-width=%278%27%20stroke-linecap=%27round%27/%3E%3Ctext%20x=%2770%27%20y=%27110%27%20fill=%27%23ffffff%27%20fill-opacity=%270.45%27%20font-family=%27Montserrat,Arial%27%20font-size=%2732%27%3EFoto%20real%20aqui%20(brilho%20/%20acabamento)%3C/text%3E%3C/svg%3E';
        @endphp

        {{-- HERO (identidade premium clara + composição em camadas; sem “template left+right”) --}}
        <section id="inicio" class="relative scroll-mt-28 overflow-hidden">
            {{-- Base clara + textura suave (sem glow agressivo) --}}
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#F6F2ED] via-[#FDFBF7] to-[#F6F2ED]"
                aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(900px_600px_at_20%_20%,rgba(199,176,138,0.18),transparent_55%),radial-gradient(900px_700px_at_85%_15%,rgba(24,24,27,0.06),transparent_60%)]"
                aria-hidden="true"></div>

            <div class="relative mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:px-8 lg:py-16">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-start lg:gap-10">
                    {{-- Bloco editorial (texto) --}}
                    <div class="lg:col-span-6 lg:pt-8">
                        <p data-aos="fade-up"
                            class="inline-flex items-center gap-2 rounded-full border border-zinc-900/10 bg-white/70 px-3.5 py-1.5 text-xs font-medium tracking-wide text-zinc-800">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-[#C7B08A]"></span>
                            Serviço em local próprio • Curitiba e região
                        </p>

                        <h1 data-aos="fade-up" data-aos-delay="90"
                            class="mt-6 font-[family-name:var(--font-display)] text-4xl leading-[1.05] tracking-tight text-zinc-950 sm:text-5xl lg:text-[3.25rem]">
                            Seu carro limpo, protegido e com aparência de novo em Curitiba
                        </h1>

                        <p data-aos="fade-up" data-aos-delay="180"
                            class="mt-5 max-w-xl text-base leading-relaxed text-zinc-700 sm:text-lg">
                            Atendimento no meu espaço, com estrutura adequada para um serviço detalhado e seguro para o seu
                            carro. Cuidado nos detalhes, produtos profissionais e conversa direta — padrão de estética
                            automotiva e <span class="font-medium text-zinc-900">lavagem detalhada</span> de verdade.
                        </p>

                        <div id="contato" class="scroll-mt-28 mt-9" data-aos="fade-up" data-aos-delay="270">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <a href="{{ $waBase }}{{ rawurlencode($waHero) }}"
                                    target="_blank" rel="noopener noreferrer"
                                    class="inline-flex min-h-[3.25rem] w-full items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 text-base font-semibold text-white shadow-[0_18px_45px_-28px_rgba(0,0,0,0.35)] transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] sm:w-auto sm:min-w-[18rem]"
                                    aria-label="Chamar no WhatsApp para orçamento">
                                    <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                                    Chamar no WhatsApp
                                    <span aria-hidden="true">→</span>
                                </a>

                                <div class="grid gap-1">
                                    <p class="text-sm font-medium text-zinc-900">Resposta rápida • Sem compromisso</p>
                                    <p class="text-xs text-zinc-600">Orçamento direto no WhatsApp</p>
                                </div>
                            </div>

                            {{-- Micro “credenciais” (não-cards; formato linha para não parecer template) --}}
                            <dl class="mt-8 grid gap-4 border-t border-zinc-900/10 pt-6 sm:grid-cols-3">
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                        aria-hidden="true"><i class="fa-solid fa-car text-sm"></i></span>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-600">Volume</dt>
                                        <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-zinc-950">
                                            <span data-counter="14">0</span><span class="text-[#8f7a55]" aria-hidden="true">+</span>
                                        </dd>
                                        <p class="mt-0.5 text-sm text-zinc-600">Carros lavados</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                        aria-hidden="true"><i class="fa-solid fa-location-dot text-sm"></i></span>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-600">Região</dt>
                                        <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-zinc-950">
                                            <span data-counter="20">0</span><span class="text-[#8f7a55]" aria-hidden="true">+</span>
                                        </dd>
                                        <p class="mt-0.5 text-sm text-zinc-600">Clientes atendidos</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-9 w-9 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                        aria-hidden="true"><i class="fa-solid fa-circle-check text-sm"></i></span>
                                    <div>
                                        <dt class="text-xs font-semibold uppercase tracking-wide text-zinc-600">Confiança</dt>
                                        <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-zinc-950">
                                            <span data-counter="100">0</span><span class="text-[#8f7a55]" aria-hidden="true">%</span>
                                        </dd>
                                        <p class="mt-0.5 text-sm text-zinc-600">Atendimento direto</p>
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
                                class="relative overflow-hidden rounded-[2.25rem] border border-zinc-900/10 bg-zinc-950 shadow-[0_30px_85px_-55px_rgba(0,0,0,0.85)]">
                                <div class="pointer-events-none absolute inset-0 z-10 bg-gradient-to-t from-black/70 via-black/20 to-black/35"
                                    aria-hidden="true"></div>
                                <div class="pointer-events-none absolute inset-0 z-10 bg-[radial-gradient(800px_520px_at_80%_18%,rgba(199,176,138,0.22),transparent_55%)]"
                                    aria-hidden="true"></div>
                                <img src="{{ $heroImg }}" width="1600" height="1100"
                                    alt="Carro com brilho após lavagem detalhada e estética automotiva em Curitiba — substitua por foto real"
                                    class="relative z-0 h-[min(52vh,32rem)] w-full object-cover object-center motion-safe:transition motion-safe:duration-700 motion-safe:ease-out hover:scale-[1.03]" />

                                {{-- Assinatura de seção (não é badge repetitivo; é legenda editorial) --}}
                                <figcaption class="relative z-20 flex items-center justify-between gap-4 border-t border-white/10 bg-black/55 px-5 py-4 text-xs text-white/70">
                                    <span class="inline-flex items-center gap-2">
                                        <span class="h-1.5 w-1.5 rounded-full bg-[#C7B08A]" aria-hidden="true"></span>
                                        Estética automotiva • acabamento premium
                                    </span>
                                    <span class="text-white/45">Troque por foto real (WebP/AVIF)</span>
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SERVIÇOS (sem 4 cards idênticos): comparação editorial + explorações em <details> no mobile --}}
        <section id="servicos" class="scroll-mt-28 border-t border-zinc-900/10 bg-[#FBF8F3] py-16 sm:py-20 lg:py-24"
            aria-labelledby="servicos-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-start">
                    {{-- Coluna esquerda: narrativa + CTA (identidade diferente, mais “magazine”) --}}
                    <header class="lg:sticky lg:top-28 lg:col-span-4" data-aos="fade-up">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-zinc-600">
                            Serviços & valores
                        </p>
                        <h2 id="servicos-titulo"
                            class="mt-4 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                            Serviços de estética automotiva em Curitiba
                        </h2>
                        <p class="mt-4 max-w-md text-base leading-relaxed text-zinc-700 sm:text-lg">
                            Escolha o melhor cuidado para o seu carro.
                        </p>
                        <p class="mt-2 max-w-md text-sm text-zinc-600">
                            Pacotes de <span class="text-zinc-800">estética automotiva</span> e <span class="text-zinc-800">lavagem detalhada</span>
                            para comparar com calma.
                        </p>

                        <div class="mt-8 overflow-hidden rounded-2xl border border-zinc-900/10 bg-white/70 p-6 shadow-[0_24px_55px_-45px_rgba(0,0,0,0.35)]">
                            <p class="text-sm font-semibold text-zinc-950">Quer ir direto ao ponto?</p>
                            <p class="mt-2 text-sm leading-relaxed text-zinc-600">
                                Me fala bairro + carro e eu recomendo o pacote ideal.
                            </p>
                            <a href="{{ $waBase }}{{ rawurlencode($waServicoRecomendacao) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="mt-5 inline-flex min-h-[3rem] w-full items-center justify-center gap-2 rounded-full bg-[#25D366] px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                <i class="fa-brands fa-whatsapp text-lg text-white" aria-hidden="true"></i>
                                Orçar no WhatsApp
                            </a>
                            <p class="mt-3 text-xs text-zinc-500">Valores podem variar conforme o veículo e o estado de conservação.</p>
                        </div>
                    </header>

                    {{-- Coluna direita: blocos de serviço com identidade própria (rows + destaque orgânico) --}}
                    <div class="lg:col-span-8">
                        @php
                            $servicos = [
                                [
                                    'nome' => 'Pacote Essencial',
                                    'tag' => 'Manutenção',
                                    'featured' => false,
                                    'precos' => [
                                        ['label' => 'Carros pequenos/sedã', 'valor' => 'R$ 100'],
                                        ['label' => 'SUV/caminhonete', 'valor' => 'R$ 130'],
                                    ],
                                    'wa' => 'Oi! Quero agendar o Pacote Essencial. Meu carro: ____. (Sedã ou SUV?)',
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
                                    'indicado' => 'Manutenção e limpeza geral do dia a dia.',
                                ],
                                [
                                    'nome' => 'Pacote Completo',
                                    'tag' => 'Mais escolhido',
                                    'featured' => true,
                                    'precos' => [
                                        ['label' => 'Carros pequenos/sedã', 'valor' => 'R$ 150'],
                                        ['label' => 'SUV/caminhonete', 'valor' => 'R$ 190'],
                                    ],
                                    'wa' => 'Oi! Quero agendar o Pacote Completo. Meu carro: ____. (Sedã ou SUV?)',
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
                                    'indicado' => 'Quem quer o carro visualmente renovado e mais detalhado.',
                                ],
                                [
                                    'nome' => 'Pacote Premium',
                                    'tag' => 'Acabamento acima da média',
                                    'featured' => false,
                                    'precos' => [
                                        ['label' => 'Carros pequenos/sedã', 'valor' => 'R$ 220'],
                                        ['label' => 'SUV/caminhonete', 'valor' => 'R$ 290'],
                                    ],
                                    'wa' => 'Oi! Quero agendar o Pacote Premium. Meu carro: ____. (Sedã ou SUV?)',
                                    'inclui' => [
                                        'Tudo do Pacote Completo',
                                        'Descontaminação leve da pintura',
                                        'Limpeza profunda de emblemas, frestas e áreas difíceis',
                                        'Limpeza mais refinada das rodas',
                                        'Tratamento mais completo dos pneus e plásticos',
                                        'Finalização premium com foco em acabamento',
                                        'Maior tempo dedicado ao detalhamento do veículo',
                                    ],
                                    'indicado' => 'Veículos mais sujos ou clientes que querem acabamento acima da média.',
                                ],
                            ];
                        @endphp

                        <div class="space-y-5" data-aos="fade-up" data-aos-delay="90">
                            @foreach ($servicos as $s)
                                @php
                                    $isFeatured = $s['featured'] ?? false;
                                @endphp

                                <article @class([
                                    'group relative overflow-hidden rounded-3xl border transition',
                                    'border-zinc-900/10 bg-white/70 hover:bg-white/80' => !$isFeatured,
                                    'border-[#C7B08A]/45 bg-[linear-gradient(135deg,rgba(199,176,138,0.18),rgba(255,255,255,0.72),rgba(255,255,255,0.72))] shadow-[0_28px_65px_-52px_rgba(0,0,0,0.45)]' =>
                                        $isFeatured,
                                ])>
                                    {{-- faixa metálica sutil (identidade do featured sem “badge template”) --}}
                                    @if ($isFeatured)
                                        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C7B08A]/70 to-transparent"
                                            aria-hidden="true"></div>
                                    @endif

                                    <div class="p-6 sm:p-8">
                                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-zinc-600">
                                                    {{ $s['tag'] }}
                                                </p>
                                                <h3 class="mt-2 font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950">
                                                    {{ $s['nome'] }}
                                                </h3>
                                                <p class="mt-2 text-sm text-zinc-600">
                                                    O que entra no serviço
                                                </p>
                                            </div>
                                            <div class="shrink-0">
                                                <dl class="text-right">
                                                    @foreach ($s['precos'] as $p)
                                                        <div class="leading-tight">
                                                            <dt class="text-[0.7rem] font-semibold uppercase tracking-wide text-zinc-500">
                                                                {{ $p['label'] }}
                                                            </dt>
                                                            <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-zinc-950 sm:text-3xl">
                                                                {{ $p['valor'] }}
                                                            </dd>
                                                        </div>
                                                        @if (!$loop->last)
                                                            <div class="my-3 h-px w-full bg-zinc-900/10"></div>
                                                        @endif
                                                    @endforeach
                                                </dl>
                                            </div>
                                        </div>

                                        <div class="mt-6 grid gap-6 sm:grid-cols-12 sm:items-end">
                                            <ul class="sm:col-span-8 space-y-2 text-sm text-zinc-700" role="list">
                                                @foreach ($s['inclui'] as $item)
                                                    <li class="flex gap-2.5">
                                                        <i class="fa-solid fa-check mt-0.5 shrink-0 text-xs text-[#8f7a55]" aria-hidden="true"></i>
                                                        <span>{{ $item }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>

                                            <div class="sm:col-span-4">
                                                <a href="{{ $waBase }}{{ rawurlencode($s['wa']) }}"
                                                    target="_blank" rel="noopener noreferrer"
                                                    class="inline-flex min-h-[3rem] w-full items-center justify-center gap-2 rounded-full bg-[#25D366] px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                                    <i class="fa-brands fa-whatsapp text-lg text-white" aria-hidden="true"></i>
                                                    Agendar no WhatsApp
                                                </a>
                                                <p class="mt-3 text-sm leading-relaxed text-zinc-600">
                                                    <span class="font-medium text-zinc-900">Indicado para:</span>
                                                    {{ $s['indicado'] }}
                                                </p>
                                                <p class="mt-2 text-center text-[0.7rem] text-zinc-500">
                                                    Orçamento final confirmado pelo WhatsApp
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- RESULTADOS / GALERIA (ratios consistentes + tratamento premium; hover suave) --}}
        <section id="resultados" class="scroll-mt-28 border-t border-zinc-900/10 bg-[#F6F2ED] py-16 sm:py-20 lg:py-24"
            aria-labelledby="resultados-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="resultados-titulo"
                        class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                        Resultados reais
                    </h2>
                    <p class="mt-4 text-base text-zinc-700 sm:text-lg">
                        Veja a diferença antes e depois dos serviços
                    </p>
                </header>

                {{--
                Grid masonry leve: 3 colunas no desktop — (1) faixa larga, (2) coluna estreita,
                (3–4) invertidos na linha de baixo para ritmo visual. Mobile: 1 coluna, comparativos empilhados.
                --}}
                <div class="mt-12 grid grid-cols-1 gap-6 md:gap-8 lg:grid-cols-12 lg:gap-6">
                    @php
                        // Mantive as URLs existentes (para não “quebrar”), mas o layout agora é consistente (aspect-[16/10]).
                        $g = [
                            [
                                'before' => 'https://images.unsplash.com/photo-1489824904134-891ab64532f1?auto=format&fit=crop&w=1200&h=800&q=80',
                                'after' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&h=800&q=80',
                                'title' => 'Brilho e acabamento',
                            ],
                            [
                                'before' => 'https://images.unsplash.com/photo-1568605113-1d35ca468401?auto=format&fit=crop&w=1200&h=800&q=80',
                                'after' => 'https://images.unsplash.com/photo-1503376789213-fd11d42ffa3d?auto=format&fit=crop&w=1200&h=800&q=80',
                                'title' => 'Reflexo na pintura',
                            ],
                            [
                                'before' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=1200&h=800&q=80',
                                'after' => 'https://images.unsplash.com/photo-1583121274602-06928258dbe8?auto=format&fit=crop&w=1200&h=800&q=80',
                                'title' => 'Limpeza profunda',
                            ],
                            [
                                'before' => 'https://images.unsplash.com/photo-1494976388532-dc665e8f8f9e?auto=format&fit=crop&w=1200&h=800&q=80',
                                'after' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&h=800&q=80',
                                'title' => 'Proteção e brilho',
                            ],
                        ];
                    @endphp

                    {{-- Destaque: composição mais “galeria” (2-up com legenda editorial) --}}
                    <figure
                        class="group relative overflow-hidden rounded-3xl border border-zinc-900/10 bg-white/60 shadow-[0_30px_75px_-60px_rgba(0,0,0,0.55)] lg:col-span-8"
                        data-aos="fade-up" data-aos-delay="0">
                        <div class="grid grid-cols-1 sm:grid-cols-2">
                            <div class="relative overflow-hidden">
                                <img src="{{ $g[0]['before'] }}" alt="Antes — veículo antes da lavagem detalhada"
                                    width="1200" height="800" loading="lazy" decoding="async"
                                    class="aspect-[16/10] w-full object-cover motion-safe:transition motion-safe:duration-700 motion-safe:ease-out group-hover:scale-[1.03]" />
                                <span
                                    class="pointer-events-none absolute left-4 top-4 rounded-full border border-white/20 bg-black/55 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">
                                    Antes
                                </span>
                            </div>
                            <div class="relative overflow-hidden">
                                <img src="{{ $g[0]['after'] }}" alt="Depois — brilho e acabamento após o serviço"
                                    width="1200" height="800" loading="lazy" decoding="async"
                                    class="aspect-[16/10] w-full object-cover motion-safe:transition motion-safe:duration-700 motion-safe:ease-out group-hover:scale-[1.03]" />
                                <span
                                    class="pointer-events-none absolute right-4 top-4 rounded-full border border-white/20 bg-black/55 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">
                                    Depois
                                </span>
                            </div>
                        </div>
                        <figcaption class="flex flex-wrap items-center justify-between gap-3 border-t border-zinc-900/10 bg-white/70 px-5 py-4 text-sm text-zinc-700">
                            <span class="inline-flex items-center gap-2 font-medium text-zinc-900">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#C7B08A]" aria-hidden="true"></span>
                                {{ $g[0]['title'] }}
                            </span>
                            <span class="text-xs text-zinc-500">Passe o mouse para um zoom sutil</span>
                        </figcaption>
                    </figure>

                    {{-- Coluna lateral: “contact sheet” (identidade diferente) --}}
                    <div class="lg:col-span-4" data-aos="fade-up" data-aos-delay="90">
                        <div class="rounded-3xl border border-zinc-900/10 bg-white/60 p-6 sm:p-7">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-zinc-600">Galeria</p>
                            <p class="mt-3 text-base leading-relaxed text-zinc-700">
                                Antes/depois com enquadramento consistente para comparar sem “bagunça visual”.
                            </p>
                            <div class="mt-6 grid gap-4">
                                @foreach ([$g[1], $g[2]] as $i => $item)
                                    <figure class="group overflow-hidden rounded-2xl border border-zinc-900/10 bg-white/60">
                                        <div class="grid grid-cols-2">
                                            <div class="relative overflow-hidden">
                                                <img src="{{ $item['before'] }}" alt="Antes — {{ $item['title'] }}"
                                                    width="1200" height="800" loading="lazy" decoding="async"
                                                    class="aspect-[16/10] w-full object-cover motion-safe:transition motion-safe:duration-700 group-hover:scale-[1.03]" />
                                                <span class="pointer-events-none absolute left-3 top-3 rounded-full bg-black/55 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">Antes</span>
                                            </div>
                                            <div class="relative overflow-hidden">
                                                <img src="{{ $item['after'] }}" alt="Depois — {{ $item['title'] }}"
                                                    width="1200" height="800" loading="lazy" decoding="async"
                                                    class="aspect-[16/10] w-full object-cover motion-safe:transition motion-safe:duration-700 group-hover:scale-[1.03]" />
                                                <span class="pointer-events-none absolute right-3 top-3 rounded-full bg-black/55 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">Depois</span>
                                            </div>
                                        </div>
                                        <figcaption class="border-t border-zinc-900/10 bg-white/70 px-4 py-3 text-xs font-medium text-zinc-800">
                                            {{ $item['title'] }}
                                        </figcaption>
                                    </figure>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Faixa final: 2-up largo (ritmo diferente do topo) --}}
                    <figure
                        class="group relative overflow-hidden rounded-3xl border border-zinc-900/10 bg-white/60 shadow-[0_30px_75px_-60px_rgba(0,0,0,0.55)] lg:col-span-12"
                        data-aos="fade-up" data-aos-delay="180">
                        <div class="grid grid-cols-1 sm:grid-cols-2">
                            <div class="relative overflow-hidden">
                                <img src="{{ $g[3]['before'] }}" alt="Antes — {{ $g[3]['title'] }}" width="1200" height="800"
                                    loading="lazy" decoding="async"
                                    class="aspect-[21/9] w-full object-cover motion-safe:transition motion-safe:duration-700 group-hover:scale-[1.02]" />
                                <span class="pointer-events-none absolute left-4 top-4 rounded-full border border-white/20 bg-black/55 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">Antes</span>
                            </div>
                            <div class="relative overflow-hidden">
                                <img src="{{ $g[3]['after'] }}" alt="Depois — {{ $g[3]['title'] }}" width="1200" height="800"
                                    loading="lazy" decoding="async"
                                    class="aspect-[21/9] w-full object-cover motion-safe:transition motion-safe:duration-700 group-hover:scale-[1.02]" />
                                <span class="pointer-events-none absolute right-4 top-4 rounded-full border border-white/20 bg-black/55 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">Depois</span>
                            </div>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        {{-- Sobre: editorial — float + shape-outside no desktop; fluxo contínuo (foto primeiro no DOM = wrap correto)
        --}}
        <section id="sobre" class="scroll-mt-28 border-t border-zinc-900/10 bg-[#FBF8F3] py-20 sm:py-24"
            aria-labelledby="sobre-titulo">
            <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
                <h2 id="sobre-titulo"
                    class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                    Quem está por trás da Murilo Detail
                </h2>

                <div class="mt-10 text-base leading-relaxed text-zinc-700 sm:text-lg">
                    <figure
                        class="sobre-editorial-float mx-auto mb-6 w-full max-w-[280px] md:mx-0 md:mb-4 md:max-w-none"
                        data-aos="zoom-in" data-aos-duration="750">
                        <img src="https://images.unsplash.com/photo-1621939514649-280e2ee25f60?auto=format&amp;fit=crop&amp;w=600&amp;h=750&amp;q=80"
                            alt="profissional realizando estética automotiva" width="600" height="750" loading="lazy"
                            decoding="async"
                            class="aspect-[4/5] w-full rounded-2xl object-cover shadow-[0_30px_80px_-60px_rgba(0,0,0,0.6)] ring-1 ring-zinc-900/10" />
                    </figure>

                    <p data-aos="fade-up">
                        Eu sou o <span class="font-medium text-zinc-950">Murilo</span> e cuido da Murilo Detail há mais de cinco
                        anos.
                        Tudo começou como hobby, com aquele capricho de quem gosta de ver o carro bem apresentado — e
                        foi
                        ganhando forma até virar o que faço hoje, <strong class="font-semibold text-zinc-950">sempre te
                            atendendo direto</strong>, do começo ao fim do serviço.
                    </p>

                    <p class="mt-5" data-aos="fade-up" data-aos-delay="90">
                        Trabalho com <span class="font-medium text-zinc-950">cuidado nos detalhes</span>: o que parece pequeno no
                        brilho ou no acabamento muda o resultado final. Busco <span class="font-medium text-zinc-950">preço
                            justo</span> e conversa franca — dá para resolver algo mais rápido no dia a dia ou dedicar
                        tempo numa <span class="font-medium text-zinc-950">lavagem detalhada</span> quando o carro pede um trato
                        completo.
                    </p>

                    <p class="mt-5" data-aos="fade-up" data-aos-delay="180">
                        O atendimento é no <span class="font-medium text-zinc-950">meu espaço</span>, no bairro <span
                            class="font-medium text-zinc-950">Novo Mundo</span>, em Curitiba — com <span
                            class="font-medium text-zinc-950">garagem coberta</span>, para você levar o carro protegido na hora de
                        buscar (e sem susto se chover logo depois da lavagem). No dia a dia uso <strong
                            class="font-semibold text-zinc-950">Vonixx</strong> — shampoo, cera líquida, antibacteriano
                        no
                        interno, microfibra e revitalizador para plásticos quando o veículo pede aquele
                        acabamento a mais. Estética automotiva feita com conversa direta e mão no serviço.
                    </p>

                    <div class="clear-both" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        {{-- Depoimentos: carrossel horizontal com drag (carousel.js); estilo mensagem --}}
        <section id="depoimentos" class="scroll-mt-28 border-t border-zinc-900/10 bg-[#F6F2ED] py-20 sm:py-24"
            aria-labelledby="depoimentos-titulo">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="depoimentos-titulo"
                        class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                        O que estão falando
                    </h2>
                    <p class="mt-4 text-base text-zinc-700 sm:text-lg">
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
                                class="group relative flex w-[min(88vw,20rem)] shrink-0 snap-center gap-3 rounded-2xl border border-transparent p-1 transition-all duration-300 ease-out will-change-transform hover:border-zinc-900/10 sm:w-[min(46vw,22rem)] lg:w-[min(32%,24rem)]">
                                <div class="flex w-14 shrink-0 flex-col items-center gap-1 pt-1">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-full bg-[#C7B08A]/18 text-sm font-semibold text-zinc-900 ring-1 ring-[#C7B08A]/35">
                                        {{ $d['inicial'] }}
                                    </div>
                                    <span
                                        class="max-w-[3.5rem] text-center text-xs font-medium text-zinc-900">{{ $d['nome'] }}</span>
                                    <span
                                        class="text-center text-[0.65rem] leading-tight text-zinc-500">{{ $d['tempo'] }}</span>
                                </div>
                                <div
                                    class="min-w-0 flex-1 rounded-xl border border-zinc-900/10 bg-white/70 p-4 shadow-[0_18px_40px_-30px_rgba(0,0,0,0.35)] transition duration-300 group-hover:border-[#C7B08A]/35 group-hover:bg-white/80">
                                    <p class="text-sm leading-relaxed text-zinc-800">“{{ $d['texto'] }}”</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Como funciona: timeline horizontal (scroll no mobile, sem barra visível) --}}
        <section id="como-funciona" class="scroll-mt-28 border-t border-zinc-900/10 bg-[#FBF8F3] py-20 sm:py-24"
            aria-labelledby="como-funciona-titulo">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                    <h2 id="como-funciona-titulo"
                        class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                        Como funciona o atendimento
                    </h2>
                    <p class="mt-4 text-base text-zinc-700 sm:text-lg">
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
                                            class="relative z-10 flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[#C7B08A]/55 bg-white/70 text-base text-zinc-950 shadow-[0_18px_40px_-28px_rgba(0,0,0,0.35)] ring-[3px] ring-[#FBF8F3] transition duration-300 ease-out hover:scale-110 hover:border-[#C7B08A]/80 hover:bg-[#C7B08A]/18 md:h-12 md:w-12 md:text-lg md:ring-4 md:ring-[#FBF8F3]">
                                            <i class="{{ $passo['icone'] }}" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <h3 class="text-sm font-semibold tracking-wide text-zinc-950">
                                                {{ $passo['titulo'] }}</h3>
                                            <p class="mt-1.5 text-sm leading-relaxed text-zinc-700">
                                                {{ $passo['texto'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                    <p class="mt-3 text-center text-xs text-zinc-500">Arraste para o lado para ver o passo a passo.</p>
                </div>

                <p class="mx-auto mt-8 max-w-2xl px-1 text-center text-xs leading-relaxed text-zinc-600 sm:mt-10 sm:text-sm">
                    Para algumas regiões, o serviço de busca e entrega é gratuito. Para locais mais distantes, é
                    cobrado apenas o custo de deslocamento (ida e volta).
                </p>

                <p
                    class="mx-auto mt-8 max-w-2xl border-l-2 border-[#C7B08A]/70 bg-white/70 py-3 pl-4 pr-3 text-sm leading-relaxed text-zinc-800 sm:mt-10 sm:pl-5 sm:text-base">
                    Atendimento realizado em espaço próprio, com garagem coberta para maior segurança e qualidade no
                    serviço.
                </p>
            </div>
        </section>

        {{-- FAQ: accordion exclusivo (faq.js); max-height animado --}}
        <section id="faq" class="scroll-mt-28 border-t border-zinc-900/10 bg-[#F6F2ED] py-20 sm:py-24"
            aria-labelledby="faq-titulo">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <header class="text-center" data-aos="fade-up">
                    <h2 id="faq-titulo"
                        class="font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-zinc-950 sm:text-4xl">
                        Perguntas frequentes
                    </h2>
                    <p class="mt-4 text-base text-zinc-700 sm:text-lg">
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
                            class="rounded-2xl border border-zinc-900/10 bg-white/70 transition-colors duration-300 hover:border-zinc-900/15 [&.is-open]:border-[#C7B08A]/45"
                            data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 240) }}">
                            <button type="button" data-faq-trigger
                                class="flex w-full items-center justify-between gap-4 p-4 text-left text-base font-semibold text-zinc-950 sm:p-5"
                                aria-expanded="false" id="faq-trigger-{{ $i }}" aria-controls="faq-panel-{{ $i }}">
                                <span class="min-w-0 pr-2">{{ $faq['pergunta'] }}</span>
                                <i data-faq-icon
                                    class="fa-solid fa-chevron-down shrink-0 text-[0.7rem] text-[#8f7a55] transition-transform duration-300 ease-in-out"
                                    aria-hidden="true"></i>
                            </button>
                            <div id="faq-panel-{{ $i }}" data-faq-panel role="region" aria-labelledby="faq-trigger-{{ $i }}"
                                class="overflow-hidden transition-[max-height] duration-300 ease-in-out">
                                <div data-faq-panel-inner
                                    class="mt-0 border-t border-zinc-900/10 px-4 pb-4 pt-3 text-sm leading-relaxed text-zinc-700 sm:px-5 sm:pb-5">
                                    <p>{{ $faq['resposta'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
@endsection