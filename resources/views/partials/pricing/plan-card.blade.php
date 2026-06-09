@props([
    'package',
    'waBase',
])
@php
    $destaque = $package['destaque'] ?? false;
@endphp
<article id="{{ $package['id'] }}" @class([
    'pricing-plan group relative flex h-full flex-col overflow-hidden rounded-2xl border transition duration-300 ease-out',
    'border-white/[0.08] bg-zinc-900/40 hover:border-[#C7B08A]/25 hover:bg-zinc-900/60' => !$destaque,
    'pricing-plan--featured border-[#C7B08A]/35 bg-zinc-900/70 shadow-[0_24px_60px_-32px_rgba(0,0,0,0.65)] ring-1 ring-[#C7B08A]/20 lg:-mt-1 lg:mb-1' =>
        $destaque,
])>
    @if ($destaque)
        <div class="absolute inset-x-0 top-0 z-20 h-px bg-[#C7B08A]/60" aria-hidden="true"></div>
    @endif

    <div class="relative aspect-[3/2] shrink-0 overflow-hidden">
        <img src="{{ asset($package['imagem']) }}" alt="{{ $package['nome'] }} — estética automotiva Murilo Detail"
            width="960" height="640" loading="lazy" decoding="async"
            class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-[1.02]" />
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950/80 via-zinc-950/20 to-transparent"
            aria-hidden="true"></div>
        @if ($destaque && !empty($package['badge']))
            <span
                class="absolute left-4 top-4 rounded-full border border-[#C7B08A]/40 bg-zinc-950/80 px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-[#E8DCC4] backdrop-blur-sm">
                {{ $package['badge'] }}
            </span>
        @endif
    </div>

    <div class="flex flex-1 flex-col gap-5 p-5 sm:p-6">
        <header class="space-y-2">
            <h3 class="font-[family-name:var(--font-display)] text-xl font-bold tracking-tight text-white sm:text-[1.35rem]">
                {{ $package['nome'] }}
            </h3>
            <p class="text-sm leading-relaxed text-zinc-400">{{ $package['subtitulo'] }}</p>
        </header>

        <dl class="flex gap-6 border-y border-white/[0.06] py-4">
            @foreach ($package['precos'] as $preco)
                <div>
                    <dt class="text-[0.65rem] font-medium uppercase tracking-[0.14em] text-zinc-500">{{ $preco['label'] }}
                    </dt>
                    <dd class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold tabular-nums text-[#E8DCC4]">
                        R$&nbsp;{{ $preco['valor'] }}
                    </dd>
                </div>
            @endforeach
        </dl>

        <div class="min-h-0 flex-1">
            <p class="text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-zinc-500">Incluso no pacote</p>
            <ul class="mt-3 grid gap-2 sm:grid-cols-1" role="list">
                @foreach ($package['inclui'] as $item)
                    <li class="flex gap-2.5 text-sm leading-snug text-zinc-300">
                        <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-[#C7B08A]/90" aria-hidden="true"></span>
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <footer class="mt-auto space-y-4 border-t border-white/[0.06] pt-4">
            <div class="space-y-1 text-xs leading-relaxed text-zinc-500">
                <p>{{ $package['rodape_ideal'] }}</p>
                <p class="text-zinc-600">{{ $package['rodape_tempo'] }}</p>
            </div>

            <a href="{{ $waBase }}{{ rawurlencode($package['wa_msg']) }}" target="_blank" rel="noopener noreferrer"
                class="inline-flex min-h-[3rem] w-full items-center justify-center gap-2 rounded-xl bg-[#25D366] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/50 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950">
                <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                Agendar no WhatsApp
            </a>
        </footer>
    </div>
</article>
