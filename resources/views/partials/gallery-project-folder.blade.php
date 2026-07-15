@props(['projeto'])
<button type="button" data-gallery-project-open data-project-id="{{ $projeto['id'] }}"
    data-project-name="{{ $projeto['nome'] }}"
    class="group/folder w-full text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-md-gold focus-visible:ring-offset-2 focus-visible:ring-offset-md-bg"
    aria-label="Abrir pasta do projeto {{ $projeto['nome'] }}">
    <div class="relative transition motion-safe:duration-300 motion-safe:ease-out group-hover/folder:-translate-y-1">
        <div
            class="relative z-10 inline-flex max-w-[85%] items-center gap-2 rounded-t-xl border border-b-0 border-md-border bg-md-bg-warm px-4 py-2 sm:max-w-[75%]">
            <i class="fa-solid fa-folder text-sm text-md-gold-dark" aria-hidden="true"></i>
            <span class="truncate font-[family-name:var(--font-display)] text-sm font-bold tracking-tight text-md-text sm:text-base">
                {{ $projeto['nome'] }}
            </span>
        </div>

        <div
            class="-mt-px overflow-hidden rounded-b-2xl rounded-tr-2xl border border-md-border bg-md-surface shadow-[var(--shadow-card)] transition motion-safe:duration-300 group-hover/folder:border-md-gold/35 group-hover/folder:shadow-[0_24px_55px_rgba(30,25,18,0.12)]">
            <div class="relative aspect-[4/3] overflow-hidden bg-md-bg-soft">
                <img src="{{ $projeto['cover'] }}" alt="{{ $projeto['coverAlt'] }}" width="800" height="600"
                    loading="lazy" decoding="async"
                    class="h-full w-full object-cover motion-safe:transition motion-safe:duration-500 group-hover/folder:scale-[1.04]" />
                <span
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent"></span>
                <span
                    class="pointer-events-none absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-full border border-md-border bg-white/90 px-3 py-1.5 text-xs font-medium text-md-text shadow-sm backdrop-blur opacity-100 transition-opacity sm:opacity-0 sm:group-hover/folder:opacity-100">
                    <i class="fa-solid fa-arrow-right text-[0.6rem]" aria-hidden="true"></i>
                    Abrir pasta
                </span>
            </div>
            <div class="flex items-center justify-between gap-3 border-t border-md-border-light bg-md-surface-hover px-4 py-3">
                <span class="text-xs font-medium text-md-text-muted">
                    {{ count($projeto['itens']) }} {{ count($projeto['itens']) === 1 ? 'resultado' : 'resultados' }}
                </span>
                <span class="text-[0.65rem] font-semibold uppercase tracking-wide text-md-gold-dark">Antes / depois</span>
            </div>
        </div>
    </div>
</button>
