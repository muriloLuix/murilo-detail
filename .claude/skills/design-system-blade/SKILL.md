---
name: design-system-blade
description: Tokens de cor, tipografia, classes utilitárias md-* e o padrão de partials Blade usados em todo o projeto Murilo Detail.
---

# Design system e padrão de Blade — Murilo Detail

## Contexto

Tailwind CSS 4 (`@tailwindcss/vite`, sem `tailwind.config.js` — configuração via `@theme` direto no
CSS, que é o padrão do Tailwind v4). Paleta off-white/preto/dourado, definida uma única vez e
reaproveitada via classes utilitárias próprias (`md-*`) para não repetir combinações longas de
utilitário em toda view.

## Arquivos importantes

| Arquivo | Papel |
|---|---|
| `resources/css/app.css` | Entry point CSS: `@import 'tailwindcss'`, `@import './murilo-detail-theme.css'`, `@source` (paths que o Tailwind v4 escaneia para gerar classes), fontes (`--font-sans`, `--font-display`), CSS de animação de modais/lightbox/pricing. |
| `resources/css/murilo-detail-theme.css` | Tokens de cor (`--color-md-*`, dentro de `@theme`) + todas as classes `md-*` (`@layer components`). **Fonte única da paleta e dos componentes visuais reutilizáveis.** |
| `vite.config.js` | Entry points (`resources/css/app.css`, `resources/js/app.js`), plugin Tailwind. |
| `resources/views/layouts/site.blade.php` | Import de fontes Google (Bricolage Grotesque + Montserrat) e Font Awesome via CDN, com `media="print" onload="this.media='all'"` (técnica para não bloquear render). |

## Tokens principais (não redefinir em outro lugar)

