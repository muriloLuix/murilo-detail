<!DOCTYPE html>
<html lang="pt-BR" class="bg-md-bg">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    @php
        $seo = business('seo', []);
        $pageTitle = trim($__env->yieldContent('title', $seo['home_title'] ?? business('name')));
        $pageDescription = trim($__env->yieldContent('meta_description', business('description')));
        $canonical = trim($__env->yieldContent('canonical', absolute_url(request()->getPathInfo())));
        $ogType = trim($__env->yieldContent('og_type', 'website'));
        $ogTitle = trim($__env->yieldContent('og_title', $pageTitle));
        $ogDescription = trim($__env->yieldContent('og_description', $pageDescription));
        $ogImage = trim($__env->yieldContent('og_image', business_asset_url(business('og_image_path'))));
        $ogUrl = trim($__env->yieldContent('og_url', $canonical));
        $twitterTitle = trim($__env->yieldContent('twitter_title', $ogTitle));
        $twitterDescription = trim($__env->yieldContent('twitter_description', $ogDescription));
        $robots = trim($__env->yieldContent('robots', $seo['robots'] ?? 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1'));
        $themeColor = $seo['theme_color'] ?? '#f7f5f0';
        $author = $seo['author'] ?? business('name');
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}" />
    <meta name="robots" content="{{ $robots }}" />
    <meta name="author" content="{{ $author }}" />
    <meta name="theme-color" content="{{ $themeColor }}" />
    <meta name="format-detection" content="telephone=yes" />
    <link rel="canonical" href="{{ $canonical }}" />

    <meta property="og:locale" content="pt_BR" />
    <meta property="og:type" content="{{ $ogType }}" />
    <meta property="og:site_name" content="{{ business('name') }}" />
    <meta property="og:title" content="{{ $ogTitle }}" />
    <meta property="og:description" content="{{ $ogDescription }}" />
    <meta property="og:url" content="{{ $ogUrl }}" />
    <meta property="og:image" content="{{ $ogImage }}" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $twitterTitle }}" />
    <meta name="twitter:description" content="{{ $twitterDescription }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link rel="apple-touch-icon" href="{{ asset('murilo-detail-logo-header.png') }}" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Montserrat:wght@400;500;600&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'" />
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Montserrat:wght@400;500;600&display=swap"
            rel="stylesheet" />
    </noscript>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" media="print" onload="this.media='all'" />
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
            crossorigin="anonymous" referrerpolicy="no-referrer" />
    </noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('jsonld')
    @stack('head')
</head>

<body
    class="bg-md-bg font-sans text-md-text antialiased opacity-0 transition-opacity duration-500 ease-out motion-reduce:opacity-100 motion-reduce:transition-none selection:bg-md-gold-soft selection:text-md-gold-ink">
    <a href="#conteudo-principal"
        class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-md-surface focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-md-text focus:shadow-lg focus:outline focus:outline-2 focus:outline-md-gold">
        Ir para o conteúdo principal
    </a>
    @include('partials.site-header')
    <main id="conteudo-principal">
        @yield('content')
    </main>
    @include('partials.site-footer')
</body>

</html>
