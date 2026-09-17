@props([
    'faqs' => [],
    'title' => 'Perguntas frequentes',
    'lead' => 'Tire suas dúvidas antes de agendar',
    'sectionId' => 'faq',
    'altBackground' => true,
])

@if (count($faqs) > 0)
    <section id="{{ $sectionId }}" @class([
        'md-section-alt' => $altBackground,
        'md-section' => ! $altBackground,
    ]) aria-labelledby="{{ $sectionId }}-titulo">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
            <header class="text-center" data-aos="fade-up">
                <h2 id="{{ $sectionId }}-titulo" class="md-heading">{{ $title }}</h2>
                @if ($lead)
                    <p class="md-lead mt-4">{{ $lead }}</p>
                @endif
            </header>

            <div class="mt-10 flex flex-col gap-3 sm:gap-4" data-faq-root>
                @foreach ($faqs as $i => $faq)
                    <div data-faq-item
                        class="rounded-lg border border-md-border bg-md-surface shadow-[var(--shadow-soft)] transition-colors duration-300 hover:border-md-cyan/30 [&.is-open]:border-md-cyan/40"
                        data-aos="fade-up" data-aos-delay="{{ min($loop->index * 60, 240) }}">
                        <button type="button" data-faq-trigger
                            class="flex w-full items-center justify-between gap-4 rounded-lg p-4 text-left text-base font-semibold text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-cyan/50 sm:p-5"
                            aria-expanded="false" id="{{ $sectionId }}-trigger-{{ $i }}"
                            aria-controls="{{ $sectionId }}-panel-{{ $i }}">
                            <span class="min-w-0 pr-2">{{ $faq['pergunta'] }}</span>
                            <i data-faq-icon class="fa-solid fa-chevron-down shrink-0 text-[0.7rem] text-md-cyan-dark"
                                aria-hidden="true"></i>
                        </button>
                        <div id="{{ $sectionId }}-panel-{{ $i }}" data-faq-panel role="region"
                            aria-labelledby="{{ $sectionId }}-trigger-{{ $i }}" class="overflow-hidden">
                            <div data-faq-panel-inner
                                class="mt-0 border-t border-md-border-light px-4 pb-4 pt-3 text-sm leading-relaxed text-md-text-secondary sm:px-5 sm:pb-5">
                                <p>{{ $faq['resposta'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
