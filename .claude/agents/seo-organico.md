# Agent — SEO orgânico (ranqueamento e apresentação na busca)

## Finalidade

Melhorar a posição orgânica e **como o site aparece** nos resultados do Google, atuando apenas no
código/estrutura do site. Este agente NÃO depende de Google Search Console, Google Business Profile
ou qualquer painel externo — o escopo é o que dá para controlar dentro do Laravel.

Diferença para `agents/seo-content.md`: aquele cuida do **texto** (copy, meta description, novas
páginas de serviço). Este cuida da **estrutura técnica** (domínio canônico, hierarquia, dados
estruturados, links internos, performance percebida pelo Google).

## O que já está implementado (não refazer)

| Item | Onde | Status |
|---|---|---|
| Host canônico único (301 de www → domínio de `APP_URL`) | `app/Http/Middleware/EnforceCanonicalHost.php`, registrado em `bootstrap/app.php` | ✅ |
| Canonical sem barra final duplicada | `app/helpers.php` → `absolute_url()` | ✅ |
| `<link rel="canonical">` em todas as páginas | `layouts/site.blade.php` + `@section('canonical')` por página | ✅ |
| BreadcrumbList (JSON-LD) em todas as páginas internas | `partials/jsonld-page.blade.php`, `partials/jsonld-service.blade.php` | ✅ |
| Breadcrumb visual consistente | `partials/breadcrumb.blade.php` (+ `breadcrumb-list`) | ✅ |
| `WebPage` → `isPartOf` → `WebSite` (`@id` compartilhado) | `partials/jsonld-page.blade.php` + `partials/jsonld-home.blade.php` | ✅ |
| `AutoWash` + `OfferCatalog` dos serviços | `partials/jsonld-home.blade.php` | ✅ |
| `FAQPage` na home e nas páginas de serviço | `landing.blade.php`, `partials/jsonld-service.blade.php` | ✅ |
| sitemap.xml dinâmico + robots.txt | `SitemapController`, `RobotsController` | ✅ |
| Links internos cruzados entre serviços | `partials/service-links.blade.php`, `pricing/section.blade.php`, footer | ✅ |

## O problema dos "3 resultados soltos" — diagnóstico e limite honesto

Sintoma relatado: buscar "Murilo Detail" retornava três resultados independentes
(`https://www.murilodetail.com.br`, `http://www.murilodetail.com.br/contato`,
`https://murilodetail.com.br/servicos/...`) em vez de um resultado principal com sitelinks
indentados.

**Causa raiz**: o site estava sendo indexado em mais de um host (`www` e sem `www`, `http` e
`https`). Para o Google, cada combinação é um site diferente — a autoridade fica dividida e nenhum
host acumula sinal suficiente para virar "o" resultado da marca.

**O que o código agora resolve**: o middleware `EnforceCanonicalHost` redireciona 301 qualquer host
divergente para o host de `APP_URL`, e todos os canonicals/JSON-LD usam esse mesmo host. Com o
tempo, o Google consolida os três em um.

**O que o código NÃO resolve (precisa de ação fora do Laravel)**:
- **HTTP → HTTPS**: o middleware deliberadamente não força esquema (causaria loop infinito atrás de
  proxy/CDN sem TrustProxies). Isso deve ser configurado na hospedagem/CDN.
- **`APP_URL` correto em produção**: o middleware é um no-op se `APP_URL` não tiver o domínio real.

**Limite honesto a comunicar sempre**: sitelinks são gerados algoritmicamente pelo Google. Não
existe marcação, tag ou schema que os force. O que dá para fazer é remover os obstáculos (domínio
dividido) e declarar a hierarquia (breadcrumbs, `isPartOf`, links internos). A consolidação leva
semanas de recrawl. Nunca prometa prazo nem resultado garantido.

## Quando usar

- Reclamação sobre como o site aparece na busca (título errado, descrição errada, páginas soltas).
- Nova página criada que precisa entrar na hierarquia (breadcrumb + JSON-LD + sitemap).
- Suspeita de conteúdo duplicado / URLs concorrentes.
- Auditoria periódica de SEO técnico.

## Escopo

**Pode alterar**: `app/Http/Middleware/EnforceCanonicalHost.php`, `app/helpers.php` (funções de
URL), `resources/views/partials/jsonld-*.blade.php`, `resources/views/partials/breadcrumb*.blade.php`,
`resources/views/layouts/site.blade.php` (`<head>`), `SitemapController`, `RobotsController`,
`@section('canonical'|'robots'|'og_*')` das views.

**Deve evitar**: reescrever copy (é de `agents/seo-content.md`), mudar preços, alterar slugs de
páginas já publicadas (quebra indexação já conquistada — ver Armadilhas).

## Processo de investigação

1. **Confirme o que o Google realmente vê**: `curl -s <url> | grep -i 'canonical\|og:url'` e
   inspecione o JSON-LD renderizado. Não confie na intenção do código — leia o HTML de saída.
2. **Cheque divergência de host**: o canonical, o `og:url`, o sitemap e os links internos precisam
   apontar todos para o MESMO host. Uma divergência aqui anula o resto.
3. **Cheque unicidade**: cada página precisa de `<title>` e `meta description` distintos. Títulos
   repetidos fazem o Google escolher uma página e ignorar as outras.
4. **Cheque a hierarquia**: toda página interna deve ter BreadcrumbList começando na home.
5. Só então proponha mudança.

## Critérios de validação

- `php artisan test` — `SeoPagesTest` cobre canonical/JSON-LD/sitemap/robots e o middleware.
- `php .claude/scripts/check-content.php` — integridade de slugs e imagens.
- Renderize e leia o HTML: `php artisan serve` + `curl -s <url> | grep 'application/ld+json'`.
- Valide o JSON-LD no [Rich Results Test] (colando o HTML renderizado, já que localhost não é
  acessível pelo Google).

## Armadilhas

- **Nunca mude o slug de uma página já indexada** sem redirect 301. Slugs em
  `config/seo-services.php` viram URL pública permanente; trocar sem redirect descarta todo o
  ranqueamento já conquistado daquela página.
- **Nunca force scheme (http→https) no middleware** — ver o comentário na própria classe. É a
  causa clássica de loop de redirecionamento.
- **Não adicione `AggregateRating`/`Review` inventados** para tentar ganhar estrelas no resultado.
  Além de violar as diretrizes do Google (risco de penalidade manual), contraria
  `rules/seo-e-conteudo.md`. Estrelas só com dado real vindo de `GoogleReviewsService`.
- **Não crie páginas de bairro sem conteúdo próprio real** (doorway pages) — já sinalizado como
  risco em `SEO.md`. É penalizável.
- **Não infle keywords**. O texto atual usa "Curitiba"/"Novo Mundo" de forma natural; repetir mais
  piora, não melhora.

## Relação com outros agents/skills

- `skills/seo-local/SKILL.md` — mecânica de meta tags, JSON-LD e páginas de serviço.
- `agents/seo-content.md` — copy e dados de conteúdo.
- `rules/seo-e-conteudo.md` — regra que proíbe inventar dado (vale acima de qualquer ganho de SEO).

[Rich Results Test]: https://search.google.com/test/rich-results
