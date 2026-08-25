<header class="sticky top-4 z-50 w-full px-4 sm:px-6" data-mobile-menu>
    <div class="relative mx-auto max-w-5xl">
        <div
            class="md-header-shell group relative z-10 flex items-center justify-between gap-3 rounded-full px-4 py-2.5 transition duration-300 ease-out sm:gap-8 sm:px-6 sm:py-3.5">
            <a href="{{ route('home') }}#inicio"
                class="shrink-0 rounded-full transition duration-300 ease-out hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold"
                aria-label="Murilo Detail — ir para a página inicial">
                <img src="{{ asset('murilo-detail-logo-header.png') }}" alt="Murilo Detail — estética automotiva em Curitiba"
                    class="h-11 w-auto max-w-[200px] object-contain object-left sm:h-12 sm:max-w-[240px] md:h-14 md:max-w-[280px]"
                    width="280" height="56" decoding="async" />
            </a>

            <nav class="hidden items-center gap-5 md:flex lg:gap-7" aria-label="Principal">
                <a href="{{ route('home') }}#inicio" class="md-nav-link">Início</a>
                <a href="{{ route('servicos') }}" class="md-nav-link">Serviços</a>
                <a href="{{ route('home') }}#orcamento" class="md-nav-link">Orçamento</a>
                <a href="{{ route('home') }}#planos" class="md-nav-link">Planos</a>
                <a href="{{ route('sobre') }}" class="md-nav-link">Sobre</a>
                <a href="{{ route('contato') }}" class="md-nav-link">Contato</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                {{-- Mobile: botão redondo só com ícone (mesma altura/largura do hambúrguer).
                     A partir de sm:, vira a pílula com texto — por isso o padding/gap só entram no sm:. --}}
                <a href="{{ wa_url() }}"
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-md-whatsapp text-white shadow-[0_8px_20px_rgba(37,211,102,0.2)] transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-md-whatsapp-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-whatsapp/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white sm:h-auto sm:w-auto sm:gap-2 sm:rounded-2xl sm:px-4 sm:py-2.5 sm:text-sm sm:font-semibold"
                    aria-label="Agendar atendimento pelo WhatsApp">
                    <i class="fa-brands fa-whatsapp text-base text-white" aria-hidden="true"></i>
                    <span class="hidden sm:inline">WhatsApp</span>
                </a>

                {{-- Hambúrguer: só existe em mobile/tablet (md:hidden). Ícone animado via CSS,
                     controlado pela classe .is-open no <header> (resources/js/mobile-menu.js). --}}
                <button type="button" data-mobile-menu-toggle
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-md-border bg-md-surface transition duration-300 ease-out hover:border-md-gold/40 hover:bg-md-gold-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50 md:hidden"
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
            class="fixed inset-0 z-0 hidden bg-md-black/45 backdrop-blur-sm md:hidden" aria-hidden="true" hidden></div>

        {{-- Painel do menu mobile: dropdown ancorado logo abaixo da pílula do header. --}}
        <nav id="menu-mobile-painel" data-mobile-menu-panel
            class="absolute inset-x-0 top-full z-10 mt-3 hidden overflow-hidden rounded-3xl border border-md-border bg-md-surface shadow-[var(--shadow-card)] md:hidden"
            aria-label="Menu principal" hidden>
            <ul class="flex flex-col gap-1 p-3" role="list">
                <li><a href="{{ route('home') }}#inicio" class="md-mobile-nav-link">Início</a></li>
                <li><a href="{{ route('servicos') }}" class="md-mobile-nav-link">Serviços</a></li>
                <li><a href="{{ route('home') }}#orcamento" class="md-mobile-nav-link">Orçamento</a></li>
                <li><a href="{{ route('home') }}#planos" class="md-mobile-nav-link">Planos</a></li>
                <li><a href="{{ route('sobre') }}" class="md-mobile-nav-link">Sobre</a></li>
                <li><a href="{{ route('contato') }}" class="md-mobile-nav-link">Contato</a></li>
            </ul>
            <div class="border-t border-md-border-light p-3">
                @include('partials.whatsapp-cta', [
                    'label' => 'Agendar atendimento pelo WhatsApp',
                    'class' => 'md-btn-whatsapp w-full rounded-2xl px-6 py-3.5',
                ])
            </div>
        </nav>
    </div>
</header>
