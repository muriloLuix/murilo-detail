<!DOCTYPE html>
<html lang="pt-BR" class="bg-md-bg">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    @php
        $pageTitle = trim($__env->yieldContent('title', business('name').' | Estética Automotiva e Lavagem Detalhada em Curitiba'));
        $pageDescription = trim($__env->yieldContent('meta_description', business('description')));
        $canonical = trim($__env->yieldContent('canonical', url()->current()));
        $ogType = trim($__env->yieldContent('og_type', 'website'));
        $ogImage = trim($__env->yieldContent('og_image', business_asset_url(business('og_image_path'))));
        $ogUrl = trim($__env->yieldContent('og_url', $canonical));
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}" />
    <meta name="robots" content="@yield('robots', 'index,follow')" />
    <link rel="canonical" href="{{ $canonical }}" />

    <meta property="og:type" content="{{ $ogType }}" />
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:site_name" content="{{ business('name') }}" />
    <meta property="og:title" content="{{ $pageTitle }}" />
    <meta property="og:description" content="{{ $pageDescription }}" />
    <meta property="og:url" content="{{ $ogUrl }}" />
    <meta property="og:image" content="{{ $ogImage }}" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $pageTitle }}" />
    <meta name="twitter:description" content="{{ $pageDescription }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    <meta name="theme-color" content="#f7f5f0" />
    <meta name="format-detection" content="telephone=yes" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Montserrat:wght@400;500;600&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('partials.jsonld')
    @stack('head')
</head>

<body
    class="bg-md-bg font-sans text-md-text antialiased opacity-0 transition-opacity duration-500 ease-out motion-reduce:opacity-100 motion-reduce:transition-none selection:bg-md-gold-soft selection:text-md-gold-ink">
    @include('partials.site-header')
    <main id="conteudo-principal">
        @yield('content')
    </main>
    @include('partials.site-footer')
</body>

</html>
