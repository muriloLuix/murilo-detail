@props(['projeto'])
<button type="button" data-gallery-project-open data-project-id="{{ $projeto['id'] }}"
    data-project-name="{{ $projeto['nome'] }}"
    class="group/folder w-full text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A] focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950"
    aria-label="Abrir pasta do projeto {{ $projeto['nome'] }}">
    <div class="relative transition motion-safe:duration-300 motion-safe:ease-out group-hover/folder:-translate-y-1">
        <div
            class="relative z-10 inline-flex max-w-[85%] items-center gap-2 rounded-t-xl border border-b-0 border-white/10 bg-zinc-800 px-4 py-2 sm:max-w-[75%]">
            <i class="fa-solid fa-folder text-sm text-[#C7B08A]" aria-hidden="true"></i>
            <span class="truncate font-[family-name:var(--font-display)] text-sm font-bold tracking-tight text-white sm:text-base">
                {{ $projeto['nome'] }}
            </span>
        </div>

        <div
            class="-mt-px overflow-hidden rounded-b-2xl rounded-tr-2xl border border-white/[0.08] bg-zinc-900/60 shadow-[0_24px_60px_-40px_rgba(0,0,0,0.55)] transition motion-safe:duration-300 group-hover/folder:border-[#C7B08A]/25 group-hover/folder:shadow-[0_32px_70px_-36px_rgba(0,0,0,0.6)]">
            <div class="relative aspect-[4/3] overflow-hidden bg-zinc-950">
                <img src="{{ $projeto['cover'] }}" alt="{{ $projeto['coverAlt'] }}" width="800" height="600"
                    loading="lazy" decoding="async"
                    class="h-full w-full object-cover motion-safe:transition motion-safe:duration-500 group-hover/folder:scale-[1.04]" />
                <span
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950/70 via-transparent to-transparent"></span>
                <span
                    class="pointer-events-none absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-black/55 px-3 py-1.5 text-xs font-medium text-white/95 backdrop-blur opacity-100 transition-opacity sm:opacity-0 sm:group-hover/folder:opacity-100">
                    <i class="fa-solid fa-arrow-right text-[0.6rem]" aria-hidden="true"></i>
                    Abrir pasta
                </span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-white/[0.06] bg-zinc-950/80 px-4 py-3">
                <span class="text-xs font-medium text-zinc-400">
                    {{ count($projeto['itens']) }} {{ count($projeto['itens']) === 1 ? 'resultado' : 'resultados' }}
                </span>
                <span class="text-[0.65rem] font-semibold uppercase tracking-wide text-[#C7B08A]/80">Antes / depois</span>
            </div>
        </div>
    </div>
</button>
