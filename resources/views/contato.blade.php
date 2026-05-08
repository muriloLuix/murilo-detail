@extends('layouts.site')

@section('title', 'Contato | Estética automotiva em Curitiba — Murilo Detail')
@section('meta_description',
    'Entre em contato com a Murilo Detail em Curitiba: WhatsApp, localização, e formulário para orçamento e dúvidas. Atendimento direto.')

@section('content')
    @php
        $waBase = 'https://wa.me/5541999999999?text=';
        $waMsg = 'Oi! Quero um orçamento. Meu bairro: ____. Carro: ____. Pacote: (Essencial/Completo/Premium).';

        // Ajuste aqui seus dados reais.
        $telefoneTexto = '(41) 99999-9999';
        $emailTexto = 'contato@murilodetail.com.br';
        $enderecoLinha1 = 'Curitiba – PR';
        $enderecoLinha2 = 'Bairro Novo Mundo (endereço combinado no WhatsApp)';

        // Troque por embed real do Google Maps quando quiser.
        $mapEmbedUrl =
            'https://www.google.com/maps?q=Novo%20Mundo%20Curitiba%20PR&output=embed';
    @endphp

    {{-- HERO --}}
    <section class="relative overflow-hidden border-b border-zinc-900/10 bg-gradient-to-b from-[#F6F2ED] via-[#FDFBF7] to-[#F6F2ED] py-14 sm:py-20"
        aria-labelledby="contato-titulo">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(900px_600px_at_20%_20%,rgba(199,176,138,0.18),transparent_55%),radial-gradient(900px_700px_at_85%_15%,rgba(24,24,27,0.06),transparent_60%)]"
            aria-hidden="true"></div>

        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8" data-aos="fade-up">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-zinc-600">Contato</p>
            <h1 id="contato-titulo"
                class="mt-4 font-[family-name:var(--font-display)] text-4xl font-bold tracking-tight text-zinc-950 sm:text-5xl">
                Fale direto comigo
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-zinc-700 sm:text-lg">
                Orçamento, dúvidas e agendamento. Se preferir, me chama no WhatsApp — resposta rápida.
            </p>

            <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                <a href="{{ $waBase }}{{ rawurlencode($waMsg) }}" target="_blank" rel="noopener noreferrer"
                    class="inline-flex min-h-[3.25rem] w-full items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 text-base font-semibold text-white shadow-[0_18px_45px_-28px_rgba(0,0,0,0.35)] transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-[#FDFBF7] sm:w-auto sm:min-w-[18rem]">
                    <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                    Chamar no WhatsApp
                    <span aria-hidden="true">→</span>
                </a>
                <p class="text-sm text-zinc-600">Sem compromisso • Atendimento direto</p>
            </div>
        </div>
    </section>

    {{-- CONTEÚDO --}}
    <section class="border-b border-zinc-900/10 bg-[#FBF8F3] py-14 sm:py-20" aria-labelledby="contato-info-titulo">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                {{-- Coluna: informações --}}
                <div class="lg:col-span-5" data-aos="fade-up">
                    <h2 id="contato-info-titulo" class="sr-only">Informações de contato</h2>

                    <div class="rounded-3xl border border-zinc-900/10 bg-white/70 p-7 shadow-[0_24px_55px_-45px_rgba(0,0,0,0.35)]">
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-zinc-600">Canais</p>

                        <ul class="mt-6 grid gap-5" role="list">
                            <li class="flex gap-4">
                                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                    aria-hidden="true">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-zinc-950">WhatsApp</p>
                                    <p class="mt-1 text-sm text-zinc-600">{{ $telefoneTexto }}</p>
                                    <a href="{{ $waBase }}{{ rawurlencode($waMsg) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-zinc-950 transition hover:opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                        Abrir conversa
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </li>

                            <li class="flex gap-4">
                                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                    aria-hidden="true">
                                    <i class="fa-solid fa-envelope"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-zinc-950">E-mail</p>
                                    <p class="mt-1 text-sm text-zinc-600">{{ $emailTexto }}</p>
                                    <a href="mailto:{{ $emailTexto }}"
                                        class="mt-3 inline-flex items-center gap-2 text-sm font-semibold text-zinc-950 transition hover:opacity-80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                        Enviar e-mail
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </li>

                            <li class="flex gap-4">
                                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#C7B08A]/18 text-[#8f7a55]"
                                    aria-hidden="true">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-zinc-950">Localização</p>
                                    <p class="mt-1 text-sm leading-relaxed text-zinc-600">
                                        {{ $enderecoLinha1 }}<br />
                                        {{ $enderecoLinha2 }}
                                    </p>
                                </div>
                            </li>
                        </ul>

                        <div class="mt-8 border-t border-zinc-900/10 pt-6">
                            <p class="text-sm leading-relaxed text-zinc-700">
                                <span class="font-medium text-zinc-950">Atendimento em casa:</span> sim, desde que tenha
                                <span class="font-medium text-zinc-950">tomada</span> e <span
                                    class="font-medium text-zinc-950">torneira</span> próximas do local da lavagem.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Coluna: mapa + form --}}
                <div class="lg:col-span-7">
                    <div class="grid gap-8">
                        {{-- Mapa --}}
                        <div class="overflow-hidden rounded-3xl border border-zinc-900/10 bg-white/60 shadow-[0_30px_75px_-60px_rgba(0,0,0,0.55)]"
                            data-aos="zoom-in" data-aos-duration="750">
                            <div class="aspect-[16/10] w-full">
                                <iframe title="Mapa - Novo Mundo, Curitiba" class="h-full w-full"
                                    src="{{ $mapEmbedUrl }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                            <div class="border-t border-zinc-900/10 bg-white/70 px-6 py-4">
                                <p class="text-sm text-zinc-700">
                                    Região: <span class="font-medium text-zinc-950">Novo Mundo</span> (Curitiba – PR)
                                </p>
                            </div>
                        </div>

                        {{-- Form --}}
                        <div class="rounded-3xl border border-zinc-900/10 bg-white/70 p-7 shadow-[0_24px_55px_-45px_rgba(0,0,0,0.35)]"
                            data-aos="fade-up">
                            <h2 class="font-[family-name:var(--font-display)] text-2xl font-bold tracking-tight text-zinc-950">
                                Formulário de contato
                            </h2>
                            <p class="mt-2 text-sm text-zinc-600">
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
                                        <label for="nome" class="text-sm font-semibold text-zinc-950">Nome</label>
                                        <input id="nome" name="nome" value="{{ old('nome') }}" required
                                            class="mt-2 w-full rounded-2xl border border-zinc-900/10 bg-white px-4 py-3 text-sm text-zinc-950 shadow-sm outline-none transition focus:border-[#C7B08A]/70 focus:ring-4 focus:ring-[#C7B08A]/20"
                                            placeholder="Seu nome" />
                                        @error('nome')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="telefone" class="text-sm font-semibold text-zinc-950">Telefone</label>
                                        <input id="telefone" name="telefone" value="{{ old('telefone') }}" inputmode="tel"
                                            autocomplete="tel" data-phone-mask
                                            class="mt-2 w-full rounded-2xl border border-zinc-900/10 bg-white px-4 py-3 text-sm text-zinc-950 shadow-sm outline-none transition focus:border-[#C7B08A]/70 focus:ring-4 focus:ring-[#C7B08A]/20"
                                            placeholder="(41) 9xxxx-xxxx" />
                                        @error('telefone')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid gap-5 sm:grid-cols-2">
                                    <div>
                                        <label for="email" class="text-sm font-semibold text-zinc-950">E-mail (opcional)</label>
                                        <input id="email" name="email" value="{{ old('email') }}" type="email"
                                            class="mt-2 w-full rounded-2xl border border-zinc-900/10 bg-white px-4 py-3 text-sm text-zinc-950 shadow-sm outline-none transition focus:border-[#C7B08A]/70 focus:ring-4 focus:ring-[#C7B08A]/20"
                                            placeholder="voce@exemplo.com" />
                                        @error('email')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="assunto" class="text-sm font-semibold text-zinc-950">Assunto (opcional)</label>
                                        <input id="assunto" name="assunto" value="{{ old('assunto') }}"
                                            class="mt-2 w-full rounded-2xl border border-zinc-900/10 bg-white px-4 py-3 text-sm text-zinc-950 shadow-sm outline-none transition focus:border-[#C7B08A]/70 focus:ring-4 focus:ring-[#C7B08A]/20"
                                            placeholder="Orçamento, dúvida, agendamento..." />
                                        @error('assunto')
                                            <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="mensagem" class="text-sm font-semibold text-zinc-950">Mensagem</label>
                                    <textarea id="mensagem" name="mensagem" required rows="6"
                                        class="mt-2 w-full resize-y rounded-2xl border border-zinc-900/10 bg-white px-4 py-3 text-sm text-zinc-950 shadow-sm outline-none transition focus:border-[#C7B08A]/70 focus:ring-4 focus:ring-[#C7B08A]/20"
                                        placeholder="Me diga qual pacote você quer, o tipo do carro e seu bairro.">{{ old('mensagem') }}</textarea>
                                    @error('mensagem')
                                        <p class="mt-2 text-xs font-medium text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <button type="submit"
                                        class="inline-flex min-h-[3.25rem] items-center justify-center gap-2 rounded-full bg-zinc-950 px-8 py-4 text-base font-semibold text-white shadow-[0_18px_45px_-28px_rgba(0,0,0,0.45)] transition hover:-translate-y-0.5 hover:bg-zinc-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C7B08A]/60 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                        Enviar mensagem
                                        <span aria-hidden="true">→</span>
                                    </button>

                                    <a href="{{ $waBase }}{{ rawurlencode($waMsg) }}" target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex min-h-[3.25rem] items-center justify-center gap-2.5 rounded-full bg-[#25D366] px-8 py-4 text-base font-semibold text-white transition hover:-translate-y-0.5 hover:bg-[#1ebe5d] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#25D366]/45 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                                        <i class="fa-brands fa-whatsapp text-xl text-white" aria-hidden="true"></i>
                                        Preferir WhatsApp
                                    </a>
                                </div>

                                <p class="text-xs leading-relaxed text-zinc-500">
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

