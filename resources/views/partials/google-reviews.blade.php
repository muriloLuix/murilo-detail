@php
    $mapsUrl = trim((string) business('google_maps_url', ''));
    $hasGoogleConfig = filled(business('google_places_api_key')) && filled(business('google_place_id'));
    $showSectionShell = $hasGoogleConfig || $mapsUrl !== '';
@endphp

@if ($showSectionShell)
    <section id="avaliacoes" class="md-section-alt" aria-labelledby="avaliacoes-titulo"
        data-google-reviews data-endpoint="{{ url('/api/google-reviews') }}"
        data-maps-url="{{ $mapsUrl }}">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
                <p class="md-label">Google</p>
                <h2 id="avaliacoes-titulo" class="md-heading mt-3">Quem confia, recomenda</h2>
                <p class="md-lead mt-4">
                    Confira algumas experiências de clientes que escolheram a Murilo Detail.
                </p>
            </header>

            <div data-reviews-loading class="mt-10 text-center text-sm text-md-text-muted" hidden>
                Carregando avaliações…
            </div>

            <div data-reviews-summary class="mt-10 hidden flex flex-col items-center gap-2 text-center" aria-live="polite">
                <p class="font-[family-name:var(--font-display)] text-4xl font-bold text-md-text"
                    data-reviews-rating></p>
                <div class="text-md-gold-dark" data-reviews-stars aria-hidden="true"></div>
                <p class="sr-only" data-reviews-rating-sr></p>
                <p class="text-sm text-md-text-muted">
                    <span data-reviews-count></span>
                    <span> · Avaliações no Google</span>
                </p>
            </div>

            <div data-reviews-list
                class="mt-10 hidden grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3" role="list">
            </div>

            <div data-reviews-fallback
                class="md-card mx-auto mt-10 hidden max-w-xl p-8 text-center" aria-live="polite">
                <p class="text-base leading-relaxed text-md-text-secondary">
                    Veja o que os clientes dizem sobre a Murilo Detail no Google.
                </p>
                <a data-reviews-maps-link href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                    class="md-btn-primary mt-6 inline-flex" @if ($mapsUrl === '') hidden @endif>
                    Ver avaliações no Google
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div data-reviews-cta class="mt-10 hidden text-center">
                <a data-reviews-maps-cta href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-md-gold-dark transition hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50"
                    @if ($mapsUrl === '') hidden @endif>
                    Ver todas as avaliações no Google
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </section>
@endif
