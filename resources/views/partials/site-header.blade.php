<header class="sticky top-4 z-50 w-full px-4 sm:px-6">
    <div class="mx-auto max-w-5xl">
        <div
            class="group relative flex items-center justify-between gap-3 rounded-full border border-white/10 bg-zinc-900/75 px-4 py-2 shadow-[0_18px_50px_-24px_rgba(0,0,0,0.65)] backdrop-blur-xl transition duration-300 ease-out hover:border-[#C7B08A]/25 hover:bg-zinc-900/90 sm:gap-8 sm:px-6 sm:py-3">
            <div class="pointer-events-none absolute inset-0 rounded-full ring-1 ring-transparent transition duration-300 group-hover:ring-[#C7B08A]/20"
                aria-hidden="true"></div>
            <a href="{{ route('home') }}#inicio"
                class="shrink-0 rounded-full transition duration-300 ease-out hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">
                <img src="{{ asset('murilo-detail-logo-header.png') }}" alt="Murilo Detail"
                    class="h-11 w-auto max-w-[220px] object-contain object-left brightness-110 transition duration-300 ease-out group-hover:brightness-[1.15] sm:h-12 sm:max-w-[260px] md:h-14 md:max-w-[300px]"
                    width="300" height="56" decoding="async" />
            </a>
            <nav class="hidden items-center gap-6 md:flex lg:gap-8" aria-label="Principal">
                <a href="{{ route('home') }}#inicio" class="md-nav-link">Início</a>
                <a href="{{ route('servicos') }}" class="md-nav-link">Serviços</a>
                <a href="{{ route('sobre') }}" class="md-nav-link">Sobre</a>
                <a href="{{ route('contato') }}" class="md-nav-link">Contato</a>
            </nav>
            <a href="https://wa.me/5541999999999?text=Oi%21%20Quero%20or%C3%A7ar%20uma%20lavagem%20detalhada%20em%20Curitiba.%20Meu%20bairro%3A%20____.%20Carro%3A%20____."
                target="_blank" rel="noopener noreferrer"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#25D366] px-3 py-2 text-xs font-semibold text-white shadow-[0_14px_34px_-22px_rgba(0,0,0,0.55)] ring-1 ring-white/15 transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-950 sm:gap-2 sm:px-4 sm:text-sm">
                <i class="fa-brands fa-whatsapp text-base text-white" aria-hidden="true"></i>
                <span class="hidden sm:inline">WhatsApp</span>
            </a>
        </div>
    </div>
</header>
