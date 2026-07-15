<footer class="border-t border-white/10 bg-md-black py-12 text-md-text-on-dark-muted sm:py-14 lg:py-16" role="contentinfo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-8 lg:grid-cols-4 lg:gap-10">
            <div class="md:max-w-sm">
                <a href="{{ route('home') }}#inicio"
                    class="inline-block transition-opacity duration-200 hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">
                    <img src="{{ asset('murilo-detail-logo-header.png') }}" alt="Murilo Detail — estética automotiva em Curitiba"
                        class="h-20 w-auto max-w-[360px] object-contain object-left brightness-110 sm:h-24 sm:max-w-[420px] md:h-[5.5rem] md:max-w-[500px]"
                        width="500" height="96" decoding="async" />
                </a>
                <p class="mt-4 text-sm leading-relaxed text-md-text-on-dark-muted">
                    Estética automotiva com foco em cuidado, detalhe e resultado.
                </p>
            </div>

            <nav class="min-w-0" aria-label="Rodapé">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#d0ac63]">Navegação</p>
                <ul class="mt-4 flex flex-col gap-2.5 text-sm text-md-text-on-dark-muted" role="list">
                    <li><a href="{{ route('home') }}#inicio"
                            class="transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">Início</a>
                    </li>
                    <li><a href="{{ route('servicos') }}"
                            class="transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">Serviços</a>
                    </li>
                    <li><a href="{{ route('sobre') }}"
                            class="transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">Sobre</a>
                    </li>
                    <li><a href="{{ route('contato') }}"
                            class="transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">Contato</a>
                    </li>
                    <li><a href="{{ route('politicas') }}"
                            class="transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">Políticas de atendimento</a>
                    </li>
                </ul>
            </nav>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#d0ac63]">Contato</p>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-md-text-on-dark-muted" role="list">
                    <li>
                        <a href="{{ wa_url('Oi! Quero orçar uma lavagem detalhada em Curitiba. Meu bairro: ____. Carro: ____.') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex items-center gap-2 text-white transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">
                            <i class="fa-brands fa-whatsapp text-md-whatsapp" aria-hidden="true"></i>
                            WhatsApp
                        </a>
                    </li>
                    <li class="leading-relaxed">
                        <span class="text-white/80">{{ business('city') }} – {{ business('state') }}</span>
                        <span class="text-white/45"> ({{ business('neighborhood') }})</span>
                    </li>
                    <li>
                        <a href="tel:{{ business('phone_international') }}"
                            class="transition-colors duration-200 hover:text-[#d0ac63] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-gold">
                            {{ business('phone_display') }}
                        </a>
                    </li>
                </ul>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#d0ac63]">Importante</p>
                <p class="mt-4 text-sm leading-relaxed text-md-text-on-dark-muted">
                    Atendimento realizado em espaço próprio. Disponível também opção de busca e entrega do veículo,
                    conforme a localização.
                </p>
            </div>
        </div>

        <div class="mt-10 border-t border-white/10 pt-8 sm:mt-12 sm:pt-10">
            <p class="text-center text-xs text-white/45 sm:text-sm">
                © {{ date('Y') }} {{ business('name') }}. Todos os direitos reservados.
            </p>
        </div>
    </div>
</footer>
