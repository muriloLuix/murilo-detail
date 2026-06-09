{{-- Lightbox da seção Resultados (controlado por gallery-lightbox.js) --}}
<div data-gallery-lightbox-modal
    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6"
    role="dialog" aria-modal="true" aria-label="Imagem ampliada" hidden>
    <div data-gallery-lightbox-backdrop class="absolute inset-0 bg-zinc-950/90 backdrop-blur-sm" aria-hidden="true"></div>

    <button type="button" data-gallery-lightbox-close
        class="absolute right-4 top-4 z-10 flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-white/10 text-xl font-light text-white shadow-lg backdrop-blur transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A] focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950"
        aria-label="Fechar visualização">
        <span aria-hidden="true">&times;</span>
    </button>

    <figure data-gallery-lightbox-panel
        class="relative z-10 mx-auto flex max-h-full w-full max-w-6xl flex-col items-center justify-center gap-4">
        <img data-gallery-lightbox-img src="" alt=""
            class="max-h-[min(85vh,900px)] w-auto max-w-full rounded-lg object-contain shadow-2xl ring-1 ring-white/10" />
        <figcaption data-gallery-lightbox-caption hidden
            class="max-w-xl text-center text-sm font-medium text-white/90 sm:text-base"></figcaption>
    </figure>
</div>
