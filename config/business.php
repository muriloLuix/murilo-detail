<?php

return [

    'name' => env('APP_NAME', 'Murilo Detail'),

    'phone_display' => '(41) 99540-2028',
    'phone_international' => '+5541995402028',
    'whatsapp_number' => '5541995402028',

    'city' => 'Curitiba',
    'state' => 'PR',
    'state_full' => 'Paraná',
    'country' => 'BR',
    'country_name' => 'Brasil',
    'locale' => 'pt-BR',
    'currency' => 'BRL',

    'description' =>
        'Estética automotiva e lavagem detalhada em Curitiba. Limpeza interna e externa, cuidados com pintura, vidros, couro, rodas e acabamentos, com atendimento agendado.',

    'service_area' => [
        'Curitiba',
        'Curitiba e região',
    ],

    'neighborhood' => 'Novo Mundo',

    /*
    |--------------------------------------------------------------------------
    | URLs públicas (preencher APP_URL no .env)
    |--------------------------------------------------------------------------
    */
    'site_url' => rtrim((string) env('APP_URL', 'http://localhost'), '/'),
    'logo_path' => 'murilo-detail-logo-header.png',
    'og_image_path' => 'images/hero/heroSection.png',

    /*
    |--------------------------------------------------------------------------
    | TODO: preencher quando houver dados oficiais
    |--------------------------------------------------------------------------
    */
    'public_address' => null, // TODO: endereço completo público (se autorizado)
    'postal_code' => null, // TODO: CEP
    'opening_hours' => [], // TODO: horários de funcionamento
    'google_maps_url' => env('GOOGLE_MAPS_REVIEWS_URL', ''), // URL do perfil / avaliações no Google
    'instagram_url' => null, // TODO: perfil Instagram
    'email' => null, // TODO: e-mail público de contato

    /*
    |--------------------------------------------------------------------------
    | Google Places (somente servidor)
    |--------------------------------------------------------------------------
    */
    'google_places_api_key' => env('GOOGLE_PLACES_API_KEY'),
    'google_place_id' => env('GOOGLE_PLACE_ID'),
    'google_reviews_cache_seconds' => (int) env('GOOGLE_REVIEWS_CACHE_SECONDS', 21600),

];
