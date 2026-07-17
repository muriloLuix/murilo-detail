@php
    $mapsUrl = trim((string) business('google_maps_url', ''));
    $hasGoogleConfig = filled(business('google_places_api_key')) && filled(business('google_place_id'));
    $showLiveReviews = $hasGoogleConfig || $mapsUrl !== '';
@endphp

<section id="avaliacoes" class="md-section-alt" aria-labelledby="avaliacoes-titulo"
    @if ($showLiveReviews)
        data-google-reviews data-endpoint="{{ url('/api/google-reviews') }}"
        data-maps-url="{{ $mapsUrl }}"
    @endif>
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <p class="md-label">Avaliações</p>
            <h2 id="avaliacoes-titulo" class="md-heading mt-3">Avaliações dos nossos clientes</h2>
            <p class="md-lead mt-4">
                @if ($showLiveReviews)
                    Confira experiências reais de quem escolheu a Murilo Detail.
                @else
                    Em breve, avaliações reais do Google aparecerão aqui. Enquanto isso, agende pelo WhatsApp ou acompanhe o perfil da empresa quando estiver disponível.
                @endif
            </p>
        </header>

        @if ($showLiveReviews)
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
        @else
            <div class="md-card mx-auto mt-10 max-w-xl p-8 text-center" data-aos="fade-up">
                <p class="text-base leading-relaxed text-md-text-secondary">
                    Assim que o Perfil da Empresa no Google estiver configurado, as avaliações reais aparecerão
                    automaticamente nesta seção — sem depoimentos inventados.
                </p>
                <div class="mt-6 flex justify-center">
                    @include('partials.whatsapp-cta', [
                        'label' => 'Agendar atendimento pelo WhatsApp',
                    ])
                </div>
            </div>
        @endif
    </div>
</section>
