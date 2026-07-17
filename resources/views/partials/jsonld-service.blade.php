@php
    /** @var array $service */
    $siteUrl = rtrim((string) business('site_url', config('app.url')), '/');
    $businessId = $siteUrl.'/#empresa';
    $pageUrl = absolute_url('/servicos/'.$service['slug']);
    $imageUrl = business_asset_url($service['image'] ?? business('og_image_path'));

    $serviceLd = array_filter_null([
        '@type' => 'Service',
        '@id' => $pageUrl.'#service',
        'name' => $service['name'],
        'description' => $service['meta_description'] ?? $service['intro'] ?? null,
        'url' => $pageUrl,
        'image' => $imageUrl,
        'provider' => [
            '@type' => 'AutoWash',
            '@id' => $businessId,
            'name' => business('name'),
            'url' => $siteUrl.'/',
            'telephone' => business('phone_international'),
        ],
        'areaServed' => [
            [
                '@type' => 'City',
                'name' => business('city'),
            ],
            [
                '@type' => 'Place',
                'name' => business('neighborhood').', '.business('city').' - '.business('state'),
            ],
        ],
    ]);

    $breadcrumbLd = [
        '@type' => 'BreadcrumbList',
        '@id' => $pageUrl.'#breadcrumb',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Início',
                'item' => $siteUrl.'/',
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Serviços',
                'item' => absolute_url('/servicos'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $service['short_name'] ?? $service['name'],
                'item' => $pageUrl,
            ],
        ],
    ];

    $graph = [$serviceLd, $breadcrumbLd];

    if (! empty($service['faqs'])) {
        $faqEntities = [];
        foreach ($service['faqs'] as $faq) {
            $faqEntities[] = [
                '@type' => 'Question',
                'name' => $faq['pergunta'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['resposta'],
                ],
            ];
        }
        $graph[] = [
            '@type' => 'FAQPage',
            '@id' => $pageUrl.'#faq',
            'mainEntity' => $faqEntities,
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
