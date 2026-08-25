{{--
    Breadcrumb visual (a marcação de dados fica no JSON-LD, em partials/jsonld-page
    e partials/jsonld-service — não duplicar microdata aqui).

    items:   array de ['label' => string, 'url' => string]
    variant: 'inline' (dentro de um hero, sem fundo) | 'bar' (faixa própria acima do hero)
--}}
@php
    $items = $items ?? [];
    $variant = $variant ?? 'inline';
@endphp

@if (count($items) > 0)
    @if ($variant === 'bar')
        <nav class="border-b border-md-border-light bg-md-bg-secondary/80" aria-label="Breadcrumb">
            <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
                @include('partials.breadcrumb-list', ['items' => $items])
            </div>
        </nav>
    @else
        <nav aria-label="Breadcrumb">
            @include('partials.breadcrumb-list', ['items' => $items])
        </nav>
    @endif
@endif
