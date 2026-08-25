@php
    /**
     * JSON-LD para páginas internas simples: WebPage + BreadcrumbList.
     *
     * Objetivo de SEO: amarrar toda página interna ao mesmo WebSite/negócio
     * (@id compartilhado com partials/jsonld-home) e declarar o caminho até a
     * home. É isso que dá ao Google a hierarquia "domínio pai → páginas filhas",
     * em vez de páginas soltas competindo entre si nos resultados.
     *
     * Parâmetros (passar sempre pelo @include):
     *   $breadcrumbs   array de ['label' => string, 'url' => string], começando na home
     *   $pageName      título curto da página (opcional)
     *   $pageDesc      descrição da página (opcional)
     */
    $siteUrl = rtrim((string) business('site_url', config('app.url')), '/');
    $businessId = $siteUrl.'/#empresa';
    $websiteId = $siteUrl.'/#website';

    $crumbs = $breadcrumbs ?? [];
    $currentUrl = $crumbs !== []
        ? ($crumbs[array_key_last($crumbs)]['url'] ?? absolute_url(request()->getPathInfo()))
        : absolute_url(request()->getPathInfo());

    $crumbItems = [];
    foreach (array_values($crumbs) as $i => $crumb) {
        $crumbItems[] = [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $crumb['label'],
            'item' => $crumb['url'],
        ];
    }

    $graph = [
        array_filter_null([
            '@type' => 'WebPage',
            '@id' => $currentUrl.'#webpage',
            'url' => $currentUrl,
            'name' => $pageName ?? null,
            'description' => $pageDesc ?? null,
            'inLanguage' => 'pt-BR',
            'isPartOf' => ['@id' => $websiteId],
            'about' => ['@id' => $businessId],
            'breadcrumb' => $crumbItems !== [] ? ['@id' => $currentUrl.'#breadcrumb'] : null,
        ]),
    ];

    if ($crumbItems !== []) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $currentUrl.'#breadcrumb',
            'itemListElement' => $crumbItems,
        ];
    }

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
