<?php

return [

    'name' => env('APP_NAME', 'Murilo Detail'),

    'phone_display' => '(41) 98793-3560',
    'phone_international' => '+5541987933560',
    'whatsapp_number' => '5541987933560',
    'whatsapp_default_message' => 'Olá! Encontrei a Murilo Detail pelo Google e gostaria de mais informações.',

    'city' => 'Curitiba',
    'state' => 'PR',
    'state_full' => 'Paraná',
    'country' => 'BR',
    'country_name' => 'Brasil',
    'locale' => 'pt-BR',
    'currency' => 'BRL',
    'neighborhood' => 'Novo Mundo',

    'description' => 'Estética automotiva no Novo Mundo, Curitiba, com lavagem detalhada, higienização interna e proteção de pintura. Agende seu atendimento com a Murilo Detail.',

    'seo' => [
        'home_title' => 'Murilo Detail | Estética Automotiva no Novo Mundo, Curitiba',
        'home_description' => 'Estética automotiva no Novo Mundo, Curitiba, com lavagem detalhada, higienização interna e proteção de pintura. Agende seu atendimento com a Murilo Detail.',
        'og_title' => 'Murilo Detail | Estética Automotiva em Curitiba',
        'og_description' => 'Lavagem detalhada, higienização interna e proteção automotiva no Novo Mundo, Curitiba.',
        'twitter_title' => 'Murilo Detail | Estética Automotiva em Curitiba',
        'twitter_description' => 'Estética automotiva no Novo Mundo, Curitiba.',
        'robots' => 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
        'author' => 'Murilo Detail',
        'theme_color' => '#f4f5f6',
    ],

    'price_range' => 'R$ 100 a R$ 350',

    'service_area' => [
        'Curitiba',
        'Novo Mundo, Curitiba - PR',
        'Curitiba e região',
    ],

    /*
    |--------------------------------------------------------------------------
    | URLs públicas (preencher APP_URL no .env com o domínio real)
    |--------------------------------------------------------------------------
    */
    'site_url' => rtrim((string) env('APP_URL', 'http://localhost'), '/'),
    'logo_path' => 'murilo-detail-logo-header.webp',
    'og_image_path' => 'images/hero/heroSection.webp',

    /*
    |--------------------------------------------------------------------------
    | Dados opcionais — preencher apenas com informações reais
    | Não exibir placeholders no HTML público.
    |--------------------------------------------------------------------------
    */
    'public_address' => env('PUBLIC_BUSINESS_ADDRESS') ?: null,
    'postal_code' => env('PUBLIC_BUSINESS_POSTAL_CODE') ?: null,
    'opening_hours' => [],
    'google_maps_url' => env('GOOGLE_MAPS_REVIEWS_URL') ?: env('PUBLIC_GOOGLE_BUSINESS_URL', ''),
    'instagram_url' => env('PUBLIC_INSTAGRAM_URL') ?: null,
    'email' => env('PUBLIC_BUSINESS_EMAIL') ?: null,

    /*
    |--------------------------------------------------------------------------
    | Google Places (somente servidor)
    |--------------------------------------------------------------------------
    */
    'google_places_api_key' => env('GOOGLE_PLACES_API_KEY'),
    'google_place_id' => env('GOOGLE_PLACE_ID'),
    'google_reviews_cache_seconds' => (int) env('GOOGLE_REVIEWS_CACHE_SECONDS', 21600),

];
