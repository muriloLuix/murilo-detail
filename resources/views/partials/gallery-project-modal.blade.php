@props(['projetos'])
<div data-gallery-project-modal
    class="fixed inset-0 z-[90] hidden items-center justify-center p-4 sm:p-6"
    role="dialog" aria-modal="true" aria-labelledby="gallery-project-modal-title" hidden>
    <div data-gallery-project-backdrop class="absolute inset-0 bg-zinc-950/85 backdrop-blur-sm" aria-hidden="true"></div>

    <div data-gallery-project-panel
        class="relative z-10 flex max-h-[min(92vh,880px)] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-white/10 bg-zinc-900 shadow-2xl ring-1 ring-white/10 sm:rounded-3xl">
        <header
            class="flex shrink-0 items-center justify-between gap-4 border-b border-white/[0.06] bg-zinc-950/80 px-4 py-4 sm:px-6">
            <div class="min-w-0">
                <p class="text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-[#C7B08A]/80">Projeto</p>
                <h3 id="gallery-project-modal-title" data-gallery-project-title
                    class="truncate font-[family-name:var(--font-display)] text-xl font-bold tracking-tight text-white sm:text-2xl">
                </h3>
            </div>
            <button type="button" data-gallery-project-close
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/10 bg-zinc-900 text-lg text-zinc-300 transition hover:bg-zinc-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]"
                aria-label="Fechar pasta">
                <span aria-hidden="true">&times;</span>
            </button>
        </header>

        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain bg-zinc-950 px-4 py-5 sm:px-6 sm:py-6">
            @foreach ($projetos as $projeto)
                <div data-gallery-project-content data-project-id="{{ $projeto['id'] }}" hidden
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-6">
                    @foreach ($projeto['itens'] as $item)
                        <figure
                            class="overflow-hidden rounded-2xl border border-white/[0.08] bg-zinc-900/50 shadow-[0_20px_50px_-40px_rgba(0,0,0,0.5)]">
                            @if (!empty($item['combined']))
                                @include('partials.gallery-lightbox-trigger', [
                                    'src' => $item['image'],
                                    'alt' => 'Antes e depois — ' . $item['title'] . ' (' . $projeto['nome'] . ')',
                                    'caption' => $projeto['nome'] . ' — ' . $item['title'],
                                ])
                            @else
                                <div class="grid grid-cols-2">
                                    <div class="relative overflow-hidden">
                                        @include('partials.gallery-lightbox-trigger', [
                                            'src' => $item['before'],
                                            'alt' => 'Antes — ' . $item['title'] . ' (' . $projeto['nome'] . ')',
                                            'caption' => $projeto['nome'] . ' — ' . $item['title'] . ' (antes)',
                                        ])
                                        <span
                                            class="pointer-events-none absolute left-3 top-3 z-[1] rounded-full bg-black/55 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">Antes</span>
                                    </div>
                                    <div class="relative overflow-hidden">
                                        @include('partials.gallery-lightbox-trigger', [
                                            'src' => $item['after'],
                                            'alt' => 'Depois — ' . $item['title'] . ' (' . $projeto['nome'] . ')',
                                            'caption' => $projeto['nome'] . ' — ' . $item['title'] . ' (depois)',
                                        ])
                                        <span
                                            class="pointer-events-none absolute right-3 top-3 z-[1] rounded-full bg-black/55 px-2.5 py-1 text-[0.6rem] font-semibold uppercase tracking-wide text-white/90 backdrop-blur">Depois</span>
                                    </div>
                                </div>
                            @endif
                            <figcaption
                                class="border-t border-white/[0.06] bg-zinc-900/80 px-4 py-3 text-sm font-medium text-zinc-300">
                                {{ $item['title'] }}
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            @endforeach
        </div>

        <p class="shrink-0 border-t border-white/[0.06] bg-zinc-950/80 px-4 py-3 text-center text-xs text-zinc-500 sm:px-6">
            Clique em uma foto para ampliar
        </p>
    </div>
</div>
