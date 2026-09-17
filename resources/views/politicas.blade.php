@extends('layouts.site')

@section('title', 'Políticas de atendimento | Murilo Detail — Curitiba')
@section('meta_description',
    'Políticas de atendimento da Murilo Detail em Curitiba: agendamento, orçamentos, nível de sujeira, cancelamento, planos e privacidade.')
@section('canonical', absolute_url('/politicas-de-atendimento'))
@section('og_type', 'article')
@section('og_title', 'Políticas de atendimento | Murilo Detail — Curitiba')
@section('og_description',
    'Políticas de atendimento da Murilo Detail em Curitiba: agendamento, orçamentos, nível de sujeira, cancelamento, planos e privacidade.')

@push('jsonld')
    @include('partials.jsonld-page', [
        'breadcrumbs' => [
            ['label' => 'Início', 'url' => absolute_url('/')],
            ['label' => 'Políticas de atendimento', 'url' => absolute_url('/politicas-de-atendimento')],
        ],
        'pageName' => 'Políticas de atendimento — Murilo Detail',
        'pageDesc' => 'Agendamento, orçamentos, nível de sujeira, cancelamento, planos e privacidade no atendimento da Murilo Detail.',
    ])
@endpush

@section('content')
    <article>
        <section class="md-page-hero py-12 sm:py-16" aria-labelledby="politicas-titulo">
            <div class="relative mx-auto max-w-3xl px-4 sm:px-6">
                @include('partials.breadcrumb', [
                    'items' => [
                        ['label' => 'Início', 'url' => route('home')],
                        ['label' => 'Políticas de atendimento', 'url' => route('politicas')],
                    ],
                ])
                <h1 id="politicas-titulo"
                    class="mt-6 font-[family-name:var(--font-display)] text-3xl font-bold tracking-tight text-md-text sm:text-4xl">
                    Políticas de atendimento da Murilo Detail
                </h1>
                <p class="mt-4 text-base leading-relaxed text-md-text-secondary sm:text-lg">
                    Estas orientações existem para deixar o atendimento mais claro e seguro para todos. Alguns serviços e
                    valores dependem da avaliação prévia do veículo e das condições encontradas no momento do atendimento.
                </p>
                <p class="mt-3 text-sm text-md-text-muted">Última atualização: 15 de julho de 2026</p>
            </div>
        </section>

        <section class="md-section">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:max-w-4xl">
                <nav class="md-card mb-10 p-5 sm:p-6" aria-label="Sumário">
                    <ol class="columns-1 gap-x-8 space-y-2 text-sm sm:columns-2" role="list">
                        <li><a class="text-md-cyan-dark hover:underline" href="#agendamento">1. Agendamento</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#orcamentos">2. Orçamentos e avaliações</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#sujeira">3. Nível de sujeira</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#manchas">4. Manchas, odores e danos</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#objetos">5. Objetos pessoais</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#bancos">6. Bancos, carpete e teto</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#motor">7. Motor e componentes elétricos</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#clima">8. Condições climáticas</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#cancelamento">9. Cancelamento e reagendamento</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#planos-manutencao">10. Planos de manutenção</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#imagens">11. Registro de imagens</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#privacidade">12. Privacidade</a></li>
                        <li><a class="text-md-cyan-dark hover:underline" href="#atualizacao">13. Atualização das políticas</a></li>
                    </ol>
                </nav>

                <div class="prose-md space-y-10 text-base leading-relaxed text-md-text-secondary">
                    <section id="agendamento" class="scroll-mt-28">
                        <h2 class="md-heading-sm">1. Agendamento</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>O atendimento é realizado com horário marcado.</li>
                            <li>O horário está sujeito à confirmação pelo WhatsApp.</li>
                            <li>Em caso de atraso, avise o quanto antes.</li>
                            <li>Atrasos podem reduzir o tempo disponível do serviço ou exigir reagendamento.</li>
                        </ul>
                    </section>

                    <section id="orcamentos" class="scroll-mt-28">
                        <h2 class="md-heading-sm">2. Orçamentos e avaliações</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Valores enviados por mensagem ou apresentados no simulador do site são estimativas iniciais.</li>
                            <li>Fotos ajudam na avaliação, mas podem não mostrar todo o estado do veículo.</li>
                            <li>O valor final pode ser ajustado antes do início do serviço se forem encontradas condições diferentes.</li>
                            <li>Qualquer alteração relevante é comunicada ao cliente.</li>
                            <li>Nenhum serviço adicional é executado sem autorização.</li>
                        </ul>
                    </section>

                    <section id="sujeira" class="scroll-mt-28">
                        <h2 class="md-heading-sm">3. Nível de sujeira</h2>
                        <p class="mt-4">Fatores como estes podem alterar o tempo ou o valor do atendimento:</p>
                        <ul class="mt-3 list-disc space-y-2 pl-5">
                            <li>Pelos de animais, areia, barro, mofo e odores</li>
                            <li>Líquidos derramados e resíduos de obras</li>
                            <li>Excesso de objetos no interior</li>
                            <li>Manchas antigas e sujeira acumulada</li>
                            <li>Veículos de uso comercial</li>
                        </ul>
                        <p class="mt-3">Não há cobrança fixa automática por esses fatores sem avaliação prévia.</p>
                    </section>

                    <section id="manchas" class="scroll-mt-28">
                        <h2 class="md-heading-sm">4. Manchas, odores e danos existentes</h2>
                        <p class="mt-4">
                            A Murilo Detail utiliza produtos e técnicas adequadas para cada superfície, mas não pode garantir
                            a remoção completa de manchas antigas, odores impregnados, queimaduras, desbotamento, rachaduras,
                            riscos ou danos permanentes.
                        </p>
                        <ul class="mt-3 list-disc space-y-2 pl-5">
                            <li>Danos existentes podem ficar mais visíveis após a limpeza.</li>
                            <li>Superfícies frágeis ou deterioradas podem exigir limitações no procedimento.</li>
                            <li>Informe reparos, repinturas ou materiais sensíveis conhecidos.</li>
                        </ul>
                    </section>

                    <section id="objetos" class="scroll-mt-28">
                        <h2 class="md-heading-sm">5. Objetos pessoais</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Retire documentos, dinheiro, eletrônicos, objetos frágeis e itens de valor antes do atendimento.</li>
                            <li>Objetos que dificultem o serviço podem limitar as áreas atendidas.</li>
                            <li>Trabalhamos com cuidado, mas a organização prévia do interior facilita um resultado melhor.</li>
                        </ul>
                    </section>

                    <section id="bancos" class="scroll-mt-28">
                        <h2 class="md-heading-sm">6. Bancos, carpete e teto</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>A remoção de bancos só ocorre quando previamente combinada e tecnicamente adequada.</li>
                            <li>Não afirmamos remoção rotineira de carpete ou do revestimento do teto.</li>
                            <li>Serviços em teto consideram o risco de descolamento em materiais antigos ou fragilizados.</li>
                            <li>Não há promessa de desmontagem completa do interior.</li>
                        </ul>
                    </section>

                    <section id="motor" class="scroll-mt-28">
                        <h2 class="md-heading-sm">7. Motor e componentes elétricos</h2>
                        <p class="mt-4">
                            A lavagem de motor é oferecida como serviço adicional e depende de avaliação. Componentes sensíveis
                            exigem cuidados específicos. O serviço não é aplicado automaticamente a todos os veículos.
                        </p>
                    </section>

                    <section id="clima" class="scroll-mt-28">
                        <h2 class="md-heading-sm">8. Condições climáticas</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Chuva pode afetar serviços externos e deslocamentos.</li>
                            <li>Alguns atendimentos podem precisar de reagendamento.</li>
                            <li>Qualquer alteração é comunicada ao cliente.</li>
                        </ul>
                    </section>

                    <section id="cancelamento" class="scroll-mt-28">
                        <h2 class="md-heading-sm">9. Cancelamento e reagendamento</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Peça reagendamento ou avise cancelamentos com a maior antecedência possível.</li>
                            <li>Cancelamentos recorrentes ou sem aviso podem limitar a liberação de novos horários.</li>
                            <li>Não há multa ou sinal obrigatório definido nestas políticas neste momento.</li>
                        </ul>
                    </section>

                    <section id="planos-manutencao" class="scroll-mt-28">
                        <h2 class="md-heading-sm">10. Planos de manutenção</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Benefícios e frequência são combinados individualmente pelo WhatsApp.</li>
                            <li>Serviços não utilizados não são automaticamente convertidos em dinheiro.</li>
                            <li>Mudança de veículo exige nova avaliação.</li>
                            <li>Sujidade fora do padrão de manutenção pode gerar ajuste de serviço.</li>
                            <li>Não há fidelidade ou renovação automática sem definição formal prévia.</li>
                        </ul>
                    </section>

                    <section id="imagens" class="scroll-mt-28">
                        <h2 class="md-heading-sm">11. Registro de imagens</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Fotos podem ser realizadas para registro técnico do estado do veículo.</li>
                            <li>Uso em redes sociais, site ou publicidade depende de autorização.</li>
                            <li>A autorização para divulgação não é presumida.</li>
                            <li>Placas e informações pessoais são ocultadas quando necessário.</li>
                        </ul>
                    </section>

                    <section id="privacidade" class="scroll-mt-28">
                        <h2 class="md-heading-sm">12. Privacidade</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-5">
                            <li>Dados informados no site são utilizados para atendimento e orçamento.</li>
                            <li>O simulador de orçamento monta uma mensagem para o WhatsApp no seu dispositivo; não armazenamos esses dados no servidor só por essa simulação.</li>
                            <li>O formulário de contato, quando utilizado, registra a mensagem enviada para retorno.</li>
                            <li>O atendimento pelo WhatsApp também está sujeito às regras da plataforma Meta/WhatsApp.</li>
                        </ul>
                    </section>

                    <section id="atualizacao" class="scroll-mt-28">
                        <h2 class="md-heading-sm">13. Atualização das políticas</h2>
                        <p class="mt-4">
                            Estas políticas podem ser revisadas periodicamente. Em caso de dúvida, fale pelo WhatsApp
                            {{ business('phone_display') }}.
                        </p>
                        <p class="mt-2 text-sm text-md-text-muted">Última atualização: 15 de julho de 2026</p>
                    </section>
                </div>

                <div class="mt-12 border-t border-md-border-light pt-10 text-center">
                    <a href="{{ route('home') }}"
                        class="inline-flex text-sm font-semibold text-md-cyan-dark hover:underline">← Voltar ao início</a>
                    <div class="mt-6">
                        <a href="{{ wa_url('Olá! Li as políticas de atendimento e gostaria de tirar uma dúvida / agendar.') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="md-btn-whatsapp inline-flex rounded-lg px-8 py-3.5 text-base">
                            <i class="fa-brands fa-whatsapp text-xl text-md-whatsapp" aria-hidden="true"></i>
                            Falar no WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </article>
@endsection
