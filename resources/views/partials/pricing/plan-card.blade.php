@props([
    'package',
    'waBase',
])
@php
    $destaque = $package['destaque'] ?? false;
@endphp
<article id="{{ $package['id'] }}" @class([
    'pricing-plan group relative flex h-full flex-col overflow-hidden rounded-lg border transition duration-300 ease-out',
    'border-md-border bg-md-surface hover:border-md-cyan/35' => !$destaque,
    'pricing-plan--featured border-md-cyan/40 bg-md-surface ring-1 ring-md-cyan/20 lg:-mt-1 lg:mb-1' =>
        $destaque,
])>
    @if ($destaque)
        <div class="absolute inset-x-0 top-0 z-20 h-px bg-md-cyan/70" aria-hidden="true"></div>
    @endif

    <div class="relative aspect-[3/2] shrink-0 overflow-hidden">
        <img src="{{ asset($package['imagem']) }}" alt="{{ $package['nome'] }} — estética automotiva Murilo Detail"
            width="960" height="640" loading="lazy" decoding="async"
            class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-[1.02]" />
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-transparent"
            aria-hidden="true"></div>
        @if ($destaque && !empty($package['badge']))
            <span
                class="absolute left-4 top-4 rounded-full border border-md-cyan-border bg-md-cyan-soft px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-md-cyan-ink backdrop-blur-sm">
                {{ $package['badge'] }}
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-5 p-5 sm:p-6">
        <header class="space-y-2">
            <h3 class="font-[family-name:var(--font-display)] text-xl font-bold tracking-tight text-md-text sm:text-[1.35rem]">
                {{ $package['nome'] }}
            </h3>
            <p class="text-sm leading-relaxed text-md-text-secondary">{{ $package['subtitulo'] }}</p>
        </header>

        <dl class="flex gap-6 border-y border-md-border-light py-4">
            @foreach ($package['precos'] as $preco)
                <div>
                    <dt class="text-[0.65rem] font-medium uppercase tracking-[0.14em] text-md-text-muted">{{ $preco['label'] }}
                    </dt>
                    <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-md-cyan-dark">
                        R$&nbsp;{{ $preco['valor'] }}
                    </dd>
                </div>
            @endforeach
        </dl>

        <div class="min-h-0 flex-1">
            <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-md-text-muted">Incluso no pacote</p>
            <ul class="mt-3 grid gap-2 sm:grid-cols-1" role="list">
                @foreach ($package['inclui'] as $item)
                    <li class="flex gap-2.5 text-sm leading-snug text-md-text-secondary">
                        <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-md-cyan" aria-hidden="true"></span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <footer class="mt-auto space-y-4 border-t border-md-border-light pt-4">
            <div class="space-y-1 text-xs leading-relaxed text-md-text-muted">
                <p>{{ $package['rodape_ideal'] }}</p>
                <p>{{ $package['rodape_tempo'] }}</p>
            </div>

            <a href="{{ $waBase }}{{ rawurlencode($package['wa_msg']) }}" target="_blank" rel="noopener noreferrer"
                class="md-btn-whatsapp w-full rounded-xl px-5 py-3"
                aria-label="Agendar no WhatsApp — {{ $package['nome'] }}">
                <i class="fa-brands fa-whatsapp text-base text-md-whatsapp" aria-hidden="true"></i>
                Agendar no WhatsApp
            </a>
        </footer>
    </div>
</article>
