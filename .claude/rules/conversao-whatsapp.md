# Regra global — Conversão via WhatsApp

O WhatsApp é o único canal de conversão real do site (o formulário de contato existe, mas é
secundário — ver `agents/backend.md`). Ver `skills/whatsapp-conversao/SKILL.md` para detalhes de
implementação.

## Regras

- **Nunca** monte um link `wa.me` manualmente. Use sempre `wa_url($mensagem)` (retorna a URL
  completa) ou `wa_base()` + `rawurlencode($mensagem)` (quando a view precisa concatenar, como em
  `landing.blade.php`). Ambos vivem em `app/helpers.php` e leem `business('whatsapp_number')` —
  centralizar aqui é o que garante que o número mude em um único lugar (`config/business.php`).
- Toda mensagem pré-preenchida deve conter, quando fizer sentido para o contexto: serviço de
  interesse, bairro/cidade, tipo/modelo do carro. Veja os exemplos existentes em
  `config/pricing.php` (`wa_msg` de cada pacote) e `config/seo-services.php` (`wa_message`) como
  modelo de tom e estrutura.
- Texto de botão específico ("Agendar no WhatsApp", "Chamar no WhatsApp", "Orçar no WhatsApp") —
  nunca "Fale conosco" genérico. Use o partial `partials/whatsapp-cta.blade.php` quando o botão for
  um CTA padrão; ele já aplica `aria-label`, ícone e classe `md-btn-whatsapp`.
- CTA de WhatsApp deve aparecer: no hero, após a seção de preços, após prova social/galeria, e como
  botão fixo/sempre visível no header (`partials/site-header.blade.php`). Ao adicionar uma seção
  nova de conteúdo relevante (novo serviço, novo pacote), considere se ela também precisa de um CTA.
- Área de toque mínima 44px (`min-h-11`/`min-h-[3rem]` já usados nos CTAs existentes) e
  `focus-visible` com anel visível — confirme que qualquer CTA novo mantém isso.

## Simulador de orçamento — cuidado extra

O simulador (`partials/quote-simulator.blade.php` + `resources/js/quote-simulator.js`) monta a
mensagem de WhatsApp **inteiramente no cliente** (não envia nada ao servidor — confirmado em
`politicas.blade.php` seção 12: "não armazenamos esses dados no servidor só por essa simulação").
Se alterar esse fluxo para enviar dados ao backend, isso muda uma política pública já publicada —
avise o usuário antes de implementar.
