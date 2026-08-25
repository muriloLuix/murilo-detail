@extends('layouts.site')

@section('title', 'Contato | Estética automotiva em Curitiba — Murilo Detail')
@section('meta_description',
    'Entre em contato com a Murilo Detail em Curitiba: WhatsApp, localização, e formulário para orçamento e dúvidas. Atendimento direto.')
@section('canonical', absolute_url('/contato'))

@push('jsonld')
    @include('partials.jsonld-page', [
        'breadcrumbs' => [
            ['label' => 'Início', 'url' => absolute_url('/')],
            ['label' => 'Contato', 'url' => absolute_url('/contato')],
        ],
        'pageName' => 'Contato — Murilo Detail',
        'pageDesc' => 'Fale com a Murilo Detail pelo WhatsApp ou pelo formulário: orçamento, agendamento e dúvidas sobre estética automotiva em Curitiba.',
    ])
@endpush

@section('content')
    @php
        $waBase = wa_base();
        $waMsg = 'Oi! Quero um orçamento. Meu bairro: ____. Carro: ____. Pacote: (Essencial/Completo/Premium).';

        $telefoneTexto = business('phone_display');
        $emailTexto = business('email'); // TODO: preencher e-mail público em config/business.php
        $enderecoLinha1 = business('city').' – '.business('state');
        $enderecoLinha2 = 'Bairro '.business('neighborhood').' (endereço combinado no WhatsApp)';

        $mapEmbedUrl =
            'https://www.google.com/maps?q=Novo%20Mundo%20Curitiba%20PR&output=embed';
    @endphp

    <section class="md-page-hero py-12 sm:py-16" aria-labelledby="contato-titulo">
        <div class="md-page-hero-glow" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @include('partials.breadcrumb', [
                'items' => [
                    ['label' => 'Início', 'url' => route('home')],
                    ['label' => 'Contato', 'url' => route('contato')],
                ],
            ])

            <div class="mx-auto mt-8 max-w-4xl text-center" data-aos="fade-up">
                <p class="md-label">Contato</p>
                <h1 id="contato-titulo"
                    class="mt-4 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl lg:text-[2.65rem] lg:leading-tight">
                    Fale direto comigo
                </h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-md-text-secondary sm:text-lg">
                    Orçamento, dúvidas e agendamento. Se preferir, me chama no WhatsApp — resposta rápida.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <a href="{{ $waBase }}{{ rawurlencode($waMsg) }}" target="_blank" rel="noopener noreferrer"
                        class="md-btn-whatsapp w-full rounded-2xl px-8 py-4 text-base sm:w-auto sm:min-w-[18rem]">
                        <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                        Chamar no WhatsApp
                        <span aria-hidden="true">→</span>
                    </a>
                    <p class="text-sm font-medium text-md-text-muted">Sem compromisso • Atendimento direto</p>
                </div>
            </div>
        </div>
    </section>

    <section class="md-section-alt border-b-0" aria-labelledby="contato-info-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5" data-aos="fade-up">
                    <h2 id="contato-info-titulo" class="sr-only">Informações de contato</h2>

                    <div class="md-card-lg p-7">
                        <p class="md-label">Canais</p>

                        <ul class="mt-6 grid gap-5" role="list">
                            <li class="flex gap-4">
                                <span class="md-icon-tile mt-0.5 h-10 w-10 shrink-0"
                                    aria-hidden="true">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-md-text">WhatsApp</p>
                                    <p class="mt-1 text-sm text-md-text-muted">{{ $telefoneTexto }}</p>
                                    <a href="{{ $waBase }}{{ rawurlencode($waMsg) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-md-gold-dark transition hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/60 focus-visible:ring-offset-2 focus-visible:ring-offset-md-bg">
                                        Abrir conversa
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </li>

                            @if ($emailTexto)
                                <li class="flex gap-4">
                                    <span class="md-icon-tile mt-0.5 h-10 w-10 shrink-0"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-medium text-md-text">E-mail</p>
                                        <p class="mt-1 text-sm text-md-text-muted">{{ $emailTexto }}</p>
                                        <a href="mailto:{{ $emailTexto }}"
                                            class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-md-gold-dark transition hover:text-md-text focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/60 focus-visible:ring-offset-2 focus-visible:ring-offset-md-bg">
                                            Enviar e-mail
                                            <span aria-hidden="true">→</span>
                                        </a>
                                    </div>
                                </li>
                            @endif

                            <li class="flex gap-4">
                                <span class="md-icon-tile mt-0.5 h-10 w-10 shrink-0"
                                    aria-hidden="true">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-md-text">Localização</p>
                                    <p class="mt-1 text-sm leading-relaxed text-md-text-muted">
                                        {{ $enderecoLinha1 }}<br />
                                        {{ $enderecoLinha2 }}
                                    </p>
                                </div>
                            </li>
                        </ul>

                        <div class="mt-8 border-t border-md-border-light pt-6">
                            <p class="text-xs font-semibold uppercase tracking-wide text-md-text-muted">
                                Como funciona o atendimento
                            </p>
                            <ul class="mt-4 grid gap-4" role="list">
                                <li class="flex gap-3">
                                    <span class="md-icon-tile mt-0.5 h-8 w-8 shrink-0 rounded-lg" aria-hidden="true">
                                        <i class="fa-solid fa-warehouse text-xs"></i>
                                    </span>
                                    <p class="text-sm leading-relaxed text-md-text-secondary">
                                        <span class="font-medium text-md-text">No meu espaço:</span> atendimento no
                                        bairro Novo Mundo, em Curitiba, com garagem coberta — o carro fica protegido
                                        durante o serviço e na hora de buscar.
                                    </p>
                                </li>
                                <li class="flex gap-3">
                                    <span class="md-icon-tile mt-0.5 h-8 w-8 shrink-0 rounded-lg" aria-hidden="true">
                                        <i class="fa-solid fa-truck text-xs"></i>
                                    </span>
                                    <p class="text-sm leading-relaxed text-md-text-secondary">
                                        <span class="font-medium text-md-text">Busca e entrega:</span> disponível
                                        conforme a sua localização. Em algumas regiões sai sem custo; para trechos
                                        maiores, combinamos apenas o deslocamento (ida e volta).
                                    </p>
                                </li>
                            </ul>
                            <p class="mt-5 text-sm">
                                <a href="{{ route('politicas') }}"
                                    class="font-semibold text-md-gold-dark underline-offset-2 hover:underline focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-md-gold/50">
                                    Políticas de atendimento
                                </a>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <div class="grid gap-8">
                        <div class="md-card-lg overflow-hidden"
                            data-aos="zoom-in" data-aos-duration="750">
                            <div class="aspect-[16/10] w-full">
                                <iframe title="Mapa - Novo Mundo, Curitiba" class="h-full w-full"
                                    src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div class="border-t border-md-border-light bg-md-bg-soft px-6 py-4">
                                <p class="text-sm text-md-text-secondary">
                                    Região: <span class="font-medium text-md-text">Novo Mundo</span> (Curitiba – PR)
                                </p>
                            </div>
                        </div>

                        <div class="md-card-lg p-7" data-aos="fade-up">
                            <h2 class="md-heading-sm">
                                Formulário de contato
                            </h2>
                            <p class="mt-2 text-sm text-md-text-muted">
                                Deixe seus dados e uma mensagem. Se preferir, o WhatsApp é mais rápido.
                            </p>

                            @if (session('contato_ok'))
                                <div class="mt-6 rounded-2xl border border-emerald-900/10 bg-emerald-50 px-5 py-4">
                                    <p class="text-sm font-semibold text-emerald-900">Mensagem enviada.</p>
                                    <p class="mt-1 text-sm text-emerald-800">Já recebi seu contato e vou responder o quanto antes.</p>
                                </div>
                            @endif

                            <form class="mt-6 grid gap-5" method="POST" action="{{ route('contato.store') }}">
                                @csrf

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="nome" class="text-sm font-semibold text-md-text">Nome</label>
                                        <input id="nome" name="nome" value="{{ old('nome') }}" required
                                            class="md-input"
                                            placeholder="Seu nome" />
                                        @error('nome')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="telefone" class="text-sm font-semibold text-md-text">Telefone</label>
                                        <input id="telefone" name="telefone" value="{{ old('telefone') }}" inputmode="tel"
                                            autocomplete="tel" data-phone-mask
                                            class="md-input"
                                            placeholder="(41) 9xxxx-xxxx" />
                                        @error('telefone')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="email" class="text-sm font-semibold text-md-text">E-mail (opcional)</label>
                                        <input id="email" name="email" value="{{ old('email') }}" type="email"
                                            class="md-input"
                                            placeholder="voce@exemplo.com" />
                                        @error('email')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="assunto" class="text-sm font-semibold text-md-text">Assunto (opcional)</label>
                                        <input id="assunto" name="assunto" value="{{ old('assunto') }}"
                                            class="md-input"
                                            placeholder="Orçamento, dúvida, agendamento..." />
                                        @error('assunto')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="mensagem" class="text-sm font-semibold text-md-text">Mensagem</label>
                                    <textarea id="mensagem" name="mensagem" required rows="6"
                                        class="md-input resize-y"
                                        placeholder="Me diga qual pacote você quer, o tipo do carro e seu bairro.">{{ old('mensagem') }}</textarea>
                                    @error('mensagem')
                                        <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <button type="submit" class="md-btn-primary min-h-[3.25rem] px-8 py-4 text-base">
                                        Enviar mensagem
                                        <span aria-hidden="true">→</span>
                                    </button>

                                    <a href="{{ $waBase }}{{ rawurlencode($waMsg) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="md-btn-whatsapp rounded-2xl px-8 py-4 text-base">
                                        <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                                        Preferir WhatsApp
                                    </a>
                                </div>

                                <p class="text-xs leading-relaxed text-md-text-muted">
                                    Ao enviar, você concorda em ser contatado para orçamento/agendamento.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
