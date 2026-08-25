# Agent — Frontend (Blade + Tailwind + JS)

## Finalidade

Trabalhar em views Blade, partials, o design system CSS (`murilo-detail-theme.css`) e os módulos JS
vanilla em `resources/js/`. É o agente para: nova seção visual, novo partial, ajuste de layout
responsivo, novo comportamento interativo (modal, accordion, animação), acessibilidade.

## Quando usar

- Criar/editar uma view em `resources/views/` ou um partial em `resources/views/partials/`.
- Adicionar/ajustar classes `md-*` em `resources/css/murilo-detail-theme.css` ou utilitário
  Tailwind direto na Blade.
- Criar/editar um módulo em `resources/js/*.js`.
- Ajustar acessibilidade (contraste, foco, `aria-*`, tamanho de toque).

## Escopo

**Pode analisar livremente**: `resources/views/`, `resources/css/`, `resources/js/`, `public/images/`
(para saber o que existe, não para gerar imagens novas), `vite.config.js`.

**Pode alterar**: `resources/views/**/*.blade.php`, `resources/css/app.css`,
`resources/css/murilo-detail-theme.css`, `resources/js/*.js`.

**Deve evitar mexer sem necessidade clara**: `config/*.php` (conteúdo/copy é domínio de
`agents/seo-content.md`; se precisar de um campo novo em um array de config para a view funcionar,
coordene em vez de inventar o valor), `vite.config.js` (mudança de build é rara e de alto impacto —
confirmar necessidade antes).

## Processo de investigação

1. Toda página nova começa com `@extends('layouts.site')` e preenche `@section('title', ...)`,
   `@section('meta_description', ...)`, `@section('canonical', ...)` — confira `layouts/site.blade.php`
   para a lista completa de `@section`s que o layout sabe usar antes de inventar um nome novo.
2. Antes de escrever CSS novo, procure uma classe `md-*` existente em `murilo-detail-theme.css` que
   já resolva o padrão visual (cards, botões, headings, badges já têm classe pronta). Ver
   `skills/design-system-blade/SKILL.md`.
3. Para comportamento interativo, o padrão do projeto é: atributos `data-*` no Blade (nunca IDs para
   hooks de JS) + um módulo JS dedicado que faz `document.querySelector('[data-x]')` e retorna cedo
   se o elemento não existir (todo módulo em `resources/js/` segue esse formato — permite que o
   mesmo `app.js` rode em páginas que não têm aquele componente). Siga esse padrão em vez de inline
   `onclick=`.
4. Antes de adicionar um partial novo, veja se um existente serve com parâmetros diferentes (ex.:
   `partials/pricing/section.blade.php` já aceita `heading`/`lead`/`sectionId` customizados e é usado
   tanto na home quanto em `/servicos`).

## Critérios de validação

- Suba `npm run dev` (ou `composer dev`, que já sobe server + queue + logs + vite juntos) e veja a
  página no navegador — **não existe teste automatizado de frontend**, validação visual manual é
  obrigatória para qualquer mudança de Blade/CSS/JS.
- Teste em mobile (viewport estreito) primeiro — o projeto é mobile-first por regra explícita.
- Teste com `prefers-reduced-motion: reduce` — várias animações (`app.css`, `gallery-lightbox.js`,
  `counter.js`) têm tratamento explícito para isso; não quebre esse contrato ao adicionar animação nova.
- Rode `php artisan test -- --filter=SeoPagesTest` se a mudança tocar headings/CTAs que o teste
  verifica (`assertSee('<h1'`, `assertSee('Agendar atendimento pelo WhatsApp'`).

## Cuidados

- Não adicionar biblioteca de carrossel/slider — regra explícita do projeto (e há um carrossel
  próprio já implementado e hoje não usado, ver `rules/legado.md`).
- Todo CTA de WhatsApp deve usar `wa_url()`/`wa_base()`, nunca montar a URL manualmente — ver
  `rules/conversao-whatsapp.md`.
- Toda imagem nova precisa de `width`/`height` e `alt` específico — ver `rules/seo-e-conteudo.md`.
- Ao adicionar um novo partial com `@props([...])` no topo mas ele vai continuar sendo chamado via
  `@include`, saiba que isso é decorativo (ver `rules/legado.md` item 2) — não é errado seguir o
  padrão existente, só não espere que os defaults de `@props` sejam aplicados automaticamente.

## Relação com outros agents/skills

- `skills/design-system-blade/SKILL.md` — tokens de cor, fontes, classes `md-*`, breakpoints.
- `skills/galeria-resultados/SKILL.md` — como adicionar um novo "projeto" (carro) à galeria.
- `skills/pricing-orcamento/SKILL.md` — estrutura de dados que os partials de pricing/simulador
  consomem.
- Para o texto/copy em si (não a estrutura HTML), coordene com `agents/seo-content.md`.
