@php
    $plans = config('maintenance-plans', []);
@endphp

<section id="planos" class="md-section" aria-labelledby="planos-titulo">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <header class="mx-auto max-w-2xl text-center" data-aos="fade-up">
            <p class="md-label">Recorrência</p>
            <h2 id="planos-titulo" class="md-heading mt-3">Planos para manter o carro sempre bem cuidado</h2>
            <p class="md-lead mt-4">
                Opções para quem prefere manter a limpeza e a proteção em dia, sem esperar o veículo chegar novamente a
                um estado de sujeira intensa.
            </p>
        </header>

        <div class="mt-12 grid grid-cols-1 items-stretch gap-6 lg:grid-cols-3 lg:gap-7">
            @foreach ($plans as $plan)
                <article @class([
                    'md-card md-card-hover flex h-full flex-col p-6 sm:p-7',
                    'border-md-gold/40 ring-1 ring-md-gold/20' => $plan['featured'] ?? false,
                ]) data-aos="fade-up" data-aos-delay="{{ min($loop->index * 80, 160) }}">
                    @if (!empty($plan['badge']))
                        <span
                            class="mb-4 inline-flex w-fit rounded-full border border-md-gold-border bg-md-gold-soft px-3 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-md-gold-ink">
                            {{ $plan['badge'] }}
                        </span>
                    @endif

                    <h3 class="font-[family-name:var(--font-display)] text-xl font-bold text-md-text">
                        {{ $plan['title'] }}
                    </h3>
                    <p class="mt-1 text-sm font-medium text-md-gold-dark">{{ $plan['frequency'] }}</p>
                    <p class="mt-4 text-sm leading-relaxed text-md-text-secondary">{{ $plan['description'] }}</p>

                    <ul class="mt-5 flex-1 space-y-2.5" role="list">
                        @foreach ($plan['benefits'] as $benefit)
                            <li class="flex gap-2.5 text-sm text-md-text-secondary">
                                <i class="fa-solid fa-check mt-0.5 shrink-0 text-md-gold-dark" aria-hidden="true"></i>
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 border-t border-md-border-light pt-5">
                        <p class="text-xs font-semibold uppercase tracking-wide text-md-text-muted">Valor</p>
                        <p class="mt-1 font-[family-name:var(--font-display)] text-xl font-bold text-md-text">
                            @if ($plan['price'] !== null)
                                {{ 'R$ '.number_format($plan['price'], 0, ',', '.') }}
                            @else
                                Valor sob consulta
                            @endif
                        </p>

                        <a href="{{ wa_url($plan['whatsapp_message']) }}" target="_blank" rel="noopener noreferrer"
                            class="md-btn-whatsapp mt-5 w-full rounded-xl px-5 py-3">
                            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            @if (($plan['id'] ?? '') === 'monthly')
                                Consultar plano mensal
                            @elseif (($plan['id'] ?? '') === 'biweekly')
                                Consultar plano quinzenal
                            @else
                                Consultar proteção trimestral
                            @endif
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="mx-auto mt-10 max-w-3xl text-center text-sm leading-relaxed text-md-text-muted" data-aos="fade-up">
            Os serviços, valores e condições dos planos são definidos conforme o tipo, o tamanho, o uso e o estado atual
            do veículo. O primeiro atendimento pode exigir uma limpeza mais completa antes do início das manutenções
            periódicas. Veja as
            <a href="{{ route('politicas') }}#planos-manutencao"
                class="font-semibold text-md-gold-dark underline-offset-2 hover:underline">políticas de atendimento</a>.
        </p>
    </div>
</section>
