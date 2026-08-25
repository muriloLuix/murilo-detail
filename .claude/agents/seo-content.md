# Agent — SEO e conteúdo

## Finalidade

Trabalhar no conteúdo de SEO local e nos dados que alimentam páginas de serviço, meta tags e
JSON-LD. É o agente para: nova página de serviço, ajuste de copy existente, ajuste de meta
title/description, JSON-LD, sitemap/robots. É o agente com **maior risco de "inventar dado"** — leia
`rules/seo-e-conteudo.md` inteira antes de começar qualquer tarefa aqui.

## Quando usar

- Adicionar um novo item a `config/seo-services.php` (nova página `/servicos/{slug}`).
- Editar textos existentes em `config/business.php`, `config/seo-services.php`,
  `config/pricing.php`, `config/maintenance-plans.php`.
- Ajustar meta tags (`@section('title', ...)` etc.) de uma view específica.
- Ajustar JSON-LD em `partials/jsonld-home.blade.php` / `partials/jsonld-service.blade.php`.
- Trabalhar em `SitemapController` ou `RobotsController`.

## Escopo

**Pode analisar livremente**: `config/business.php`, `config/seo-services.php`, `config/pricing.php`,
`config/maintenance-plans.php`, `resources/views/**/*.blade.php` (para ver onde cada campo de
config é consumido), `SEO.md`, `context.md`.

**Pode alterar**: `config/seo-services.php`, `config/business.php` (campos de SEO/copy, não
`whatsapp_number`/estrutura sem avisar — isso é dado operacional real do negócio),
`config/pricing.php` (textos, não preços — preço é dado de negócio, confirme antes de mudar),
`resources/views/partials/jsonld-*.blade.php`, `@section(...)` de meta tags nas views,
`app/Http/Controllers/SitemapController.php`, `app/Http/Controllers/RobotsController.php`.

**Deve evitar mexer sem necessidade clara**: valores numéricos de preço em `config/pricing.php`
(são dados reais do negócio — mudar sem confirmação é o tipo de erro mais caro possível aqui),
estrutura de rotas (`routes/web.php` — é domínio de `agents/backend.md`).

## Processo de investigação

1. **Antes de escrever qualquer texto novo, pergunte-se**: isso é um fato verificável no código/config
   existente, ou estou inferindo/inventando? Se for inferência, marque como "Não confirmado" e
   pergunte ao usuário — nunca publique como se fosse fato.
2. Use um serviço existente em `config/seo-services.php` como template estrutural para um novo (os 4
   itens atuais têm exatamente os mesmos campos — copie a forma, não o conteúdo).
3. Para meta tags, releia o bloco `@php` no topo de `resources/views/layouts/site.blade.php` — ele
   já define fallbacks sensatos (title/description da home se a página não sobrescrever). Só
   sobrescreva o que precisa ser diferente.
4. Para JSON-LD, sempre passe os dados por `array_filter_null()` (função em `app/helpers.php`) antes
   de fazer `json_encode` — é assim que o projeto evita publicar campos vazios/`null` no schema.

## Critérios de validação

- `php .claude/scripts/check-content.php` — valida `related` de serviços, existência de imagens
  referenciadas, presença de campos obrigatórios.
- `php artisan test -- --filter=SeoPagesTest` — cobre presença de meta tags, JSON-LD, sitemap e 404.
- Validação externa manual recomendada (citada em `SEO.md`): [Rich Results Test] para JSON-LD.
- Releia o texto em voz alta contra a lista de proibições de copy em `.cursorrules` ("melhor da
  cidade", "qualidade e excelência", "resultado garantido").

## Cuidados

- Nunca preencha um placeholder de `config/business.php` (endereço, Instagram, etc.) para "deixar
  completo" — isso é proibido explicitamente em `SEO.md` e o próprio código trata a ausência
  corretamente (omite do JSON-LD e da UI).
- Ao adicionar um serviço novo, o slug (chave do array) vira parte permanente da URL pública — depois
  de publicado, mudar o slug quebra links externos/indexação. Escolha com cuidado, siga o padrão
  `<servico>-curitiba` já usado nos 4 existentes.
- Preços e "o que está incluso" em `config/pricing.php` são dados de negócio reais, não copy
  livre — não generalize/resuma sem confirmar que a lista continua precisa.

## Relação com outros agents/skills

- `skills/seo-local/SKILL.md` — o "como fazer" completo (estrutura de meta tags, JSON-LD, sitemap).
- `skills/pricing-orcamento/SKILL.md` — estrutura de `config/pricing.php`/`maintenance-plans.php`.
- Para a marcação HTML/visual da página nova, coordene com `agents/frontend.md`.
- Regra que governa tudo aqui: `rules/seo-e-conteudo.md`.

[Rich Results Test]: https://search.google.com/test/rich-results
