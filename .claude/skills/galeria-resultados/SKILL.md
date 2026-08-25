---
name: galeria-resultados
description: Como a galeria de antes/depois ("Resultados e transformações") é estruturada e como adicionar um novo projeto/veículo.
---

# Galeria de resultados — Murilo Detail

## Contexto

Seção "Resultados e transformações" da home (`#resultados`): galeria organizada por "pastas de
projeto" (um projeto = um veículo/cliente), cada uma abrindo um modal com fotos/vídeos de
antes-e-depois daquele carro. Depois, cada foto pode ser ampliada em um segundo modal (lightbox).
São dois modais empilháveis, cada um com seu próprio JS.

## Arquivos importantes

| Arquivo | Papel |
|---|---|
| `resources/views/landing.blade.php` | Define o array `$projetos` **inline, em `@php`**, dentro da seção `#resultados` (não vem de config nem de banco). |
| `resources/views/partials/gallery-project-folder.blade.php` | Card "pasta" (capa + nome do projeto) que abre o modal de projeto. |
| `resources/views/partials/gallery-project-modal.blade.php` | Modal com o conteúdo de todos os projetos (um bloco `data-gallery-project-content` por projeto, escondido/mostrado via JS). |
| `resources/views/partials/gallery-lightbox-trigger.blade.php` | Botão de imagem clicável que abre o lightbox de ampliação. |
| `resources/views/partials/gallery-lightbox-modal.blade.php` | Modal de imagem ampliada (compartilhado entre todos os triggers da página). |
| `resources/js/gallery-projects.js` | Controla abrir/fechar do modal de projeto (foco, animação, scroll lock, pausa vídeos ao fechar). |
| `resources/js/gallery-lightbox.js` | Controla abrir/fechar do modal de imagem ampliada. |
| `public/images/resultados/<projeto>/` | Onde as imagens/vídeos de cada projeto ficam fisicamente. |

## Fluxo

1. `landing.blade.php` define `$projetos` como array de:
   `['id', 'nome', 'cover', 'coverAlt', 'itens' => [...]]`.
2. Cada item de `itens` é um de três formatos:
   - **`combined: true`** — uma única imagem que já contém antes+depois lado a lado (o mais comum
     hoje). Campos: `image`, `title`.
   - **sem `combined`** (formato antigo, ainda suportado por `gallery-project-modal.blade.php`) —
     duas imagens separadas, `before`/`after`, renderizadas lado a lado com badges "Antes"/"Depois".
   - **`type: 'video'`** — vídeo MP4 com `poster`. Campos: `video`, `poster`, `title`.
3. `@foreach ($projetos as $projeto)` renderiza um card `gallery-project-folder` por projeto (grid
   na página) e, dentro do modal único (`gallery-project-modal`), um bloco de conteúdo por projeto
   (todos no DOM, escondidos via atributo `hidden` — não é lazy-load).
4. Clique no card → `gallery-projects.js` mostra o bloco do projeto certo e abre o modal.
5. Clique em uma foto dentro do modal de projeto → `gallery-lightbox.js` abre o modal de imagem
   ampliada por cima (os dois JS já se coordenam: `isProjectModalOpen()`/`isLightboxOpen()` evitam
   destravar o scroll do body cedo demais quando os dois modais estão empilhados).

## Regras

- Toda imagem usa `asset('images/resultados/...')`, nunca URL hardcoded.
- `alt`/`coverAlt`/`title` sempre descritivos (nome do carro + o que foi feito) — são usados
  diretamente como `alt` de `<img>` e em `aria-label`.
- Vídeo sempre com `poster` (evita layout shift e dá contexto antes do play) e `controls`,
  `playsinline`, `preload="metadata"` — não remover esses atributos.

## Dependências

- `gallery-lightbox-trigger.blade.php` é reaproveitado tanto pela galeria de projetos quanto por
  qualquer outro lugar que precise de "clique para ampliar" no futuro — é genérico por design
  (`src`, `alt`, `caption` como props).
- Os dois módulos JS (`gallery-projects.js`, `gallery-lightbox.js`) fazem `querySelector` uma vez no
  load da página — se os modais forem renderizados dinamicamente depois (não é o caso hoje), os
  listeners não seriam anexados.

## Padrões para adicionar um novo projeto/veículo

1. Colocar as imagens/vídeos em `public/images/resultados/<slug-do-projeto>/`.
2. Adicionar um item ao array `$projetos` em `landing.blade.php`, seguindo a forma de um existente
   (`chevette`, `renegade` ou `onix` — `onix` é o exemplo mais completo, mistura `combined` e `video`).
3. `id` deve ser único entre os projetos (é usado para casar `data-project-id` do card com o bloco
   de conteúdo no modal).
4. Vídeos: preferir formato MP4 leve (o projeto não faz transcodificação automática — o arquivo
   subido é o arquivo servido).

## Armadilhas

- O array `$projetos` está **inline na view**, não em `config/`. Isso é uma inconsistência real com
  o restante do projeto (que centraliza dados de conteúdo em `config/*.php`) — mas é o padrão atual,
  não corrija/mova para `config/` sem que a tarefa peça isso explicitamente (ver `rules/legado.md`
  sobre não refatorar sem necessidade).
- Todos os blocos de conteúdo de todos os projetos são renderizados no HTML da home de uma vez só
  (só escondidos via `hidden`), incluindo tags `<video>`. Cada vídeo novo aumenta o peso da página
  inicial mesmo que o usuário nunca abra aquele projeto — considere isso ao adicionar muitos vídeos
  (impacto direto em performance/CWV, prioridade #3 do projeto).
- Formato antigo `before`/`after` (sem `combined`) só é usado se você optar por ele — hoje nenhum
  projeto real usa esse formato, todos usam `combined: true`. Confirme com o usuário qual faz mais
  sentido para o material novo antes de escolher.

## Debug

- Modal de projeto abre vazio/errado → confira se `data-project-id` do card bate exatamente com
  `data-project-id` do bloco de conteúdo correspondente no modal (são strings, case-sensitive).
- Vídeo não pausa ao fechar o modal → é tratado em `gallery-projects.js` (`hideModal()` chama
  `video.pause()` e reseta `currentTime`) — se um vídeo novo não para, confirme que ele está dentro
  de `modal.querySelectorAll('video')`, ou seja, dentro do modal de projeto (não fora dele).

## Validação

- Abrir cada card de projeto, confirmar que mostra os itens certos.
- Testar teclado: `Escape` fecha o modal (projeto e lightbox), foco retorna ao elemento que abriu.
- Testar mobile: grid deve ir para 1 coluna em telas pequenas (`grid-cols-1 sm:grid-cols-2
  lg:grid-cols-3` em `landing.blade.php`).
