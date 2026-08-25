# Regra global — Código legado e inconsistências conhecidas

> **Regra central**: não modernize, refatore ou "corrija" nada listado aqui só por preferência
> estética ou por parecer inconsistente. Preserve o comportamento existente, a menos que a tarefa
> peça explicitamente para tratar um destes pontos. Esta lista existe para você **não perder tempo
> "descobrindo" o mesmo problema de novo** nem tratá-lo como bug novo.

Cada item abaixo foi confirmado por leitura direta do código durante a auditoria de 2026-08-25 —
não é suposição.

## 1. Código morto confirmado

- **`resources/views/welcome.blade.php`** — view padrão do scaffold Laravel. Nenhuma rota a
  referencia (`routes/web.php` usa `Route::view('/', 'landing')`). Não editar como se fosse a home.
- ~~`resources/js/carousel.js`~~ — **removido em 2026-08-25** (junto com o `import './carousel'` em
  `resources/js/app.js`). Implementava um carrossel de depoimentos (`[data-depoimentos-carousel]`,
  `[data-depoimento-card]`) que nenhuma Blade view usava (a seção de prova social hoje é
  `partials/google-reviews.blade.php`, sem carrossel) e contradizia `.cursor/rules/frontend.mdc`
  (que proibia carrosséis). Se uma tarefa futura pedir um carrossel, **não reaproveitar** — construa
  do zero seguindo o padrão de "sem carrossel/slider" do projeto, ou pergunte antes.
- **`resources/css/app.css`** — regras para `[data-servico-inclui]`, `[data-servico-inclui-icon]`,
  `[data-servico-inclui-body]`, `[data-servico-inclui-inner]` (um `<details>` animado de "o que
  inclui"). Nenhuma Blade view atual usa esses atributos. CSS morto, sem efeito. Diferente do
  carrossel, isso é potencialmente reaproveitável (não contraria nenhuma regra do projeto) — se a
  tarefa pedir um "o que inclui" expansível na página de serviços, esse CSS já existe, só falta o
  Blade.

## 1.5. Nota sobre `.cursor/rules/*.mdc`

Durante esta auditoria (2026-08-25), `.cursor/rules/backend.mdc` e `.cursor/rules/frontend.mdc`
foram removidos do working tree (mudança não commitada, feita fora desta sessão — provavelmente
migração para este próprio `.claude/`). O arquivo `.cursorrules` (raiz, singular, fora de
`.cursor/`) **continua existindo**. As referências a `backend.mdc`/`frontend.mdc` abaixo e em outros
arquivos deste `.claude/` descrevem o que esses arquivos diziam **quando ainda existiam** — o
conteúdo é mantido aqui porque explica *por que* certos padrões do projeto divergem do que estava
documentado. Se esses `.mdc` não voltarem a existir, trate `.claude/` como o substituto direto deles
e, ao encontrar essas referências, apenas ignore a expectativa de que o arquivo `.mdc` ainda esteja
lá para consulta.

## 2. Documentação/regra desatualizada vs. código real

- **`.cursorrules` diz "PROIBIDO CSS puro (arquivos .css custom)"**, mas o projeto mantém
  `resources/css/murilo-detail-theme.css` como arquivo CSS customizado central (tokens + `@layer
  components`). Ver `rules/stack-e-prioridades.md` para como interpretar essa regra na prática —
  a interpretação correta é "não crie CSS solto novo", não "o projeto não tem CSS".
- **`.cursor/rules/backend.mdc` descreve uma arquitetura em camadas** (Services, FormRequests,
  DTOs/ViewModels, Models de domínio) **que não existe no código**. Hoje: Controllers finos +
  helpers globais + `config/*.php` como fonte de dados. `GoogleReviewsService` é o único "Service"
  real. Não force a criação de FormRequest/DTO/Repository só porque o `.mdc` os menciona como
  padrão "recomendado" — isso seria introduzir abstração sem necessidade real (indo contra a
  própria regra de "sem overengineering" do mesmo documento).
- **Partials com `@props([...])` incluídos via `@include`, não via `<x-component>`** — ex.:
  `partials/whatsapp-cta.blade.php`, `partials/pricing/section.blade.php`,
  `partials/pricing/plan-card.blade.php`, `partials/gallery-*.blade.php`, `partials/breadcrumb.blade.php`,
  `partials/faq-section.blade.php`, `partials/service-links.blade.php`. A diretiva `@props` só tem
  efeito real em componentes Blade anônimos renderizados como `<x-nome-do-arquivo>` (via
  `resources/views/components/`); usada dentro de um partial chamado com `@include('partials.x', [...])`,
  ela não quebra nada (todas as chaves são sempre passadas explicitamente no array do `@include`),
  mas também não cumpre o papel de "props com defaults" que o nome sugere — é decoração herdada de
  um padrão que não foi concluído. **Não é bug**, mas também não é o padrão recomendado por
  `.cursor/rules/frontend.mdc` (`components/hero`, `components/pricing`, etc. como componentes Blade
  de verdade). Ao criar um partial novo, siga o padrão real e dominante do projeto (`@include` +
  array de dados), não o texto do `.mdc`. Só migre para componentes `<x-...>` de verdade se o
  usuário pedir essa refatoração explicitamente.

## 3. Convenções mistas de idioma

Nomes de variáveis/arrays em Blade e config misturam português e inglês livremente (`$package['nome']`
vs. `$service['name']`, `config('pricing.adicionais')` vs. `config('maintenance-plans')`). Isso é o
padrão real do projeto — não é um erro a "corrigir" traduzindo tudo para um idioma só. Ao adicionar
campos novos a um array já existente (`config/pricing.php`, `config/seo-services.php`), siga a
convenção de nomenclatura **daquele arquivo específico**, não uma convenção global.

## 4. `resources/js/bootstrap.js` importa axios sem uso ativo confirmado

`window.axios` é configurado com header `X-Requested-With`, mas nenhum JS do projeto
(`quote-simulator.js`, `google-reviews.js`, etc.) usa `axios` — `google-reviews.js` usa `fetch`
nativo. Não confirmado se é preparação para uso futuro ou sobra do scaffold Laravel padrão. Não
remover sem perguntar — o custo de manter é baixo (é dependência padrão do Breeze/scaffold) e pode
haver uso planejado não documentado.
