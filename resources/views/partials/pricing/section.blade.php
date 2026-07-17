@props([
    'waBase',
    'showHeader' => true,
    'headerAlign' => 'center',
    'sectionId' => 'servicos',
    'linkVerTodos' => false,
    'heading' => 'Conheça nossos planos',
    'lead' => 'Três níveis de cuidado — do uso diário ao acabamento refinado. Atendimento no espaço próprio, com conversa direta.',
])

@php
    $packages = config('pricing.packages');
    $adicionais = config('pricing.adicionais');
    $disclaimer = config('pricing.disclaimer');
@endphp

<section id="{{ $sectionId }}" @class([
    'scroll-mt-28 border-t border-md-border-light bg-md-bg-secondary text-md-text-secondary first:border-t-0',
    'py-[clamp(4.5rem,9vw,7.5rem)]',
]) aria-labelledby="{{ $sectionId }}-titulo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if ($showHeader)
            <header @class([
                'mx-auto max-w-2xl',
                'text-center' => $headerAlign === 'center',
                'text-left lg:max-w-xl' => $headerAlign === 'left',
            ]) data-aos="fade-up">
                <p class="md-label">Pacotes</p>
                <h2 id="{{ $sectionId }}-titulo"
                    class="mt-3 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl">
                    {{ $heading }}
                </h2>
                <p class="mt-4 text-base leading-relaxed text-md-text-secondary sm:text-lg">
                    {{ $lead }}
                </p>
                @if ($linkVerTodos)
                    <a href="{{ route('servicos') }}"
                        class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-md-gold-dark transition hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50 focus-visible:ring-offset-2 focus-visible:ring-offset-md-bg-secondary"
                        aria-label="Ver pacotes completos de estética automotiva em Curitiba">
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

        <p class="mx-auto mt-10 max-w-2xl text-center text-xs leading-relaxed text-md-text-muted sm:text-sm"
            data-aos="fade-up">
            {{ $disclaimer }}
        </p>

        <div class="mt-14 border-t border-md-border-light pt-12 sm:mt-16 sm:pt-14" data-aos="fade-up">
            <header class="text-center sm:text-left">
                <p class="md-label">Complementos</p>
                <h3 class="mt-2 font-[family-name:var(--font-display)] text-xl font-bold text-md-text sm:text-2xl">
                    Serviços adicionais
                </h3>
                <p class="mt-2 max-w-xl text-sm text-md-text-muted">
                    Combine com qualquer pacote conforme a necessidade do seu veículo.
                </p>
            </header>

            <ul class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3" role="list">
                @foreach ($adicionais as $item)
                    <li
                        class="flex items-center justify-between gap-4 rounded-xl border border-md-border bg-md-surface px-4 py-3.5 shadow-[var(--shadow-soft)] transition hover:border-md-gold/35 hover:bg-md-surface-hover sm:px-5 sm:py-4">
                        @if (! empty($item['slug']))
                            <a href="{{ route('servicos.show', $item['slug']) }}"
                                class="text-sm font-medium text-md-text underline-offset-2 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50"
                                aria-label="Conheça {{ $item['nome'] }} em Curitiba">
                                {{ $item['nome'] }}
                            </a>
                        @else
                            <span class="text-sm font-medium text-md-text">{{ $item['nome'] }}</span>
                        @endif
                        <span class="shrink-0 text-right text-xs font-semibold tabular-nums text-md-gold-dark">
                            {{ $item['valor'] }}
                        </span>
                    </li>
                @endforeach
            </ul>

            <p class="mt-8 text-center text-sm text-md-text-muted">
                <a href="{{ route('servicos.show', 'lavagem-detalhada-curitiba') }}"
                    class="font-semibold text-md-gold-dark hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                    Conheça nossa lavagem detalhada em Curitiba
                </a>
                <span class="mx-2 text-md-border" aria-hidden="true">·</span>
                <a href="{{ route('servicos.show', 'higienizacao-interna-curitiba') }}"
                    class="font-semibold text-md-gold-dark hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                    Higienização interna automotiva
                </a>
                <span class="mx-2 text-md-border" aria-hidden="true">·</span>
                <a href="{{ route('servicos.show', 'protecao-pintura-automotiva-curitiba') }}"
                    class="font-semibold text-md-gold-dark hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                    Proteção de pintura
                </a>
            </p>
        </div>
    </div>
</section>
