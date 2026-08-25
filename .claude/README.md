# .claude — Memória técnica do projeto Murilo Detail

Este diretório documenta o estado **real** do projeto (auditado em 2026-08-25), para que qualquer
sessão futura do Claude Code consiga trabalhar aqui sem precisar redescobrir a arquitetura do zero.

Fonte da verdade em caso de conflito: **1) comportamento real do código** > 2) requisito explícito
da tarefa pedida > 3) regras de segurança > 4) arquivos deste `.claude/` > 5) `context.md` /
`SEO.md` / `.cursorrules` na raiz > 6) inferência. Se este `.claude` contradisser o código, o
código está certo — atualize o arquivo aqui, não o contrário.

## O que é o projeto

**Murilo Detail** é um site institucional (landing page + páginas de SEO local) para um negócio de
estética automotiva em Curitiba (bairro Novo Mundo). Stack: **Laravel 13 + Blade + Tailwind CSS 4
(Vite)**, PHP 8.3. Não é uma SPA, não tem painel administrativo, não tem autenticação de usuários.

O objetivo funcional do site, em ordem de prioridade (definida em `.cursorrules` e `context.md`,
confirmada pelo código): **1) conversão via WhatsApp > 2) SEO local > 3) performance (Core Web
Vitals) > 4) manutenibilidade**. Praticamente toda decisão de código deve respeitar essa ordem.

Detalhes de negócio, tom de copy e estratégia de SEO já documentada: ver `context.md` e `SEO.md` na
raiz do projeto — este `.claude/` não duplica esse conteúdo, apenas referencia.

## Como este diretório está organizado

```
.claude/
├── README.md                      → este arquivo (porta de entrada)
├── agents/                        → papéis especializados por camada do código
│   ├── backend.md                 → routes/controllers/services/config/helpers
│   ├── frontend.md                → Blade/Tailwind/JS/design system
│   ├── seo-content.md             → copy/conteúdo de SEO, meta tags, novas páginas de serviço
│   └── seo-organico.md            → SEO técnico: domínio canônico, hierarquia, dados estruturados
├── rules/                         → regras globais, valem para qualquer agente/tarefa
│   ├── stack-e-prioridades.md     → stack obrigatória, proibições, prioridades
│   ├── seo-e-conteudo.md          → meta tags, JSON-LD, "não inventar dados"
│   ├── conversao-whatsapp.md      → CTAs, wa_url/wa_base, mensagens pré-preenchidas
│   ├── seguranca.md               → env/secrets, validação, exposição de dados
│   └── legado.md                  → código morto e inconsistências conhecidas — não "arrumar" sem pedido
├── skills/                        → como trabalhar em cada subsistema específico
│   ├── seo-local/SKILL.md
│   ├── whatsapp-conversao/SKILL.md
│   ├── pricing-orcamento/SKILL.md
│   ├── design-system-blade/SKILL.md
│   ├── galeria-resultados/SKILL.md
│   └── google-reviews/SKILL.md
└── scripts/
    └── check-content.php          → valida config/*.php (slugs, imagens referenciadas)
```

## Mapa da arquitetura (auditado, não inferido)

Não há camadas de domínio/repository/DTO como um sistema típico maior — é um app pequeno e
propositalmente simples. O fluxo real de uma requisição:

```
routes/web.php
  → EnforceCanonicalHost (middleware global) — 301 de host divergente (www) p/ o host de APP_URL
  → Controller (app/Http/Controllers/*) — fino, sem regra de negócio
      → View::make('...') com dados vindos de config/*.php ou de um Service
      → Blade (resources/views/**/*.blade.php) — usa helpers globais (business(), wa_url()...)
Resposta HTML (ou JSON/XML para /api/google-reviews, /sitemap.xml, /robots.txt)
```

O único middleware customizado é `app/Http/Middleware/EnforceCanonicalHost.php`, registrado em
`bootstrap/app.php`. Ele existe por motivo de SEO (consolidar www/sem-www num único host) e é
no-op em ambiente local. Ver `agents/seo-organico.md`.

Não existem Models de domínio, Repositories, DTOs ou FormRequests em uso — apesar de
`.cursor/rules/backend.mdc` descrever essa arquitetura como objetivo, **o código real não a
implementa ainda** (ver `rules/legado.md`). Todo o "conteúdo" do site (pacotes, preços, planos,
textos de SEO) vem de **arrays PHP em `config/`**, não de banco de dados.

### Banco de dados

Existe um `database/database.sqlite` e as migrations padrão do Laravel (`users`, `cache`, `jobs`),
mas **nenhuma feature do site usa banco de dados hoje**. `App\Models\User` é o model padrão do
scaffold, sem uso. `context.md` menciona um "sistema simples evolutivo" como possibilidade futura
(cadastro/gestão de conteúdo) — **não confirmado, não implementado**. Se uma tarefa pedir
persistência em banco, isso é greenfield: não existe convenção de projeto para seguir, avalie com
cuidado antes de introduzir Eloquent models/migrations novas.

