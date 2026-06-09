<!DOCTYPE html>
<html lang="pt-BR" class="bg-zinc-950">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>@yield('title', 'Murilo Detail')</title>
    <meta name="description"
        content="@yield('meta_description', 'Estética automotiva e lavagem detalhada em Curitiba — Murilo Detail.')" />
    <meta name="robots" content="index,follow" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" />
    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Montserrat:wght@400;500;600&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-zinc-950 font-sans text-zinc-300 antialiased opacity-0 transition-opacity duration-500 ease-out motion-reduce:opacity-100 motion-reduce:transition-none selection:bg-[#C7B08A]/25 selection:text-white">
    @include('partials.site-header')
    <main>
        @yield('content')
    </main>
    @include('partials.site-footer')
</body>

</html>
