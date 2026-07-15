@php
    $siteUrl = rtrim((string) business('site_url', config('app.url')), '/');
    $businessId = $siteUrl.'/#business';
    $websiteId = $siteUrl.'/#website';
    $logoUrl = business_asset_url(business('logo_path'));
    $imageUrl = business_asset_url(business('og_image_path'));
    $packages = config('pricing.packages', []);

    $catalogItems = [];
    foreach ($packages as $index => $package) {
        $offers = [];
        foreach ($package['precos'] ?? [] as $preco) {
            if (! isset($preco['valor'])) {
                continue;
            }
            $offers[] = [
                '@type' => 'Offer',
                'name' => $package['nome'].' — '.$preco['label'],
                'price' => (string) $preco['valor'],
                'priceCurrency' => 'BRL',
                'availability' => 'https://schema.org/InStock',
            ];
        }

        $service = [
            '@type' => 'Service',
            'name' => $package['nome'],
            'description' => $package['subtitulo'] ?? null,
            'provider' => ['@id' => $businessId],
            'areaServed' => [
                '@type' => 'City',
                'name' => business('city'),
            ],
        ];

        if ($offers !== []) {
            $service['offers'] = count($offers) === 1 ? $offers[0] : $offers;
        }

        $catalogItems[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'item' => array_filter_null($service),
        ];
    }

    $graph = [
        array_filter_null([
            '@type' => 'LocalBusiness',
            '@id' => $businessId,
            'name' => business('name'),
            'url' => $siteUrl.'/',
            'logo' => $logoUrl,
            'image' => $imageUrl,
            'description' => business('description'),
            'telephone' => business('phone_international'),
            'areaServed' => [
                [
                    '@type' => 'City',
                    'name' => business('city'),
                ],
                [
                    '@type' => 'AdministrativeArea',
                    'name' => business('state_full'),
                ],
            ],
            'address' => array_filter_null([
                '@type' => 'PostalAddress',
                'addressLocality' => business('city'),
                'addressRegion' => business('state'),
                'addressCountry' => business('country'),
                'streetAddress' => business('public_address'),
                'postalCode' => business('postal_code'),
            ]),
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Serviços de estética automotiva',
                'itemListElement' => $catalogItems,
            ],
        ]),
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
    ];

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($jsonLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