### Autenticação e autorização

Não existem rotas, controllers ou views de login/registro. `config/auth.php` é o padrão do
scaffold Laravel, não usado. Não há área logada nem permissões.

### Módulos reais do sistema

| Módulo | Arquivos principais | Skill relacionada |
|---|---|---|
| Landing page (home) | `resources/views/landing.blade.php` + vários partials | `design-system-blade`, `galeria-resultados`, `whatsapp-conversao` |
| Páginas de serviço (SEO local) | `ServicosController`, `config/seo-services.php`, `resources/views/servicos*.blade.php` | `seo-local` |
| Pacotes e preços | `config/pricing.php`, `partials/pricing/*` | `pricing-orcamento` |
| Simulador de orçamento | `partials/quote-simulator.blade.php` + `resources/js/quote-simulator.js` | `pricing-orcamento` |
| Planos de manutenção recorrente | `config/maintenance-plans.php`, `partials/maintenance-plans.blade.php` | `pricing-orcamento` |
| Avaliações do Google | `GoogleReviewsController`, `GoogleReviewsService`, `resources/js/google-reviews.js` | `google-reviews` |
| Galeria de resultados (antes/depois) | `partials/gallery-*`, JS `gallery-lightbox.js`/`gallery-projects.js` | `galeria-resultados` |
| Contato | `ContatoController`, `resources/views/contato.blade.php` | `agents/backend.md` |
| SEO técnico (sitemap/robots/JSON-LD/canonical) | `SitemapController`, `RobotsController`, `partials/jsonld-*`, `EnforceCanonicalHost` | `seo-local` |

### Ordem das seções da home — é deliberada, não aleatória

`resources/views/landing.blade.php` segue um funil de conversão (definido em 2026-08-25). Não
reordene sem motivo explícito:

```
Hero → Serviços → Como funciona → Resultados (galeria) → Avaliações → Pacotes
     → Simulador → Planos → Sobre → FAQ → CTA final
```

Racional: **o que é** → **como funciona** (tira a fricção de "onde é feito?") → **prova**
(galeria + avaliações) → só então **preço**. Preço depois da prova converte melhor do que antes.

Os fundos alternam `md-section` (claro) / `md-section-alt` (bege) a cada seção. Ao inserir uma
seção nova no meio, verifique se a alternância continua — dois blocos da mesma cor colados fazem
a página parecer quebrada. Note que vários partials fixam o próprio fundo
(`pricing/section` = claro, `quote-simulator` = bege, `maintenance-plans` = claro,
`google-reviews` = bege) e `faq-section` aceita `altBackground`.

### Arquivos críticos — alterar com cautela

- `app/helpers.php` — funções globais (`business()`, `wa_url()`, `wa_base()`, `seo_services()`,
  `absolute_url()`, `business_asset_url()`, `quote_vehicle_price_map()`, `array_filter_null()`)
  usadas em quase toda view. Autoloaded via `composer.json` → `autoload.files`. Quebrar uma
  assinatura aqui quebra o site inteiro.
- `resources/views/layouts/site.blade.php` — único lugar que monta `<head>` (meta tags, OG,
  Twitter, fontes, `@vite`, `@stack('jsonld')`). Toda página herda daqui via `@extends('layouts.site')`.
- `config/business.php` — dados centrais da empresa (telefone, WhatsApp, cidade, SEO defaults).
  Fonte única de verdade citada em `SEO.md`.
- `config/seo-services.php` — cada chave do array é usada como **slug de rota**
  (`/servicos/{slug}`) via `Route::get('/servicos/{slug}', ...)`. A chave do array **deve** ser
  idêntica ao campo `slug` interno (o script `scripts/check-content.php` valida isso).
- `resources/css/murilo-detail-theme.css` — define todos os tokens de cor (`--color-md-*`) e as
  classes utilitárias `md-*` (`md-btn-whatsapp`, `md-card`, `md-heading`, etc.) usadas em quase
  todo Blade. Ver `skills/design-system-blade/SKILL.md`.
- `.env` / `config/business.php` (campos vindos de `env()`) — nunca commitar valores reais de
  `GOOGLE_PLACES_API_KEY` nem publicar placeholders no HTML (regra explícita em `SEO.md`).

## Testes

Framework: **PHPUnit** (`laravel/pail`/Pest **não** está instalado — não sugerir Pest). Rodar com
`php artisan test` ou `composer test` (ver `composer.json`).

- `tests/Feature/SeoPagesTest.php` — cobre o que mais importa aqui: páginas públicas retornam 200,
  meta tags e JSON-LD essenciais aparecem no HTML, sitemap contém as URLs de serviço, 404 funciona.
