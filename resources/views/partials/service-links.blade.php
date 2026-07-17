@props([
    'services' => null,
])

@php
    $services = $services ?? seo_services();
@endphp

<section id="servicos-locais" class="md-section" aria-labelledby="servicos-locais-titulo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <h2 id="servicos-locais-titulo" class="md-heading">Serviços de estética automotiva em Curitiba</h2>
            <p class="md-lead mt-4">
                Conheça os principais cuidados oferecidos pela Murilo Detail no Novo Mundo e região.
            </p>
        </header>

        <ul class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4" role="list">
            @foreach ($services as $item)
                <li data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 180) }}">
                    <a href="{{ route('servicos.show', $item['slug']) }}"
                        class="group flex h-full flex-col rounded-2xl border border-md-border bg-md-surface p-5 shadow-[var(--shadow-soft)] transition duration-300 hover:-translate-y-0.5 hover:border-md-gold/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50 sm:p-6"
                        aria-label="Conheça {{ $item['name'] }} em Curitiba">
                        <h3 class="font-[family-name:var(--font-display)] text-lg font-bold text-md-text">
                            {{ $item['short_name'] }}
                        </h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-md-text-secondary">
                            {{ \Illuminate\Support\Str::limit($item['intro'], 110) }}
                        </p>
                        <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-md-gold-dark">
                            Ver detalhes
                            <span aria-hidden="true" class="transition group-hover:translate-x-0.5">→</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
