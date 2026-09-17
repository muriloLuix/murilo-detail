<footer class="border-t border-white/10 bg-md-black py-12 text-md-text-on-dark-muted sm:py-14 lg:py-16" role="contentinfo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-8 lg:grid-cols-4 lg:gap-10">
            <div class="md:max-w-sm">
                <a href="{{ route('home') }}#inicio"
                    class="inline-block transition-opacity duration-200 hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">
                    <img src="{{ asset('murilo-detail-logo-header.webp') }}" alt="Murilo Detail — estética automotiva em Curitiba"
                        class="h-12 w-auto max-w-[230px] object-contain object-left brightness-110 sm:h-14 sm:max-w-[270px]"
                        width="500" height="96" decoding="async" />
                </a>
                <p class="mt-4 text-sm leading-relaxed text-md-text-on-dark-muted">
                    Estética automotiva com foco em cuidado, detalhe e resultado.
                </p>
            </div>

            <nav class="min-w-0" aria-label="Rodapé">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-md-cyan-vivid">Navegação</p>
                <ul class="mt-4 flex flex-col gap-2.5 text-sm text-md-text-on-dark-muted" role="list">
                    <li><a href="{{ route('home') }}#inicio"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Início</a>
                    </li>
                    <li><a href="{{ route('servicos') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Pacotes e serviços</a>
                    </li>
                    <li><a href="{{ route('servicos.show', 'lavagem-detalhada-curitiba') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Lavagem detalhada</a>
                    </li>
                    <li><a href="{{ route('servicos.show', 'higienizacao-interna-curitiba') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Higienização interna</a>
                    </li>
                    <li><a href="{{ route('servicos.show', 'protecao-pintura-automotiva-curitiba') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Proteção de pintura</a>
                    </li>
                    <li><a href="{{ route('sobre') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Sobre</a>
                    </li>
                    <li><a href="{{ route('contato') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Contato</a>
                    </li>
                    <li><a href="{{ route('politicas') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">Políticas de atendimento</a>
                    </li>
                </ul>
            </nav>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-md-cyan-vivid">Contato</p>
                <ul class="mt-4 flex flex-col gap-3 text-sm text-md-text-on-dark-muted" role="list">
                    <li>
                        <a href="{{ wa_url() }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-11 items-center gap-2 text-white transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">
                            <i class="fa-brands fa-whatsapp text-md-whatsapp" aria-hidden="true"></i>
                            WhatsApp
                        </a>
                    </li>
                    <li class="leading-relaxed">
                        <span class="text-white/80">{{ business('city') }} – {{ business('state') }}</span>
                        <span class="text-md-text-on-dark-muted"> ({{ business('neighborhood') }})</span>
                    </li>
                    <li>
                        <a href="tel:{{ business('phone_international') }}"
                            class="transition-colors duration-200 hover:text-md-cyan-vivid focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-md-cyan">
                            {{ business('phone_display') }}
                        </a>
                    </li>
                </ul>
            </div>

            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-md-cyan-vivid">Importante</p>
                <p class="mt-4 text-sm leading-relaxed text-md-text-on-dark-muted">
                    Atendimento realizado em espaço próprio. Disponível também opção de busca e entrega do veículo,
                    conforme a localização.
                </p>
            </div>
        </div>

        <div class="mt-10 border-t border-white/10 pt-8 sm:mt-12 sm:pt-10">
            <p class="text-center text-xs text-md-text-on-dark-muted sm:text-sm">
                © {{ date('Y') }} {{ business('name') }}. Todos os direitos reservados.
            </p>
        </div>
    </div>
</footer>
