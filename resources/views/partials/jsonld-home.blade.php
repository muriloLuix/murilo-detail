@php
    /**
     * JSON-LD da página inicial — AutoWash + WebSite.
     * Não inclui address/sameAs/AggregateRating sem dados reais.
     */
    $siteUrl = rtrim((string) business('site_url', config('app.url')), '/');
    $businessId = $siteUrl.'/#empresa';
    $websiteId = $siteUrl.'/#website';
    $logoUrl = business_asset_url(business('logo_path'));
    $imageUrl = business_asset_url(business('og_image_path'));

    $sameAs = array_values(array_filter([
        business('instagram_url'),
        business('google_maps_url') ?: null,
    ], fn ($v) => filled($v)));

    $offerServices = [
        ['name' => 'Lavagem detalhada', 'url' => absolute_url('/servicos/lavagem-detalhada-curitiba')],
        ['name' => 'Higienização interna automotiva', 'url' => absolute_url('/servicos/higienizacao-interna-curitiba')],
        ['name' => 'Proteção de pintura automotiva', 'url' => absolute_url('/servicos/protecao-pintura-automotiva-curitiba')],
        ['name' => 'Limpeza detalhada de motor', 'url' => absolute_url('/servicos/limpeza-motor-curitiba')],
    ];

    $catalogItems = [];
    foreach ($offerServices as $item) {
        $catalogItems[] = [
            '@type' => 'Offer',
            'itemOffered' => [
                '@type' => 'Service',
                'name' => $item['name'],
                'url' => $item['url'],
                'provider' => ['@id' => $businessId],
                'areaServed' => [
                    '@type' => 'City',
                    'name' => business('city'),
                ],
            ],
        ];
    }

    $autoWash = array_filter_null([
        '@type' => 'AutoWash',
        '@id' => $businessId,
        'name' => business('name'),
        'url' => $siteUrl.'/',
        'logo' => $logoUrl,
        'image' => [$imageUrl],
        'description' =>
            'Estética automotiva no Novo Mundo, Curitiba, com lavagem detalhada, higienização interna e proteção de pintura.',
        'telephone' => business('phone_international'),
        'priceRange' => business('price_range'),
        'contactPoint' => array_filter_null([
            '@type' => 'ContactPoint',
            'telephone' => business('phone_international'),
            'contactType' => 'customer service',
            'url' => wa_url(),
            'availableLanguage' => 'pt-BR',
        ]),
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
        'address' => array_filter_null([
            '@type' => 'PostalAddress',
            'streetAddress' => business('public_address'),
            'addressLocality' => business('city'),
            'addressRegion' => business('state'),
            'postalCode' => business('postal_code'),
            'addressCountry' => business('country'),
        ]),
        'sameAs' => $sameAs !== [] ? $sameAs : null,
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Serviços de estética automotiva',
            'itemListElement' => $catalogItems,
        ],
    ]);

    // Omite address se só tiver cidade/estado sem rua (evita endereço incompleto enganoso)
    if (empty(business('public_address'))) {
        unset($autoWash['address']);
    }

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => [
            $autoWash,
            array_filter_null([
                '@type' => 'WebSite',
                '@id' => $websiteId,
                'url' => $siteUrl.'/',
                'name' => business('name'),
                'inLanguage' => 'pt-BR',
                'publisher' => [
                    '@id' => $businessId,
                ],
            ]),
        ],
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
