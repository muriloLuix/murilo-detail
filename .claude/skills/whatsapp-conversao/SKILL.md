---
name: whatsapp-conversao
description: Como os links e mensagens de WhatsApp são montados e centralizados no projeto Murilo Detail.
---

# Conversão via WhatsApp — Murilo Detail

Regras de negócio (o que priorizar, texto de CTA): `.claude/rules/conversao-whatsapp.md`. Esta
skill documenta a implementação técnica.

## Contexto

WhatsApp é o único canal de conversão do site. Não há checkout, não há agendamento online — todo
"comprar"/"agendar" termina em um link `https://wa.me/<numero>?text=<mensagem>` aberto em nova aba.

## Arquivos importantes

| Arquivo | Papel |
|---|---|
| `app/helpers.php` | `wa_url($mensagem = null)`, `wa_base()`, `business()`. |
| `config/business.php` | `whatsapp_number` (só dígitos, com DDI: `5541995402028`), `whatsapp_default_message`. |
| `resources/views/partials/whatsapp-cta.blade.php` | Componente de botão CTA padrão (`@props`: `message`, `label`, `class`, `text`). |
| `resources/js/quote-simulator.js` | Monta uma mensagem de WhatsApp client-side a partir do formulário do simulador. |
| `config/pricing.php` | Campo `wa_msg` por pacote, `precos`/`adicionais`. |
| `config/seo-services.php` | Campo `wa_message` por serviço. |
| `config/maintenance-plans.php` | Campo `whatsapp_message` por plano. |

## Fluxo

Duas formas de gerar o link, ambas em `app/helpers.php`:

```php
wa_url($mensagem)              // retorna a URL completa pronta: https://wa.me/...?text=...
wa_base() . rawurlencode($msg) // para quando a view precisa montar o texto inline (interpolação Blade)
```

Ambas leem `business('whatsapp_number')`. **Nunca hardcode o número em uma view** — se
`config/business.php` mudar o número, todo o site precisa refletir isso automaticamente.

`wa_url(null)` usa `business('whatsapp_default_message')` como mensagem padrão — é o link do botão
"WhatsApp" genérico do header/footer, sem contexto de serviço específico.

## Regras

Ver `.claude/rules/conversao-whatsapp.md` para as regras completas (texto de botão, posicionamento
de CTA, área de toque). Resumo técnico:

- Botão CTA padrão → usar `@include('partials.whatsapp-cta', ['message' => ..., 'label' => ...])`.
- Botão com classe/estilo diferente do padrão → `whatsapp-cta` aceita `class` customizada (ver
  `resources/views/servicos/show.blade.php`, que passa uma classe maior para o CTA final).
- Quando a view monta a URL inline (ex.: `landing.blade.php`, `partials/pricing/plan-card.blade.php`)
  em vez de usar o partial, é porque precisa de HTML mais customizado que o partial genérico não
  cobre (ícone com classes diferentes, layout do botão) — ainda assim sempre via `wa_base()` +
  `rawurlencode()`, nunca montando a string `https://wa.me/...` manualmente.

## Simulador de orçamento (caso especial)

`quote-simulator.js` **não usa `wa_url()`** porque roda no navegador, sem acesso a helpers PHP. Ele:

1. Lê um `<script type="application/json" data-quote-config>` (gerado no Blade via
   `json_encode([...])`, incluindo `waNumber` vindo de `business('whatsapp_number')`) — é assim que
   o número chega ao JS sem hardcode.
2. Monta a mensagem em `buildMessage(data)`.
3. Monta a URL final: `https://wa.me/${number}?text=${encodeURIComponent(msg)}` diretamente em
   `renderSummary()`.

Se `business('whatsapp_number')` mudar, o simulador acompanha automaticamente (o valor é injetado
no `data-wa-number` do elemento raiz e no JSON de config) — não precisa tocar em `quote-simulator.js`.

## Dependências

- `partials/whatsapp-cta.blade.php` é incluído em: `landing.blade.php` (indiretamente via outros
  partials), `servicos/show.blade.php`, `errors/404.blade.php`, `partials/google-reviews.blade.php`
  (estado sem configuração).
- `wa_url()`/`wa_base()` são chamadas diretamente em `partials/site-header.blade.php`,
  `partials/site-footer.blade.php`, `contato.blade.php`, `sobre.blade.php`, `servicos.blade.php`,
  `politicas.blade.php`, `partials/maintenance-plans.blade.php`, `partials/pricing/plan-card.blade.php`.

## Armadilhas

- Esquecer `rawurlencode()` ao montar a mensagem manualmente quebra a URL (caracteres especiais,
  acentos). `wa_url()` já faz isso internamente — prefira sempre que possível.
- `whatsapp_number` em `config/business.php` fica sem `+` e sem espaços (formato `55DDNNNNNNNNN`).
  Se copiar de `phone_international` (mesmo número, mas com `+` na frente), o link do WhatsApp fica
  errado — são campos com o mesmo valor lógico, mas formatos diferentes, não intercambiáveis
  diretamente. `wa_url()`/`wa_base()` já usam o campo certo (`whatsapp_number`); ao adicionar código
  novo, nunca leia `phone_international` para montar um link `wa.me`.
- No JS do simulador, o número vem de `root.dataset.waNumber` (atributo `data-wa-number` do elemento
  `[data-quote-simulator]`) — se esse atributo for removido do Blade, o botão final do simulador
  quebra silenciosamente (fica com `href="https://wa.me/?text=..."`, sem número).

## Debug

- Botão WhatsApp com link errado/vazio → confira `config/business.php.whatsapp_number` primeiro,
  depois se a view está de fato usando `wa_url()`/`wa_base()` e não uma string hardcoded antiga.
- Simulador não gera link → abra o DevTools, confira se `[data-quote-config]` contém JSON válido
  (erro de `json_encode` por caractere não escapado quebraria isso silenciosamente — `readConfig()`
  em `quote-simulator.js` engole erro de parse com `try/catch` e retorna `null`).

## Validação

- Clique manual no botão em cada contexto (header, hero, pós-preços, pós-galeria, footer, página de
  serviço) e confirme que abre o WhatsApp Web/app com a mensagem correta preenchida.
- Para o simulador: preencha o formulário completo e confirme que a mensagem final
  (`buildMessage()`) reflete todos os campos preenchidos.
