{{-- Dock: links absolutos para home + página de serviços --}}
<header class="sticky top-4 z-50 w-full px-4 sm:px-6">
    <div class="mx-auto max-w-5xl">
        <div
            class="group relative flex items-center justify-between gap-3 rounded-full border border-zinc-900/10 bg-[#FDFBF7]/80 px-4 py-2 shadow-[0_18px_40px_-24px_rgba(0,0,0,0.35)] backdrop-blur-xl transition duration-300 ease-out hover:border-zinc-900/15 hover:bg-[#FDFBF7]/90 hover:shadow-[0_26px_60px_-38px_rgba(0,0,0,0.45)] sm:gap-8 sm:px-6 sm:py-3">
            <div class="pointer-events-none absolute inset-0 rounded-full ring-1 ring-transparent transition duration-300 group-hover:ring-[#C7B08A]/25"
                aria-hidden="true"></div>
            <a href="{{ route('home') }}#inicio"
                class="shrink-0 rounded-full transition duration-300 ease-out hover:-translate-y-0.5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">
                <img src="{{ asset('murilo-detail-logo-header.png') }}" alt="Murilo Detail"
                    class="h-11 w-auto max-w-[220px] object-contain object-left transition duration-300 ease-out group-hover:brightness-[1.02] sm:h-12 sm:max-w-[260px] md:h-14 md:max-w-[300px]"
                    width="300" height="56" decoding="async" />
            </a>
            <nav class="hidden items-center gap-6 md:flex lg:gap-8" aria-label="Principal">
                <a href="{{ route('home') }}#inicio"
                    class="relative rounded-full px-2.5 py-1.5 text-sm text-zinc-700 transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-zinc-950/5 hover:text-zinc-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] after:absolute after:inset-x-2.5 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-gradient-to-r after:from-transparent after:via-zinc-950/45 after:to-transparent after:transition after:duration-300 after:ease-out hover:after:scale-x-100">Início</a>
                <a href="{{ route('servicos') }}"
                    class="relative rounded-full px-2.5 py-1.5 text-sm text-zinc-700 transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-zinc-950/5 hover:text-zinc-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] after:absolute after:inset-x-2.5 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-gradient-to-r after:from-transparent after:via-zinc-950/45 after:to-transparent after:transition after:duration-300 after:ease-out hover:after:scale-x-100">Serviços</a>
                <a href="{{ route('sobre') }}"
                    class="relative rounded-full px-2.5 py-1.5 text-sm text-zinc-700 transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-zinc-950/5 hover:text-zinc-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] after:absolute after:inset-x-2.5 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-gradient-to-r after:from-transparent after:via-zinc-950/45 after:to-transparent after:transition after:duration-300 after:ease-out hover:after:scale-x-100">Sobre</a>
                <a href="{{ route('contato') }}"
                    class="relative rounded-full px-2.5 py-1.5 text-sm text-zinc-700 transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-zinc-950/5 hover:text-zinc-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] after:absolute after:inset-x-2.5 after:-bottom-0.5 after:h-px after:origin-left after:scale-x-0 after:bg-gradient-to-r after:from-transparent after:via-zinc-950/45 after:to-transparent after:transition after:duration-300 after:ease-out hover:after:scale-x-100">Contato</a>
            </nav>
            <a href="https://wa.me/5541999999999?text=Oi%21%20Quero%20or%C3%A7ar%20uma%20lavagem%20detalhada%20em%20Curitiba.%20Meu%20bairro%3A%20____.%20Carro%3A%20____."
                target="_blank" rel="noopener noreferrer"
                class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#25D366] px-3 py-2 text-xs font-semibold text-white shadow-[0_14px_34px_-22px_rgba(0,0,0,0.45)] ring-1 ring-white/20 transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-[#1ebe5d] hover:shadow-[0_22px_55px_-35px_rgba(0,0,0,0.55)] active:translate-y-0 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] sm:gap-2 sm:px-4 sm:text-sm">
                <i class="fa-brands fa-whatsapp text-base text-white transition duration-300 ease-out group-hover:translate-x-[1px] sm:text-lg"
                    aria-hidden="true"></i>
                <span class="hidden sm:inline">WhatsApp</span>
            </a>
        </div>
    </div>
</header>
