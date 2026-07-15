@php
    $quotePackages = quote_vehicle_price_map();
    $quoteExtras = config('pricing.adicionais', []);
    $waNumber = business('whatsapp_number');
@endphp

<section id="orcamento" class="md-section-alt" aria-labelledby="orcamento-titulo"
    data-quote-simulator data-wa-number="{{ $waNumber }}">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <p class="md-label">Simulador</p>
            <h2 id="orcamento-titulo" class="md-heading mt-3">Monte uma estimativa para o seu veículo</h2>
            <p class="md-lead mt-4">
                Selecione as características do carro e os cuidados desejados. No final, envie os dados diretamente pelo
                WhatsApp.
            </p>
        </header>

        <div class="mt-12 grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-10">
            <form data-quote-form class="md-card-lg space-y-6 p-5 sm:p-7 lg:col-span-7" novalidate
                data-aos="fade-up" data-aos-delay="60">
                <div>
                    <label for="quote-nome" class="block text-sm font-semibold text-md-text">Nome</label>
                    <input id="quote-nome" name="nome" type="text" autocomplete="name" required
                        class="md-input" data-quote-field="nome" aria-describedby="quote-nome-error" />
                    <p id="quote-nome-error" class="mt-2 hidden text-xs font-medium text-[#b42318]" data-quote-error
                        role="alert"></p>
                </div>

                <div>
                    <label for="quote-modelo" class="block text-sm font-semibold text-md-text">Modelo do veículo</label>
                    <input id="quote-modelo" name="modelo" type="text" required
                        class="md-input" data-quote-field="modelo"
                        placeholder="Ex.: Peugeot 308, Volkswagen Fox, Jeep Renegade"
                        aria-describedby="quote-modelo-error" />
                    <p id="quote-modelo-error" class="mt-2 hidden text-xs font-medium text-[#b42318]" data-quote-error
                        role="alert"></p>
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold text-md-text">Tipo de veículo</legend>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ([
                            'hatch' => 'Hatch ou compacto',
                            'sedan' => 'Sedã',
                            'suv' => 'SUV',
                            'pickup' => 'Picape',
                            'large' => 'Van ou veículo de grande porte',
                        ] as $value => $label)
                            <label
                                class="flex min-h-[2.75rem] cursor-pointer items-center gap-3 rounded-xl border border-md-border bg-md-surface px-3 py-2.5 text-sm text-md-text-secondary transition hover:border-md-gold/35 has-[:checked]:border-md-gold/50 has-[:checked]:bg-md-gold-soft/40">
                                <input type="radio" name="vehicle_type" value="{{ $value }}"
                                    class="h-4 w-4 accent-md-gold-dark" data-quote-field="vehicle_type" required
                                    @checked($value === 'sedan') />
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-2 hidden text-xs font-medium text-[#b42318]" data-quote-error="vehicle_type"
                        role="alert"></p>
                    <p data-quote-vehicle-hint class="mt-2 text-xs text-md-text-muted"></p>
                </fieldset>

                <div>
                    <label for="quote-servico" class="block text-sm font-semibold text-md-text">Serviço ou pacote
                        desejado</label>
                    <select id="quote-servico" name="package" required
                        class="md-input" data-quote-field="package" aria-describedby="quote-servico-error">
                        <option value="" disabled selected>Selecione um pacote</option>
                        @foreach ($quotePackages as $pkg)
                            <option value="{{ $pkg['id'] }}"
                                data-prices='@json($pkg['prices'])'>
                                {{ $pkg['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <p id="quote-servico-error" class="mt-2 hidden text-xs font-medium text-[#b42318]" data-quote-error
                        role="alert"></p>
                </div>

                <fieldset>
                    <legend class="text-sm font-semibold text-md-text">Estado atual do veículo</legend>
                    <div class="mt-3 grid gap-2">
                        @foreach ([
                            'manutencao' => 'Manutenção: sujeira leve',
                            'moderada' => 'Sujidade moderada',
                            'intensa' => 'Sujidade intensa',
                            'avaliacao' => 'Necessita avaliação por fotos',
                        ] as $value => $label)
                            <label
                                class="flex min-h-[2.75rem] cursor-pointer items-center gap-3 rounded-xl border border-md-border bg-md-surface px-3 py-2.5 text-sm text-md-text-secondary transition hover:border-md-gold/35 has-[:checked]:border-md-gold/50 has-[:checked]:bg-md-gold-soft/40">
                                <input type="radio" name="condition" value="{{ $value }}"
                                    data-quote-field="condition" class="h-4 w-4 accent-md-gold-dark" required
                                    @checked($value === 'manutencao') />
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-sm font-semibold text-md-text">Serviços adicionais</legend>
                    <p class="mt-1 text-xs text-md-text-muted">Opcionais — somente itens já oferecidos pela Murilo Detail.
                    </p>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($quoteExtras as $extra)
                            @php
                                $extraId = \Illuminate\Support\Str::slug($extra['nome']);
                            @endphp
                            <label
                                class="flex min-h-[2.75rem] cursor-pointer items-start gap-3 rounded-xl border border-md-border bg-md-surface px-3 py-2.5 text-sm text-md-text-secondary transition hover:border-md-gold/35 has-[:checked]:border-md-gold/40 has-[:checked]:bg-md-surface-hover">
                                <input type="checkbox" name="extras[]" value="{{ $extra['nome'] }}"
                                    data-quote-extra data-extra-value="{{ $extra['valor'] }}"
                                    class="mt-0.5 h-4 w-4 accent-md-gold-dark" />
                                <span>
                                    <span class="block font-medium text-md-text">{{ $extra['nome'] }}</span>
                                    <span class="block text-xs text-md-text-muted">{{ $extra['valor'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset>
                    <legend class="text-sm font-semibold text-md-text">Local do atendimento</legend>
                    <div class="mt-3 grid gap-2">
                        <label
                            class="flex min-h-[2.75rem] cursor-pointer items-center gap-3 rounded-xl border border-md-border bg-md-surface px-3 py-2.5 text-sm text-md-text-secondary transition hover:border-md-gold/35 has-[:checked]:border-md-gold/50 has-[:checked]:bg-md-gold-soft/40">
                            <input type="radio" name="location" value="espaco" data-quote-field="location"
                                class="h-4 w-4 accent-md-gold-dark" checked />
                            <span>Espaço da Murilo Detail</span>
                        </label>
                        <label
                            class="flex min-h-[2.75rem] cursor-pointer items-center gap-3 rounded-xl border border-md-border bg-md-surface px-3 py-2.5 text-sm text-md-text-secondary transition hover:border-md-gold/35 has-[:checked]:border-md-gold/50 has-[:checked]:bg-md-gold-soft/40">
                            <input type="radio" name="location" value="delivery" data-quote-field="location"
                                class="h-4 w-4 accent-md-gold-dark" />
                            <span>Atendimento com deslocamento (busca e entrega)</span>
                        </label>
                    </div>
                    <div data-quote-delivery-fields class="mt-4 hidden grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="quote-bairro" class="block text-sm font-semibold text-md-text">Bairro</label>
                            <input id="quote-bairro" name="bairro" type="text" class="md-input"
                                data-quote-field="bairro" aria-describedby="quote-bairro-error" />
                            <p id="quote-bairro-error" class="mt-2 hidden text-xs font-medium text-[#b42318]"
                                data-quote-error role="alert"></p>
                        </div>
                        <div>
                            <label for="quote-cidade" class="block text-sm font-semibold text-md-text">Cidade</label>
                            <input id="quote-cidade" name="cidade" type="text" class="md-input"
                                data-quote-field="cidade" value="Curitiba"
                                aria-describedby="quote-cidade-error" />
                            <p id="quote-cidade-error" class="mt-2 hidden text-xs font-medium text-[#b42318]"
                                data-quote-error role="alert"></p>
                        </div>
                        <p class="sm:col-span-2 text-xs text-md-text-muted">
                            A disponibilidade e a taxa de deslocamento são confirmadas pelo WhatsApp.
                        </p>
                    </div>
                </fieldset>

                <div>
                    <label for="quote-obs" class="block text-sm font-semibold text-md-text">Observações
                        <span class="font-normal text-md-text-muted">(opcional)</span></label>
                    <textarea id="quote-obs" name="observacoes" rows="4" class="md-input resize-y"
                        data-quote-field="observacoes"
                        placeholder="Manchas, pelos, odor, sujeira intensa, bancos de couro ou necessidades específicas."></textarea>
                </div>

                <p class="text-xs leading-relaxed text-md-text-muted">
                    Esta é uma estimativa inicial. O valor final pode variar após a avaliação do veículo, do nível de
                    sujeira e dos serviços necessários.
                    Consulte também as
                    <a href="{{ route('politicas') }}"
                        class="font-semibold text-md-gold-dark underline-offset-2 hover:underline">políticas de
                        atendimento</a>.
                </p>

                <button type="submit" data-quote-submit
                    class="md-btn-whatsapp w-full cursor-pointer rounded-2xl px-6 py-3.5 text-base">
                    <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i>
                    Atualizar estimativa
                </button>
            </form>

            <aside class="lg:col-span-5 lg:sticky lg:top-28 lg:self-start" aria-live="polite">
                <div data-quote-summary
                    class="md-card-lg space-y-5 border-md-border p-5 sm:p-7 lg:max-h-[calc(100vh-8rem)] lg:overflow-y-auto">
                    <div>
                        <p class="md-label">Resumo</p>
                        <h3 class="mt-2 font-[family-name:var(--font-display)] text-xl font-bold text-md-text">
                            Sua estimativa
                        </h3>
                        <p class="mt-2 text-sm text-md-text-muted">
                            Preencha o formulário para gerar o resumo e enviar pelo WhatsApp.
                        </p>
                    </div>

                    <dl class="space-y-3 text-sm" data-quote-summary-list>
                        <div class="flex justify-between gap-4 border-b border-md-border-light pb-2">
                            <dt class="text-md-text-muted">Status</dt>
                            <dd class="font-medium text-md-text" data-summary-status>Aguardando preenchimento</dd>
                        </div>
                    </dl>

                    <div class="rounded-2xl border border-md-gold-border bg-md-gold-soft/50 px-4 py-3">
                        <p class="text-xs font-semibold uppercase tracking-wide text-md-gold-ink">Estimativa</p>
                        <p class="mt-1 font-[family-name:var(--font-display)] text-2xl font-bold text-md-text"
                            data-summary-estimate>
                            —
                        </p>
                        <p class="mt-2 text-xs leading-relaxed text-md-text-secondary">
                            Valor sujeito à confirmação após avaliação do veículo.
                        </p>
                    </div>

                    <a href="{{ wa_url() }}" target="_blank" rel="noopener noreferrer" data-quote-wa
                        class="md-btn-whatsapp pointer-events-none w-full rounded-2xl px-6 py-3.5 text-base opacity-50"
                        aria-disabled="true">
                        <i class="fa-brands fa-whatsapp text-lg" aria-hidden="true"></i>
                        Enviar simulação pelo WhatsApp
                    </a>
                </div>
            </aside>
        </div>
    </div>

    <script type="application/json" data-quote-config>
        {!! json_encode([
            'packages' => $quotePackages,
            'vehicleLabels' => [
                'hatch' => 'Hatch ou compacto',
                'sedan' => 'Sedã',
                'suv' => 'SUV',
                'pickup' => 'Picape',
                'large' => 'Van ou veículo de grande porte',
            ],
            'conditionLabels' => [
                'manutencao' => 'Manutenção: sujeira leve',
                'moderada' => 'Sujidade moderada',
                'intensa' => 'Sujidade intensa',
                'avaliacao' => 'Necessita avaliação por fotos',
            ],
            'locationLabels' => [
                'espaco' => 'Espaço da Murilo Detail',
                'delivery' => 'Atendimento com deslocamento',
            ],
            'waNumber' => $waNumber,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
    </script>
</section>
