<header class="sticky top-4 z-50 w-full px-4 sm:px-6">
    <div class="mx-auto max-w-5xl">
        <div
            class="md-header-shell group relative flex items-center justify-between gap-3 rounded-full px-4 py-2.5 transition duration-300 ease-out sm:gap-8 sm:px-6 sm:py-3.5">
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
            <a href="{{ wa_url() }}"
                target="_blank" rel="noopener noreferrer"
                class="inline-flex min-h-11 shrink-0 items-center gap-1.5 rounded-2xl bg-md-whatsapp px-3 py-2 text-xs font-semibold text-white shadow-[0_8px_20px_rgba(37,211,102,0.2)] transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-md-whatsapp-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-whatsapp/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white sm:gap-2 sm:px-4 sm:text-sm"
                aria-label="Agendar atendimento pelo WhatsApp">
                <i class="fa-brands fa-whatsapp text-base text-white" aria-hidden="true"></i>
                <span class="hidden sm:inline">WhatsApp</span>
            </a>
        </div>
    </div>
</header>
