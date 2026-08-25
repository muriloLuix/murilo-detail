---
name: seo-local
description: Como funciona o sistema de SEO local (meta tags, JSON-LD, sitemap, robots, páginas de serviço) do projeto Murilo Detail.
---

# SEO local — Murilo Detail

Regras gerais (o que não fazer): `.claude/rules/seo-e-conteudo.md`. Esta skill é o "como fazer".
Referência histórica de decisões já tomadas: `SEO.md` na raiz do projeto (não duplicar aqui — ler lá).

## Contexto

O site inteiro é otimizado para buscas locais de intenção comercial ("estética automotiva
Curitiba", "lavagem detalhada Curitiba" etc.). Não há CMS: cada página de serviço é um item de um
array PHP, renderizado por um único template. SEO técnico (sitemap, robots, JSON-LD) é gerado
dinamicamente por controllers, não são arquivos estáticos.

## Arquivos importantes

| Arquivo | Papel |
|---|---|
| `resources/views/layouts/site.blade.php` | Monta `<head>` inteiro: title, meta description, canonical, OG, Twitter Card, `@stack('jsonld')`. Todo `@extends` herda daqui. |
| `config/business.php` | Dados centrais da empresa + bloco `seo` (title/description/OG/Twitter default da home, `robots`, `theme_color`). |
| `config/seo-services.php` | Um array por página de serviço (`/servicos/{slug}`). Cada chave = slug de URL. |
| `app/Http/Controllers/ServicosController.php` | `index()` → `/servicos` (lista de pacotes). `show($slug)` → busca em `seo_services($slug)`, 404 se não existir. |
| `app/Http/Controllers/SitemapController.php` | Gera `/sitemap.xml` — itera rotas fixas + `array_keys(seo_services())` automaticamente. |
| `app/Http/Controllers/RobotsController.php` | Gera `/robots.txt`, aponta para o sitemap, bloqueia `/api/`. |
| `resources/views/partials/jsonld-home.blade.php` | JSON-LD `@graph` com `AutoWash` + `WebSite` para a home. |
| `resources/views/partials/jsonld-service.blade.php` | JSON-LD `@graph` com `Service` + `BreadcrumbList` + `FAQPage` (se houver FAQs) por serviço. |
| `resources/views/partials/jsonld-page.blade.php` | JSON-LD `WebPage` + `BreadcrumbList` para páginas internas simples (/servicos, /sobre, /contato, /politicas). Amarra cada página ao `@id` do `WebSite` da home. |
| `resources/views/partials/breadcrumb.blade.php` | Breadcrumb visual. Variantes: `inline` (padrão, dentro do hero) e `bar` (faixa própria). Renderiza a `<ol>` via `partials/breadcrumb-list.blade.php`. |
| `app/Http/Middleware/EnforceCanonicalHost.php` | 301 de qualquer host divergente (ex.: `www.`) para o host de `APP_URL`. No-op em localhost. |
| `app/helpers.php` | `absolute_url()` (normaliza barra final), `business_asset_url()`, `array_filter_null()`, `seo_services()`. |

## Fluxo

**Meta tags de uma página**: a Blade faz `@extends('layouts.site')` e sobrescreve seções via
`@section('title', ...)`. O layout lê essas seções com `$__env->yieldContent('title', $fallback)` —
ou seja, se a página não sobrescrever, cai no fallback (geralmente os defaults de
`config('business.seo')`). Ver o bloco `@php` no topo de `layouts/site.blade.php` para a lista
completa: `title`, `meta_description`, `canonical`, `og_type`, `og_title`, `og_description`,
`og_image`, `og_url`, `twitter_title`, `twitter_description`, `robots`.

**Nova página de serviço**: adicionar uma entrada em `config/seo-services.php` já é suficiente para:
a rota `/servicos/{slug}` funcionar (via `ServicosController::show`), aparecer no sitemap (automático),
ter JSON-LD `Service`+`BreadcrumbList`+`FAQPage` (automático via `jsonld-service.blade.php`), e
aparecer na listagem cruzada (`partials/service-links.blade.php`, usado na home e em `/servicos`).
**Nenhuma alteração de rota é necessária.**

**JSON-LD**: cada página empurra seu próprio `<script type="application/ld+json">` via
`@push('jsonld')` / `@include('partials.jsonld-...')`, renderizado no `<head>` via `@stack('jsonld')`.
Isso permite que cada página tenha um `@graph` diferente sem acoplar o layout a um schema fixo.

Qual partial usar em cada caso:
- Home → `partials.jsonld-home` (`AutoWash` + `WebSite`) + o bloco `FAQPage` inline em `landing.blade.php`.
- Página de serviço → `partials.jsonld-service` (`Service` + `BreadcrumbList` + `FAQPage`).
- Qualquer outra página interna → `partials.jsonld-page`, passando `breadcrumbs`, `pageName` e `pageDesc`.

⚠️ `@push` é avaliado durante a renderização da **view filha**, antes do layout. Por isso
`partials.jsonld-page` **não** consegue ler `$pageTitle`/`$pageDescription` (que só existem dentro de
`layouts/site.blade.php`) — passe `pageName`/`pageDesc` explicitamente no `@include`.

**Padrão de hero das páginas internas** (`/servicos`, `/sobre`, `/contato`, `/politicas-de-atendimento`,
`/servicos/{slug}`): `md-page-hero py-12 sm:py-16` → container `max-w-7xl` → `@include('partials.breadcrumb')`
→ `div` com o conteúdo (`mt-8`). Mantenha essa estrutura ao criar uma página nova, senão o cabeçalho
fica visivelmente fora do padrão do resto do site.

## Regras (específicas deste subsistema — regras gerais estão em `rules/seo-e-conteudo.md`)

- Chave do array em `config/seo-services.php` = campo `slug` interno = parte final da URL. Os três
  precisam bater (o script `scripts/check-content.php` valida isso).
- `related` deve conter apenas slugs que existem no mesmo config.
- Nunca adicione `AggregateRating`/`Review` a `jsonld-home.blade.php` sem que
  `GoogleReviewsService` esteja retornando dado real — ver `skills/google-reviews/SKILL.md`.
- `address` só é incluído no JSON-LD da home se `business('public_address')` estiver preenchido
  (`jsonld-home.blade.php` faz `unset($autoWash['address'])` explicitamente quando vazio) — não
  remova essa checagem.

## Dependências

- `seo_services()` (helper) é consumido por: `ServicosController`, `SitemapController`,
  `partials/service-links.blade.php`, `resources/views/errors/404.blade.php` (sugestões de link).
  Mudar a forma dos dados em `config/seo-services.php` exige revisar todos esses consumidores.

## Padrões para implementar alterações

1. Novo serviço → copiar a forma exata de um item existente em `config/seo-services.php`.
2. Rodar `php .claude/scripts/check-content.php`.
3. Rodar `php artisan test -- --filter=SeoPagesTest` (o teste de slugs desconhecidos → 404 e de
   sitemap cobre parte disso, mas não testa o novo slug específico — considere adicionar o slug à
   lista `$slugs` em `tests/Feature/SeoPagesTest.php::test_service_pages_are_reachable` se a tarefa
   pedir cobertura completa).
4. Conferir visualmente `/servicos/{novo-slug}` no navegador.

## Armadilhas

- Esquecer um dos campos obrigatórios quebra a view (`resources/views/servicos/show.blade.php`
  acessa `$service['h1']`, `$service['intro']` etc. diretamente, sem `??`) — vai gerar erro PHP, não
  falha silenciosa.
- `image` em `config/seo-services.php` frequentemente reaproveita uma imagem já usada em
  `config/pricing.php` (ex.: `limpeza-motor-curitiba` usa uma foto de `public/images/resultados/`).
  Isso é intencional — o projeto não tem uma imagem dedicada por serviço ainda; não é erro a corrigir
  sozinho, mas é uma boa pergunta para o usuário se a tarefa for "melhorar SEO de imagens".
- `robots.txt`/`sitemap.xml` dependem de `business('site_url')`, que vem de `APP_URL`. Em ambiente
  local com `APP_URL=http://localhost`, as URLs geradas não são as de produção — isso é esperado,
  não é bug.

## Debug

- Página de serviço 404 inesperado → confira se a chave do array bate com o `slug` interno e com a
  URL digitada (case-sensitive, regex de rota é `[a-z0-9\-]+`, minúsculo).
- Meta tag errada/vazia → confira se a `@section` correspondente foi de fato declarada na view (o
  fallback do layout pode estar mascarando um `@section` ausente).
- JSON-LD com campo faltando → normalmente é `array_filter_null()` removendo um campo `null`/vazio
  de propósito. Confirme se o dado de origem (`config/business.php`) está preenchido antes de achar
  que é bug no partial.

## Validação

- `php .claude/scripts/check-content.php` (sem erros).
- `php artisan test -- --filter=SeoPagesTest` (verde).
- HTML da página renderiza 1 único `<h1>`, headings em ordem, `<title>`/meta description
  específicos (não o fallback genérico) se a página for relevante para SEO.
- [Rich Results Test] no HTML renderizado, se a tarefa envolveu JSON-LD.

[Rich Results Test]: https://search.google.com/test/rich-results
