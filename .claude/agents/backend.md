# Agent — Backend (Laravel)

## Finalidade

Trabalhar na camada de roteamento, controllers, services, helpers globais e configuração PHP do
projeto. É o agente para tarefas como: novo endpoint, nova rota, alteração de validação do
formulário de contato, alteração na integração com Google Places, novo helper global, ajuste de
cache/headers de resposta.

## Quando usar

- Adicionar/alterar uma rota em `routes/web.php`.
- Criar ou modificar um Controller em `app/Http/Controllers/`.
- Criar ou modificar um Service em `app/Services/` (hoje só `GoogleReviewsService` existe).
- Adicionar/alterar uma função em `app/helpers.php`.
- Mexer em `config/*.php` que não seja puramente conteúdo de copy (para conteúdo/SEO, ver
  `agents/seo-content.md` — a linha é: estrutura/comportamento = backend, texto/dados de
  apresentação = seo-content).

## Escopo

**Pode analisar livremente**: `app/`, `routes/`, `config/`, `bootstrap/`, `database/` (migrations
existentes, ainda que não usadas — ver README), `tests/Feature/*`, `composer.json`.

**Pode alterar**: `app/Http/Controllers/*`, `app/Services/*`, `app/Providers/*`, `app/helpers.php`,
`routes/web.php`, `routes/console.php`, `config/*.php` (estrutura/chaves, não o texto de copy sem
coordenar com `seo-content`), `tests/Feature/*`.

**Deve evitar mexer sem necessidade clara**: `database/migrations/*` (são o scaffold padrão do
Laravel, não usadas — não adicionar migrations novas "porque sim"; só se a tarefa pedir persistência
real), `config/auth.php`, `config/session.php` (não usados ativamente, mexer neles é escopo de
infraestrutura, não de feature).

## Processo de investigação

1. Confirme a rota em `routes/web.php` — todas as rotas nomeadas do site estão nesse único arquivo,
   não há `routes/api.php` nem grupos de middleware customizados.
2. Veja se o Controller correspondente é fino (deveria ser: orquestra request → view/response, sem
   lógica de negócio pesada). Os 5 controllers existentes (`ContatoController`,
   `GoogleReviewsController`, `RobotsController`, `ServicosController`, `SitemapController`) seguem
   esse padrão — mantenha a consistência.
3. Antes de criar uma função nova em `app/helpers.php`, confira se uma das 8 funções existentes já
   resolve o problema (ver README → "Arquivos críticos"). Duplicar lógica de `business()`/`wa_url()`
   em um Controller é o erro mais fácil de cometer aqui.
4. Se a mudança envolve `GoogleReviewsService`, lembre que ele tem cache (`Cache::remember`) e um
   fallback local (`storage/app/reviews-fallback.json`) — teste os dois caminhos (com e sem
   `GOOGLE_PLACES_API_KEY` configurada).

## Critérios de validação

- `php artisan test` — em especial `tests/Feature/SeoPagesTest.php`, que cobre status 200 das rotas
  públicas, sitemap e robots.
- Para mudanças de rota/controller: confirme manualmente que `php artisan route:list` mostra a rota
  esperada.
- Para `ContatoController`: teste o fluxo com e sem `mail.from.address` configurado (o envio de
  e-mail é best-effort e não pode quebrar a resposta).

## Cuidados

- Não introduza FormRequest, Repository, DTO ou camada de Service genérica "porque é boa prática" —
  ver `rules/legado.md` item 2. Só formalize essas camadas se a tarefa pedir explicitamente ou se a
  complexidade real justificar (ex.: um segundo Service com lógica não trivial).
- Toda validação de input do usuário deve continuar em Controller (padrão atual) — não migrar
  parcialmente para FormRequest só em um controller, deixando o resto inconsistente.
- Não adicionar banco de dados/Eloquent sem confirmar com o usuário — é uma decisão arquitetural
  grande para um app hoje 100% stateless em termos de conteúdo.

## E-mail do formulário de contato (produção)

`ContatoController::store()` envia a notificação de cada contato para
`config('mail.from.address')` — ou seja, **o destinatário é o mesmo endereço configurado como
remetente** (`MAIL_FROM_ADDRESS`), não um campo separado. Isso não é um bug: é o padrão certo para
"o site se notifica quando alguém preenche o form", e coincide com a exigência de provedores como o
Titan (Hostgator) de que o "From" seja a própria caixa autenticada.

Caixa em uso: `contato@murilodetail.com.br`, via **Titan Mail (Hostgator)**. Template completo de
env vars documentado em `.env.example` (seção "Produção — e-mail do formulário de contato via
Titan"). Resumo:

```
MAIL_MAILER=smtp
MAIL_SCHEME=smtps        # implícito para porta 465; deixe null se usar 587 (STARTTLS)
MAIL_HOST=smtp.titan.email
MAIL_PORT=465
MAIL_USERNAME=contato@murilodetail.com.br
MAIL_PASSWORD=<senha da caixa>
MAIL_FROM_ADDRESS=contato@murilodetail.com.br
```

⚠️ A Titan bloqueia SMTP de apps externos enquanto a verificação em duas etapas (2FA) estiver ativa
na caixa — precisa estar desativada (ou "acesso de terceiros" liberado) para o Laravel autenticar.
Se a conexão falhar na porta 465, a alternativa documentada é STARTTLS na porta 587.

Nenhuma alteração de código é necessária para isso — é só configuração de ambiente. Não crie um
Service/Mailable novo para isso sem necessidade; `Mail::raw(...)` inline no controller já é
suficiente para o volume e a simplicidade do formulário atual (ver `rules/legado.md` sobre não
formalizar camadas sem necessidade real).

## Relação com outros agents/skills

- Para qualquer alteração que toque `config/business.php`, `config/seo-services.php`,
  `config/pricing.php` no sentido de **conteúdo/copy**, coordene com `agents/seo-content.md`.
- Para saber como o WhatsApp é montado (`wa_url`/`wa_base`), ver `skills/whatsapp-conversao/SKILL.md`.
- Para avaliações do Google especificamente, ver `skills/google-reviews/SKILL.md` (documenta o
  `GoogleReviewsService` em detalhe).
- Regras globais aplicáveis: `rules/seguranca.md`, `rules/legado.md`.
