# Regra global — Stack e prioridades

Fonte primária: `.cursorrules` (raiz do projeto). Esta regra apenas confirma o que o código
realmente segue e sinaliza os pontos onde a prática diverge do texto original.

## Prioridades (ordem fixa, confirmada pelo código)

1. Conversão via WhatsApp
2. SEO local (Curitiba / Novo Mundo)
3. Performance (Core Web Vitals)
4. Manutenibilidade

Ao decidir entre duas abordagens igualmente válidas, prefira a que favorece o item de maior
prioridade nesta lista. Não sacrifique 1–3 por elegância de código.

## Stack obrigatória

- Backend: Laravel 13, PHP 8.3, Blade.
- Frontend: Tailwind CSS 4 (via `@tailwindcss/vite`), JS vanilla em módulos ES (`resources/js/*.js`
  importados por `app.js`), Alpine **não está instalado** — apesar de `.cursor/rules/frontend.mdc`
  citar Alpine como opção, o projeto não o usa; não introduzir sem necessidade real.
- Build: Vite (`vite.config.js`), `npm run dev` / `npm run build`.
- Única dependência JS de terceiros em runtime: `aos` (scroll reveal) e `axios` (carregado via
  `bootstrap.js`, mas não usado ativamente nas features atuais — confirmar antes de remover).

## Proibições confirmadas

- Não introduzir um framework de frontend (React/Vue/SPA). Não existe em nenhum lugar do projeto.
- Não usar bibliotecas de carrossel/slider prontas nem reintroduzir carrossel algum sem necessidade
  clara — havia uma implementação própria (`resources/js/carousel.js`) que era código morto (nada a
  usava) e foi removida em 2026-08-25 (ver `rules/legado.md`).
- Não adicionar dependências (composer ou npm) sem ganho mensurável em SEO, performance ou
  conversão. O projeto é deliberadamente enxuto.
- FAQ deve continuar usando `<details>`/`<summary>` nativo — é assim em `resources/views/partials/faq-section.blade.php`
  e em `resources/css/app.css` (`[data-servico-inclui]`); não reimplementar com JS.

## Sobre a regra "proibido CSS puro" do `.cursorrules`

`.cursorrules` diz "PROIBIDO: CSS 'puro' (arquivos .css custom)". **Isso está desatualizado em
relação ao código real**: o projeto mantém `resources/css/murilo-detail-theme.css`, um arquivo CSS
customizado com `@theme` (tokens Tailwind v4) e `@layer components` (as classes `md-*`) — é a base
do design system e é importado por `resources/css/app.css`. Isso não é "CSS solto" ad hoc, é
infraestrutura deliberada.

**Como aplicar esta regra na prática**: não crie novos arquivos `.css` soltos nem `<style>` inline
em Blade. Estenda `murilo-detail-theme.css` (nova classe `md-*` ou novo token `--color-md-*`) e
utilize Tailwind utilitário no restante. Ver `skills/design-system-blade/SKILL.md`.

## Sobre "Blade obrigatório, sem lógica de negócio na view"

Confirmado no código: views usam bastante `@php`, mas para *formatação/preparação de dados de
apresentação* (montar arrays de galeria, montar mensagens de WhatsApp), não regra de negócio real
(não há cálculo de preço condicional, não há decisão de permissão). Ao adicionar lógica nova a uma
view, pergunte: "isso é dado ou é decisão de negócio?" — decisão de negócio vai para um Controller
ou helper em `app/helpers.php`, nunca fica só na Blade.