- Fundo: `--color-md-bg` (#f7f5f0), `--color-md-bg-secondary` (branco), `--color-md-bg-soft`,
  `--color-md-bg-warm`.
- Texto: `--color-md-text`, `--color-md-text-secondary`, `--color-md-text-muted`,
  `--color-md-text-on-dark(-muted)` (para seções escuras, ex. footer).
- Destaque: `--color-md-gold` (#b58a3b) e variações (`-dark`, `-soft`, `-border`, `-ink`).
- Preto de marca: `--color-md-black`, `--color-md-black-soft` (usado em footer e `.md-section-dark`).
- WhatsApp: `--color-md-whatsapp` (#25d366) — cor própria, não usar `--color-md-gold` para CTAs de
  WhatsApp mesmo que visualmente pareça combinar mais.

## Classes `md-*` mais usadas (evitar reinventar)

- Layout de seção: `.md-section`, `.md-section-alt`, `.md-section-warm`, `.md-section-dark`,
  `.md-page-hero` (+ `.md-page-hero-glow` para o efeito de gradiente radial no topo).
- Tipografia: `.md-heading`, `.md-heading-sm`, `.md-lead`, `.md-label`, `.md-text`, `.md-text-strong`.
- Superfícies: `.md-card`, `.md-card-lg`, `.md-card-hover` (combinar com `.md-card`/`.md-card-lg`
  para o efeito hover), `.md-badge`, `.md-stat-card`.
  - `.md-card-hover` faz **lift + zoom** (`-translate-y-1.5` + `scale-[1.02]`) com borda dourada e
    sombra mais forte — a mesma linguagem visual dos cards de pacote (`.pricing-plan`). Se o card
    tiver um `.md-icon-tile` dentro, o ícone também anima (escala + fundo dourado sólido) via
    `.md-card-hover:hover .md-icon-tile`. Para ganhar esse efeito de graça, use `.md-icon-tile`
    no ícone em vez de recriar um `<span>` com utilitários soltos (sobrescreva tamanho/formato com
    utilitário — `h-12 w-12 rounded-full` etc. — que a utility vence a classe de componente).
- Botões: `.md-btn-primary` (preto), `.md-btn-whatsapp` (verde, sempre com ícone `fa-brands
  fa-whatsapp` antes do texto — ver qualquer uso existente como modelo).
- Formulário: `.md-input` (usado em todos os campos do simulador e do formulário de contato).
- Navegação: `.md-nav-link` (sublinhado animado via `::after`, para o menu horizontal desktop),
  `.md-mobile-nav-link` (item de lista para dropdowns/menus mobile — alvo de toque maior, sem
  sublinhado), `.md-divider`.
- Fontes por elemento: títulos usam `font-[family-name:var(--font-display)]` (Bricolage Grotesque)
  inline no `class=`, texto usa a fonte padrão (`font-sans` = Montserrat, já é o default do `body`).

## Fluxo para estilizar algo novo

1. Procure uma classe `md-*` existente que já resolva o padrão (seção, card, botão, heading).
2. Se não existir, componha com utilitário Tailwind direto na Blade (é o padrão dominante do
   projeto — a maioria do styling é utilitário inline, `md-*` é só para padrões repetidos 3+ vezes).
3. Só adicione uma classe nova a `murilo-detail-theme.css` (dentro de `@layer components`) se o
   padrão visual for reaproveitado em várias views — não crie `md-*` para uso único.
4. Nunca crie um novo arquivo `.css` nem `<style>` inline — ver `rules/stack-e-prioridades.md`.

## Padrão de partials (`@include` + array de dados)

Praticamente todo partial em `resources/views/partials/` é chamado assim:

```blade
@include('partials.algo', ['chave' => $valor, ...])
```

Muitos desses partials têm `@props([...])` no topo do arquivo — isso é resquício de um padrão de
componente Blade não concluído (ver `rules/legado.md` item 2). Na prática, como todo `@include`
sempre passa explicitamente as chaves necessárias, isso funciona, mas **não conte com os defaults
de `@props` sendo aplicados** — se uma chave não for passada no array do `@include`, o comportamento
depende de como a variável é usada na view (pode gerar warning de variável indefinida), não do
default declarado em `@props`. Ao criar um partial novo, siga o padrão real (`@include` + array
completo), e só use `@props` como documentação do "contrato" esperado, não como mecanismo funcional.

## Padrão de hooks JS (`data-*`, nunca `id` para múltiplas instâncias)

Todo elemento que precisa ser encontrado por JS usa um atributo `data-*` descritivo
(`data-quote-simulator`, `data-gallery-lightbox-trigger`, `data-faq-root`, etc.), não classes CSS
nem `id` (exceto quando o elemento é singular por natureza, como `id="conteudo-principal"` para o
skip link). Isso mantém CSS e JS desacoplados — pode reestilizar sem quebrar o JS. Siga esse padrão
em qualquer componente novo.

**Padrão de painel/modal com animação** (usado em 3 lugares hoje: `gallery-project-modal`,
`gallery-lightbox-modal`, e o menu mobile do header — `resources/js/mobile-menu.js` é a versão mais
simples/recente para copiar): classe `.is-open` num elemento raiz (`data-*` no container) liga a
transição no CSS (`app.css`, bloco com `opacity`/`transform` + `var(--motion-surface-duration)` e
`var(--motion-surface-ease)`); o JS alterna `hidden` (atributo + classe Tailwind) só **depois** da
animação de fechar terminar (`setTimeout` do tamanho da duração), pra não cortar a transição. Todo
painel assim também: trava scroll do body (`overflow-hidden`, checando se outro modal não está
aberto antes de destravar), fecha com Escape e devolve o foco ao elemento que abriu.

## Armadilhas

- Fontes carregadas via `<link>` com `media="print" onload="this.media='all'"` — é uma técnica
  deliberada para não bloquear o first paint. Não "simplifique" para um `<link rel="stylesheet">`
  comum, isso reintroduziria render-blocking.
- `body` começa com `opacity-0` e `transition-opacity` (fade-in controlado por
  `resources/js/app.js` → `initPageReveal()`). Se testar uma view isolada sem `app.js` carregado, a
  página parece "não renderizar" — é esperado, não é bug de CSS.
- `@source` em `app.css` lista os caminhos que o Tailwind v4 escaneia para saber quais classes
  gerar. Se criar Blade/JS fora de `resources/views/**` ou `resources/**/*.js`, as classes usadas
  lá não serão geradas no CSS final — mantenha novos arquivos dentro dessas pastas.

## Debug

- Classe `md-*` "não funciona" → confira se ela existe em `murilo-detail-theme.css` (erro de digitação
  no nome não gera erro, só não aplica estilo nenhum).
- Estilo não aparece após build → rode `npm run dev` (ou `build`) de novo; o Tailwind v4 gera CSS por
  escaneamento de `@source`, então uma classe usada pela primeira vez só aparece após rebuild.

## Validação

- Visual manual em light mode (não há dark mode implementado) em mobile e desktop.
- Confirme contraste (paleta já é alto-contraste por design — não reduza opacidade de texto sobre
  fundo claro abaixo do que já é usado em `--color-md-text-muted`).
