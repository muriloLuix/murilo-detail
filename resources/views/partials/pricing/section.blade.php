@props([
    'waBase',
    'showHeader' => true,
    'headerAlign' => 'center',
    'sectionId' => 'servicos',
    'linkVerTodos' => false,
])

@php
    $packages = config('pricing.packages');
    $adicionais = config('pricing.adicionais');
    $disclaimer = config('pricing.disclaimer');
@endphp

<section id="{{ $sectionId }}" @class([
    'scroll-mt-28 border-t border-white/[0.06] bg-zinc-950 text-zinc-300 first:border-t-0',
    'py-16 sm:py-20 lg:py-24',
]) aria-labelledby="{{ $sectionId }}-titulo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($showHeader)
            <header @class([
                'mx-auto max-w-2xl',
                'text-center' => $headerAlign === 'center',
                'text-left lg:max-w-xl' => $headerAlign === 'left',
            ]) data-aos="fade-up">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C7B08A]/90">Pacotes</p>
                <h2 id="{{ $sectionId }}-titulo"
                    class="mt-3 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Estética automotiva com padrão artesanal
                </h2>
                <p class="mt-4 text-base leading-relaxed text-zinc-400 sm:text-lg">
                    Três níveis de cuidado — do uso diário ao acabamento refinado. Atendimento no meu espaço em Curitiba,
                    com conversa direta e sem pressa na hora de entregar o carro.
                </p>
                @if ($linkVerTodos)
                    <a href="{{ route('servicos') }}"
                        class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-[#E8DCC4] transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950">
                        Ver pacotes completos
                        <span aria-hidden="true">→</span>
                    </a>
                @endif
            </header>
        @endif

        <div @class([
            'mt-12 grid grid-cols-1 gap-6 sm:gap-7',
            'lg:mt-14 lg:grid-cols-3 lg:items-stretch lg:gap-6 xl:gap-8',
        ])>
            @foreach ($packages as $package)
                <div data-aos="fade-up" data-aos-delay="{{ min($loop->index * 80, 160) }}">
                    @include('partials.pricing.plan-card', [
                        'package' => $package,
                        'waBase' => $waBase,
                    ])
                </div>
            @endforeach
        </div>

        <p class="mx-auto mt-10 max-w-2xl text-center text-xs leading-relaxed text-zinc-500 sm:text-sm"
            data-aos="fade-up">
            {{ $disclaimer }}
        </p>

        <div class="mt-14 border-t border-white/[0.06] pt-12 sm:mt-16 sm:pt-14" data-aos="fade-up">
            <header class="text-center sm:text-left">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#C7B08A]/90">Complementos</p>
                <h3 class="mt-2 font-[family-name:var(--font-display)] text-xl font-bold text-white sm:text-2xl">
                    Serviços adicionais
                </h3>
                <p class="mt-2 max-w-xl text-sm text-zinc-500">
                    Combine com qualquer pacote conforme a necessidade do seu veículo.
                </p>
            </header>

            <ul class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3" role="list">
                @foreach ($adicionais as $item)
                    <li
                        class="flex items-center justify-between gap-4 rounded-xl border border-white/[0.06] bg-zinc-900/50 px-4 py-3.5 transition hover:border-[#C7B08A]/20 hover:bg-zinc-900/80 sm:px-5 sm:py-4">
                        <span class="text-sm font-medium text-zinc-200">{{ $item['nome'] }}</span>
                        <span class="shrink-0 text-right text-xs font-medium tabular-nums text-[#C7B08A]/90">
                            {{ $item['valor'] }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
