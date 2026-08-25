---
name: pricing-orcamento
description: Estrutura de pacotes, preços, planos de manutenção e o simulador de orçamento do projeto Murilo Detail.
---

# Pricing e orçamento — Murilo Detail

## Contexto

Três sistemas de "preço" distintos, cada um com seu próprio arquivo de config e propósito. Não
confundir os três ao editar:

1. **Pacotes avulsos** (`config/pricing.php` → `packages`) — Essencial/Completo/Premium, preço fixo
   por tipo de veículo (Sedã/SUV), exibidos em `/` e `/servicos`.
2. **Adicionais** (`config/pricing.php` → `adicionais`) — serviços extras com preço "a partir de",
   texto livre (não numérico).
3. **Planos de manutenção recorrente** (`config/maintenance-plans.php`) — mensal/quinzenal/trimestral,
   **sem preço fixo** (`price` sempre `null` hoje — "sob consulta" é o comportamento atual, não um
   dado faltando por engano).

Além disso, o **simulador de orçamento** (`partials/quote-simulator.blade.php` +
`resources/js/quote-simulator.js`) cruza os dados de `packages` com o tipo de veículo escolhido pelo
usuário para dar uma estimativa — é o consumidor mais complexo desses dados.

## Arquivos importantes

| Arquivo | Papel |
|---|---|
| `config/pricing.php` | `disclaimer`, `packages` (array de pacotes), `adicionais`. |
| `config/maintenance-plans.php` | Array de planos recorrentes. |
| `app/helpers.php` → `quote_vehicle_price_map()` | Converte `packages` em um mapa `pacote → tipo de veículo → preço` (só reconhece `sedan`/`suv` pelo texto do label — ver Armadilhas). |
| `resources/views/partials/pricing/section.blade.php` | Seção completa (header + grid de pacotes + adicionais), usada em `landing.blade.php` e `servicos.blade.php` com props diferentes (`heading`, `lead`, `sectionId`, `linkVerTodos`). |
| `resources/views/partials/pricing/plan-card.blade.php` | Um card de pacote. |
| `resources/views/partials/maintenance-plans.blade.php` | Grid dos 3 planos recorrentes. |
| `resources/views/partials/quote-simulator.blade.php` | Formulário do simulador + `<script type="application/json" data-quote-config>` com os dados serializados para o JS. |
| `resources/js/quote-simulator.js` | Validação client-side, cálculo de estimativa, montagem da mensagem de WhatsApp. |

## Fluxo do simulador (o mais complexo do projeto)

1. Blade serializa `quote_vehicle_price_map()` + labels fixos de tipo de veículo/condição/local em
   um `<script type="application/json">` dentro da própria seção.
2. `quote-simulator.js` lê esse JSON (`readConfig()`), nunca faz fetch ao servidor.
3. Usuário preenche nome, modelo, tipo de veículo, pacote, condição do carro, local de atendimento
   (+ bairro/cidade se for "delivery"), adicionais (checkboxes), observações.
4. `validate()` roda no `submit` (com `event.preventDefault()`), marca erros por campo.
5. `collect()` monta um objeto de dados; `packagePrice()` busca o preço no mapa pelo par
   pacote+tipo de veículo (pode ser `null` = "sob avaliação").
6. `renderSummary()` escreve o resumo na tela e monta o `href` final do botão de WhatsApp
   (`https://wa.me/${number}?text=${encodeURIComponent(msg)}`).

Nada é enviado ao backend — confirmado como política pública em `politicas.blade.php` seção 12.

## Regras

- Preços em `config/pricing.php` (`packages[].precos[].valor`) são **inteiros em reais**, sem
  centavos, sem `R$` (a formatação fica na view: `R$&nbsp;{{ $preco['valor'] }}` no card,
  `Intl.NumberFormat('pt-BR', {style:'currency', currency:'BRL'})` no JS do simulador).
- `adicionais[].valor` é **texto livre** ("a partir de R$ 80", "taxa sob avaliação") — não tente
  tratar como número, é exibido literalmente.
- `maintenance-plans.php[].price` é sempre `null` hoje — a view já trata isso ("Valor sob consulta").
  Só preencha um valor numérico ali se o negócio realmente definir preço fixo para o plano (dado
  real, não estimativa).
- Preço é dado de negócio real — qualquer alteração de valor precisa ser um número confirmado pelo
  usuário, nunca estimado/arredondado por conta própria.

## Dependências

- `quote_vehicle_price_map()` depende do formato exato de `packages[].precos[].label` (ver
  Armadilhas) — mudar o texto do label pode quebrar silenciosamente o mapeamento.
- `partials/pricing/plan-card.blade.php` é `@include`ado por `partials/pricing/section.blade.php`,
  que por sua vez é `@include`ado por `landing.blade.php` e `servicos.blade.php` com props
  diferentes — ao mudar `plan-card.blade.php`, teste as duas páginas.

## Padrões para implementar alterações

- Novo pacote → seguir a forma exata de um `packages[]` existente (todos os campos: `id`, `nome`,
  `destaque`, `imagem`, `subtitulo`, `precos`, `inclui`, `rodape_ideal`, `rodape_tempo`, `wa_msg`).
- Novo adicional → `nome`, `valor` (texto), `slug` opcional (se existir uma página de serviço
  relacionada em `config/seo-services.php`, o item vira link clicável — ver `partials/pricing/section.blade.php`).
- Após qualquer mudança em `pricing.php`/`maintenance-plans.php`, rodar
  `php .claude/scripts/check-content.php` (valida imagens referenciadas e slugs de adicionais).

## Armadilhas

- `quote_vehicle_price_map()` só reconhece **"sed" → sedan** e **"suv" → suv** no texto do `label`
  de cada preço (`str_contains($label, 'sed')` / `str_contains($label, 'suv')`, case-insensitive via
  `mb_strtolower`). Pacotes com preço para hatch/picape/van (`hatch`/`pickup`/`large` no simulador)
  **nunca são preenchidos automaticamente** — ficam `null` ("sob avaliação") mesmo que o pacote
  tenha, no futuro, um preço para esses tipos. Se adicionar preço para outro tipo de veículo em
  `config/pricing.php`, o helper precisa ser atualizado também (é limitação conhecida, não bug a
  "descobrir" de novo).
- O `id` de cada pacote em `config/pricing.php` é usado como `value` do `<option>` no simulador —
  mudar um `id` existente quebra qualquer link/cache externo que dependa dele (baixo risco aqui, mas
  confira `partials/pricing/plan-card.blade.php` que usa `id="{{ $package['id'] }}"` como anchor).

## Debug

- Simulador mostra "Sob avaliação" para uma combinação que deveria ter preço → primeiro suspeite do
  parsing de `label` descrito acima, não do JS.
- Card de pacote não aparece na página → confira se `config/pricing.php` está retornando o array
  esperado (`php artisan tinker` → `config('pricing.packages')`) antes de mexer na Blade.

## Validação

- `php .claude/scripts/check-content.php`.
- No navegador: abrir o simulador, testar ao menos uma combinação de cada tipo de veículo × cada
  pacote, confirmar que "sob avaliação" só aparece onde é esperado (hatch/pickup/large, ou
  sedan/suv sem preço cadastrado).
- Conferir que o card de pacote em destaque (`destaque: true`) ainda recebe o badge e o destaque
  visual (`pricing-plan--featured` em `resources/css/app.css`).