- `tests/Feature/CanonicalUrlTest.php` — protege a consolidação de domínio (redirect 301 de www,
  POST não redirecionado, canonical único por página, barra final normalizada) e a presença de
  `BreadcrumbList`/`WebPage` nas páginas internas. Regressão aqui é silenciosa: o site continua
  funcionando e o SEO degrada sem aviso.
- `tests/Feature/ExampleTest.php` e `tests/Unit/ExampleTest.php` — testes de scaffold padrão do
  Laravel, sem valor específico do projeto.
- Ambiente de teste usa SQLite em memória e cache/session em array (`phpunit.xml`) — irrelevante na
  prática, já que as rotas testadas não tocam banco.

**Não existem testes de JS** (sem Jest/Vitest/Playwright configurado). Mudanças em
`resources/js/*.js` só podem ser validadas manualmente no navegador (`npm run dev` +
`php artisan serve`, ou `composer dev` que sobe os dois juntos com filas e logs).

**Estilo de código PHP**: `laravel/pint` está instalado (`composer.json` → require-dev), sem
`pint.json` customizado — usa o preset padrão do Laravel. Rode `./vendor/bin/pint` antes de
considerar uma alteração PHP concluída, se a tarefa envolveu múltiplos arquivos.

**CI**: não há `.github/workflows` nem outro pipeline configurado — testes e lint são responsabilidade
manual de quem está trabalhando no código.

## Processo recomendado para qualquer alteração

1. Identifique o módulo afetado usando a tabela de módulos acima.
2. Leia a skill relacionada em `skills/` (se existir) — ela tem os detalhes específicos do
   subsistema (armadilhas, padrões, onde validar).
3. Leia as rules relevantes em `rules/` (sempre vale `stack-e-prioridades.md`; some tarefas tocam
   `seo-e-conteudo.md`, `conversao-whatsapp.md` ou `seguranca.md`).
4. Confira `rules/legado.md` antes de "corrigir" algo que pareça inconsistente — pode ser código
   morto conhecido e documentado, não um bug a caçar.
5. Faça a menor alteração necessária. Não refatore nem modernize código que a tarefa não pediu.
6. Se mexeu em `config/seo-services.php`, `config/pricing.php` ou `config/business.php`, rode
   `php .claude/scripts/check-content.php` — valida slugs relacionados e caminhos de imagem.
7. Rode `php artisan test` (ou pelo menos `tests/Feature/SeoPagesTest.php`) se mexeu em rotas,
   controllers, `config/seo-services.php` ou no `<head>` do layout.
8. Se mexeu em Blade/CSS/JS, suba `npm run dev` + `php artisan serve` e confira visualmente —
   não há teste automatizado de frontend.
9. Resuma o que mudou e por quê.

## Debugging — abordagem baseada em evidência

Não crie um agent/skill dedicado a "debugging genérico" aqui: o app é pequeno o suficiente para um
fluxo direto ser mais útil que um processo formal. Ao investigar um problema:

1. **Reproduza pela rota**: qual URL/ação dispara o problema? Confira `routes/web.php` para saber
   qual Controller/View está envolvido.
2. **Siga o dado, não o sintoma**: conteúdo estático vem de `config/*.php`; comportamento dinâmico
   real só existe em `ContatoController` (formulário) e `GoogleReviewsService` (avaliações,
   cacheadas — lembre de `Cache::remember`, o problema pode ser cache velho, não código).
3. **Logs**: `storage/logs/laravel.log`. `ContatoController` e `GoogleReviewsService` logam falhas
   com `Log::warning`/`Log::info` — comece por aí em vez de adicionar `dd()` no meio do fluxo.
4. **JS**: sem testes automatizados — abra o DevTools, confira os seletores `data-*` que conectam
   Blade e JS (ex.: `data-quote-simulator`, `data-gallery-lightbox-trigger`). Um seletor Blade
   renomeado sem atualizar o JS correspondente é a causa mais provável de "funcionalidade JS parou
   de funcionar".
5. Antes de alterar código para "consertar", confirme se o comportamento observado é realmente um
   bug e não uma regra intencional (ex.: preço `null` em `quote_vehicle_price_map()` é proposital —
   significa "sob avaliação", ver `skills/pricing-orcamento/SKILL.md`).

## Incertezas conhecidas (não inventadas, marcadas explicitamente)

- Se/quando o "sistema simples evolutivo" citado em `context.md` (cadastro, painel) será construído
  — não confirmado, sem código relacionado hoje.
- Endereço completo, Instagram, horário de funcionamento e URL do Perfil da Empresa no Google —
  `config/business.php` os deixa como `null`/vazio intencionalmente até haver dado real (ver
  `SEO.md` → "Campos pendentes").
- Domínio de produção real (`APP_URL`) — `.env.example` usa `http://localhost` como placeholder.
