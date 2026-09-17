<header class="md-header-shell sticky top-0 z-50 w-full" data-mobile-menu>
    <div class="md-container flex items-center justify-between gap-3 py-2.5 sm:gap-6 sm:py-3 md:py-3.5">
        <a href="{{ route('home') }}#inicio"
            class="shrink-0 rounded-lg transition duration-300 ease-out focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan"
            aria-label="Murilo Detail — ir para a página inicial">
            <img src="{{ asset('murilo-detail-logo-header.webp') }}" alt="Murilo Detail — estética automotiva em Curitiba"
                class="h-7 w-auto max-w-[130px] object-contain object-left sm:h-8 sm:max-w-[150px] md:h-9 md:max-w-[170px]"
                width="280" height="56" decoding="async" />
        </a>

        <nav class="hidden items-center gap-5 md:flex lg:gap-7" aria-label="Principal">
            <a href="{{ route('home') }}#inicio" class="md-nav-link">Início</a>
            <a href="{{ route('servicos') }}" class="md-nav-link">Serviços</a>
            <a href="{{ route('home') }}#resultados" class="md-nav-link">Resultados</a>
            <a href="{{ route('sobre') }}" class="md-nav-link">Sobre</a>
            <a href="{{ route('contato') }}" class="md-nav-link">Contato</a>
        </nav>

        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
            {{-- Mobile: botão redondo só com ícone (mesma altura/largura do hambúrguer).
                 A partir de sm:, vira a pílula com texto — por isso o padding/gap só entram no sm:. --}}
            <a href="{{ wa_url() }}"
                target="_blank" rel="noopener noreferrer"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-md-black text-white transition duration-300 ease-out hover:bg-md-black-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-cyan/50 focus-visible:ring-offset-2 focus-visible:ring-offset-md-surface sm:h-auto sm:w-auto sm:gap-2 sm:rounded-lg sm:px-4 sm:py-2.5 sm:text-sm sm:font-semibold"
                aria-label="WhatsApp">
                <i class="fa-brands fa-whatsapp text-base text-md-whatsapp" aria-hidden="true"></i>
                <span class="hidden sm:inline">WhatsApp</span>
            </a>

            {{-- Hambúrguer: só existe em mobile/tablet (md:hidden). Ícone animado via CSS,
                 controlado pela classe .is-open no <header> (resources/js/mobile-menu.js). --}}
            <button type="button" data-mobile-menu-toggle
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-md-border bg-md-surface transition duration-300 ease-out hover:border-md-cyan/40 hover:bg-md-bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-cyan/50 md:hidden"
                aria-expanded="false" aria-controls="menu-mobile-painel" aria-label="Abrir menu">
                <span class="relative flex h-4 w-[1.15rem] flex-col justify-between" aria-hidden="true">
                    <span data-mobile-menu-bar
                        class="block h-0.5 w-full origin-center rounded-full bg-md-text transition duration-300 ease-out"></span>
                    <span data-mobile-menu-bar
                        class="block h-0.5 w-full origin-center rounded-full bg-md-text transition duration-300 ease-out"></span>
                    <span data-mobile-menu-bar
                        class="block h-0.5 w-full origin-center rounded-full bg-md-text transition duration-300 ease-out"></span>
                </span>
            </button>
        </div>
    </div>

    {{-- Fundo escurecido atrás do painel — cobre a tela toda, fecha o menu ao ser clicado. --}}
    <div data-mobile-menu-backdrop
        class="fixed inset-0 z-40 hidden bg-md-black/45 backdrop-blur-sm md:hidden" aria-hidden="true" hidden></div>

    {{-- Painel do menu mobile: dropdown ancorado logo abaixo da barra do header, sem cantos
         arredondados — é uma extensão da barra, não um cartão flutuante. --}}
    <nav id="menu-mobile-painel" data-mobile-menu-panel
        class="absolute inset-x-0 top-full z-40 hidden overflow-hidden border-t border-md-border-light bg-md-surface shadow-[var(--shadow-card)] md:hidden"
        aria-label="Menu principal" hidden>
        <ul class="flex flex-col gap-1 p-3" role="list">
            <li><a href="{{ route('home') }}#inicio" class="md-mobile-nav-link">Início</a></li>
            <li><a href="{{ route('servicos') }}" class="md-mobile-nav-link">Serviços</a></li>
            <li><a href="{{ route('home') }}#resultados" class="md-mobile-nav-link">Resultados</a></li>
            <li><a href="{{ route('sobre') }}" class="md-mobile-nav-link">Sobre</a></li>
            <li><a href="{{ route('contato') }}" class="md-mobile-nav-link">Contato</a></li>
        </ul>
        <div class="border-t border-md-border-light p-3">
            @include('partials.whatsapp-cta', [
                'label' => 'Agendar atendimento pelo WhatsApp',
                'class' => 'md-btn-whatsapp w-full rounded-lg px-6 py-3.5',
            ])
        </div>
    </nav>
</header>
