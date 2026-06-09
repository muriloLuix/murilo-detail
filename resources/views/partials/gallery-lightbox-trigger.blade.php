@props([
    'src',
    'alt',
    'caption' => null,
    'imgClass' => 'aspect-[16/10] w-full object-cover motion-safe:transition motion-safe:duration-700 motion-safe:ease-out group-hover/lightbox:scale-[1.03]',
])
<button type="button" data-gallery-lightbox-trigger data-gallery-src="{{ $src }}"
    data-gallery-alt="{{ $alt }}" @if ($caption) data-gallery-caption="{{ $caption }}" @endif
    class="group/lightbox relative block w-full cursor-zoom-in text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A] focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950"
    aria-label="Ampliar: {{ $alt }}">
    <img src="{{ $src }}" alt="{{ $alt }}" width="1200" height="800" loading="lazy" decoding="async"
        class="{{ $imgClass }}" />
    <span
        class="pointer-events-none absolute inset-0 flex items-end justify-center bg-gradient-to-t from-black/55 via-black/10 to-transparent pb-3 opacity-100 transition-opacity duration-300 sm:opacity-0 sm:group-hover/lightbox:opacity-100">
        <span
            class="inline-flex items-center gap-1.5 rounded-full border border-white/25 bg-black/60 px-3 py-1.5 text-xs font-medium text-white/95 backdrop-blur">
            <i class="fa-solid fa-up-right-and-down-left-from-center text-[0.65rem]" aria-hidden="true"></i>
            Clique para ampliar
        </span>
    </span>
</button>
