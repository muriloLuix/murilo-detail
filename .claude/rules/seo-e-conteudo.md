# Regra global — SEO e conteúdo

Ver também `skills/seo-local/SKILL.md` para o "como fazer" detalhado. Esta regra cobre o "o que
nunca fazer".

## Não inventar dados

Esta é a regra mais importante do projeto em matéria de conteúdo — está explícita em `SEO.md`
("Campos pendentes (não inventados)") e deve ser seguida à risca:

- Nunca preencha `config/business.php` com endereço, CEP, Instagram, horário de funcionamento,
  avaliações ou domínio de produção fictícios. Os campos ficam `null`/vazios até existir dado real
  fornecido pelo usuário — e a Blade já trata a ausência (`array_filter_null()`, `@if` condicionais).
- Nunca crie depoimentos, avaliações, número de "clientes atendidos" ou estatísticas sem fonte real.
  A seção de avaliações (`partials/google-reviews.blade.php`) já tem um estado explícito de "sem
  configuração" — não substitua por dado inventado para "preencher a seção".
- Nunca adicione `AggregateRating`/`Review` ao JSON-LD sem dado real vindo da API do Google
  (`GoogleReviewsService`). `partials/jsonld-home.blade.php` já omite `address`/`sameAs` quando os
  dados não existem — mantenha esse padrão em qualquer JSON-LD novo.
- Se precisar de um novo serviço/página e faltar informação (preço, tempo, cuidados), pergunte ao
  usuário em vez de inferir. Marque explicitamente como "Não confirmado" se documentar algo incerto.

## Meta tags e `<head>`

- Todo `@extends('layouts.site')` deve popular pelo menos `title`, `meta_description` e `canonical`
  via `@section(...)`. Ver o bloco `@php` no topo de `layouts/site.blade.php` para os defaults.
- 1 único `<h1>` por página. Hierarquia de headings sem pular nível (h2 → h3, nunca h2 → h4) —
  confirmado em todas as views atuais.
- Imagens: sempre `width`/`height` explícitos, `alt` descritivo (nunca genérico como "imagem"),
  `loading="lazy"` fora da primeira dobra (a imagem do hero usa `fetchpriority="high"` em vez de
  lazy — é intencional, é LCP).

## JSON-LD

- Use os partials existentes (`partials/jsonld-home.blade.php`, `partials/jsonld-service.blade.php`)
  como modelo — eles já resolvem "omitir campo vazio" via `array_filter_null()`. Não construa JSON-LD
  manual sem essa função nas próximas páginas.
- `@type` usado hoje: `AutoWash` (não `LocalBusiness` genérico — é um subtipo mais específico do
  schema.org, já decidido no projeto). Mantenha a consistência a menos que haja motivo para mudar.
- Sempre valide mentalmente contra o [Rich Results Test] antes de considerar concluído (citado em
  `SEO.md`); se alterar o JSON-LD da home ou de serviço, rode `tests/Feature/SeoPagesTest.php`, que
  verifica a presença de `"@type":"AutoWash"` no HTML da home.

## Nova página de serviço (`config/seo-services.php`)

- A chave do array **é** o slug da URL (`/servicos/{slug}` em `routes/web.php`, resolvido por
  `ServicosController::show()` via `seo_services($slug)`). A chave deve ser idêntica ao campo
  `slug` interno do item.
- Campos obrigatórios (todos usados em `resources/views/servicos/show.blade.php` e no JSON-LD):
  `slug`, `name`, `short_name`, `title`, `meta_description`, `h1`, `intro`, `benefits` (array),
  `how`, `when`, `care`, `area`, `faqs` (array de `pergunta`/`resposta`), `wa_message`, `image`,
  `image_alt`. Campo opcional: `related` (array de outras chaves do mesmo config).
- Depois de adicionar/editar um serviço, rode `php .claude/scripts/check-content.php` — ele valida
  que `related` aponta para slugs existentes e que `image` existe em `public/`.
- Lembre de adicionar o novo slug ao `SitemapController` **não é necessário manualmente** — ele
  itera `seo_services()` automaticamente (`foreach (array_keys(seo_services() ?? []) as $slug)`).

## Modelo de atendimento — descrever sempre as DUAS opções

Fato do negócio, confirmado com o usuário em 2026-08-25. Errar isso confunde o cliente na hora de
decidir, então é regra, não preferência:

1. **Serviço executado em espaço próprio**, no bairro Novo Mundo, Curitiba, com garagem coberta.
2. **Busca e entrega do veículo** como opção, conforme a região (sem custo em algumas; nas mais
   distantes, cobra-se apenas o deslocamento ida/volta).

Nunca escreva copy que sugira que o serviço é **só** delivery/a domicílio, nem que é **só** no
espaço próprio. Não use "atendimento em casa"/"lavagem a domicílio" — o serviço não é executado na
casa do cliente. O termo correto para a segunda opção é **"busca e entrega"** (ou "atendimento com
deslocamento", já usado no simulador).

Onde isso aparece hoje (revisar junto se mudar): seção `#como-funciona` em `landing.blade.php`
(dois cards lado a lado), `partials/site-footer.blade.php`, `contato.blade.php`,
`servicos.blade.php`, campo `area` de cada item em `config/seo-services.php`, e o adicional
"Busca e entrega do veículo" em `config/pricing.php`.

> Histórico: `context.md` descrevia o negócio como "estética automotiva residencial (atendimento em
> casa)" — modelo antigo, já corrigido no próprio arquivo. Se encontrar essa descrição em algum
> lugar, é resquício e deve ser ajustado.

## Copy / tom de voz

Regras de `context.md`/`.cursorrules`, confirmadas pelo texto real das views: direto, sem "melhor
da cidade" ou "qualidade e excelência" vazias, sem prometer resultado garantido em manchas/danos
pré-existentes (ver `config/seo-services.php` → campo `care` de cada serviço, que sempre inclui uma
ressalva realista). Ao escrever copy nova, siga esse padrão de honestidade nas limitações.

[Rich Results Test]: https://search.google.com/test/rich-results
