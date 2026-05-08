<footer class="border-t border-zinc-900/10 bg-[#FBF8F3] py-12 sm:py-14 lg:py-16" role="contentinfo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-8 lg:grid-cols-4 lg:gap-10">
            <div class="md:max-w-sm">
                <a href="{{ route('home') }}#inicio"
                    class="inline-block transition-opacity duration-200 hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">
                    <img src="{{ asset('murilo-detail-logo-header.png') }}" alt="Murilo Detail"
                        class="h-20 w-auto max-w-[360px] object-contain object-left sm:h-24 sm:max-w-[420px] md:h-[5.5rem] md:max-w-[500px]"
                        width="500" height="96" decoding="async" />
                </a>
                <p class="mt-4 text-sm leading-relaxed text-zinc-700">
                    Estética automotiva com foco em cuidado, detalhe e resultado.
                </p>
            </div>

            <nav class="min-w-0" aria-label="Rodapé">
                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-900">Navegação</p>
                <ul class="mt-4 flex flex-col gap-2.5 text-sm text-zinc-700" role="list">
                    <li><a href="{{ route('home') }}#inicio"
                            class="transition-colors duration-200 hover:text-zinc-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">Início</a>
                    </li>
                    <li><a href="{{ route('servicos') }}"
                            class="transition-colors duration-200 hover:text-zinc-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">Serviços</a>
                    </li>
                    <li><a href="{{ route('sobre') }}"
                            class="transition-colors duration-200 hover:text-zinc-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">Sobre</a>
                    </li>
                    <li><a href="{{ route('contato') }}"
                            class="transition-colors duration-200 hover:text-zinc-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">Contato</a>
                    </li>
                </ul>
            </nav>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-900">Contato</p>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-zinc-700" role="list">
                    <li>
                        <a href="https://wa.me/5541999999999?text=Oi%21%20Quero%20or%C3%A7ar%20uma%20lavagem%20detalhada%20em%20Curitiba.%20Meu%20bairro%3A%20____.%20Carro%3A%20____."
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 text-zinc-800 transition-colors duration-200 hover:text-zinc-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#C7B08A]">
                            <i class="fa-brands fa-whatsapp text-[#25D366]" aria-hidden="true"></i>
                            WhatsApp
                        </a>
                    </li>
                    <li class="leading-relaxed">
                        <span class="text-zinc-700">Curitiba – PR</span>
                        <span class="text-zinc-500"> (Novo Mundo)</span>
                    </li>
                </ul>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-900">Importante</p>
                <p class="mt-4 text-sm leading-relaxed text-zinc-700">
                    Atendimento realizado em espaço próprio. Disponível também opção de busca e entrega do veículo,
                    conforme a localização.
                </p>
            </div>
        </div>

        <div class="mt-10 border-t border-zinc-900/10 pt-8 sm:mt-12 sm:pt-10">
            <p class="text-center text-xs text-zinc-500 sm:text-sm">
                © 2026 Murilo Detail. Todos os direitos reservados.
            </p>
        </div>
    </div>
</footer>
