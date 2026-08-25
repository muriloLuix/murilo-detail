---
name: google-reviews
description: Integração com Google Places para avaliações reais, cache e fallback — a única integração externa dinâmica do projeto.
---

# Avaliações do Google — Murilo Detail

## Contexto

Única integração com API externa dinâmica do projeto (o resto do site é estático/config). Busca
avaliações reais via Google Places API, com cache agressivo e fallback local — desenhado para nunca
mostrar dado inventado e nunca deixar a seção quebrada se a API falhar ou não estiver configurada.

## Arquivos importantes

| Arquivo | Papel |
|---|---|
| `app/Services/GoogleReviewsService.php` | Toda a lógica: busca na API, cache, fallback. |
| `app/Http/Controllers/GoogleReviewsController.php` | Endpoint `GET /api/google-reviews`, expõe o resultado do service como JSON com header de cache HTTP. |
| `resources/views/partials/google-reviews.blade.php` | Decide, no server, se mostra a seção "ao vivo" (fetch client-side) ou o estado "sem configuração ainda". |
| `resources/js/google-reviews.js` | Faz o fetch em `/api/google-reviews`, renderiza cards de avaliação ou aciona fallback visual. |
| `storage/app/reviews-fallback.json` | Fallback estático usado se a API falhar ou não estiver configurada mas `google_maps_url` existir. |
| `config/business.php` | `google_places_api_key`, `google_place_id`, `google_maps_url`, `google_reviews_cache_seconds` (default 21600s = 6h). |

## Fluxo

1. **Decisão server-side** (`google-reviews.blade.php`): se `google_places_api_key` **e**
   `google_place_id` estiverem preenchidos, OU se houver `google_maps_url`, a seção renderiza os
   containers vazios com `data-google-reviews data-endpoint="..." data-maps-url="..."` e o JS faz
   fetch. Caso contrário, renderiza um estado estático "em breve" com CTA de WhatsApp — **nunca**
   inventa avaliação para preencher a seção.
2. **Fetch client-side** (`google-reviews.js`): `fetch('/api/google-reviews')` → renderiza
   estrelas/nome/texto por `createReviewCard()` (DOM criado via `document.createElement`, **não**
   `innerHTML` com dado da API — proteção contra XSS caso um texto de review contenha HTML).
3. **Backend** (`GoogleReviewsController` → `GoogleReviewsService::getReviews()`):
   - `Cache::remember('google_reviews_payload', $cacheSeconds, ...)` — uma única chave de cache
     global (não por usuário/sessão).
   - Dentro do cache: tenta `fetchFromPlacesApi()`. Se a API não tiver key/place_id configurados,
     ou a chamada falhar/retornar status diferente de `OK`, cai em `loadFallback()`.
   - `loadFallback()` lê `storage/app/reviews-fallback.json` — se o arquivo não existir/for
     inválido, retorna uma estrutura vazia (`reviews: []`, `rating: null`) sem quebrar a resposta.
4. Resposta HTTP do controller já vem com `Cache-Control: public, s-maxage=<segundos>,
   stale-while-revalidate=86400` — há cache em duas camadas (Laravel `Cache::remember` +
   HTTP cache do navegador/CDN).

## Regras

- `GOOGLE_PLACES_API_KEY` é **server-only** — nunca deve aparecer em JS, HTML ou resposta JSON (o
  controller só devolve o payload já processado do service, nunca a key). Ver `rules/seguranca.md`.
- Nunca escreva um valor de exemplo/fictício em `storage/app/reviews-fallback.json` "para testar" e
  deixe commitado — hoje ele está vazio de propósito (`rating: null`, `reviews: []`).
- Máximo de 6 reviews exibidas (`array_slice($result['reviews'] ?? [], 0, 6)` no service,
  `reviews.slice(0, 6)` de novo no JS como segunda garantia) — a API do Google já limita a 5 por
  padrão, o `slice` é defensivo.

## Dependências

- `business('google_reviews_cache_seconds')` controla tanto o TTL do `Cache::remember` quanto o
  `s-maxage` do header HTTP (mesma variável, dois usos) — mudar o nome/local dessa config exige
  atualizar os dois lugares (`GoogleReviewsController` e `GoogleReviewsService`).
- Se `GOOGLE_MAPS_REVIEWS_URL` não estiver setado, cai para `PUBLIC_GOOGLE_BUSINESS_URL`
  (`config/business.php` → `google_maps_url`) — dois env vars possíveis para a mesma finalidade,
  intencional (permite um link de "ver no Maps" mais específico).

## Padrões para implementar alterações

- Mudar o número de reviews exibidas → alterar os dois `slice`/`array_slice` (PHP e JS) juntos.
- Mudar o tempo de cache → alterar só `GOOGLE_REVIEWS_CACHE_SECONDS` no `.env` (não precisa tocar
  código, já é lido via `config('business.google_reviews_cache_seconds')`).
- Adicionar um campo novo de review (ex.: link direto para a review) → adicionar em
  `fetchFromPlacesApi()` (mapeamento do array `$reviews[]`), em `loadFallback()`/no formato do JSON
  de fallback, e em `createReviewCard()` no JS — os três precisam ficar em sincronia de formato.

## Cadastro manual de avaliação real (sem API configurada)

Caminho usado quando o negócio tem avaliação(ões) reais mas ainda não configurou
`GOOGLE_PLACES_API_KEY`/`GOOGLE_PLACE_ID` (integração automática — ver seção "Fluxo" acima).

1. **`business('google_maps_url')` precisa estar preenchido** (`PUBLIC_GOOGLE_BUSINESS_URL` ou
   `GOOGLE_MAPS_REVIEWS_URL` no `.env`) — sem isso, `$showLiveReviews` em
   `partials/google-reviews.blade.php` é `false` e a seção nem tenta buscar dados, ficando presa no
   estado estático "em breve". O link tem que ser o **público** do Google Maps (compartilhável,
   `maps.app.goo.gl/...` ou `google.com/maps/place/...`), nunca um link de
   `business.google.com/n/...` (esse é o painel administrativo, exige login — nunca publicar).
2. Preencha `storage/app/reviews-fallback.json` com os dados reais: `rating` (média), `reviewCount`,
   `googleMapsUrl` (pode repetir o mesmo link do `.env`) e `reviews[]` com `author`, `rating`, `text`,
   `relativeDate` (texto livre tipo "há 4 semanas" — não é preciso calcular data exata).
   `authorPhoto`/`publishedAt` podem ficar `""`, não são obrigatórios para renderizar.
3. **`storage/app/.gitignore` ignora `storage/app/*` por padrão** — sem uma exceção
   `!reviews-fallback.json` nesse `.gitignore`, o arquivo nunca vai para o git e um deploy novo
   (`git clone` + `composer install`) não vai ter a avaliação. Essa exceção já foi adicionada; se o
   arquivo voltar a não aparecer em produção, confira isso primeiro.
4. `php artisan cache:clear` depois de editar o JSON — `GoogleReviewsService` cacheia o payload
   inteiro (`Cache::remember('google_reviews_payload', ...)`), então uma edição no arquivo não
   aparece até o cache expirar ou ser limpo manualmente.

## Armadilhas

- Cache de 6 horas por padrão significa que testar uma mudança na API do Google **não aparece
  imediatamente** — rode `php artisan cache:clear` (ou `Cache::forget('google_reviews_payload')`)
  ao testar, senão vai continuar vendo o payload antigo cacheado.
- Se `google_places_api_key`/`google_place_id` estiverem preenchidos mas errados, o comportamento é
  o mesmo de "não configurado" (cai em `loadFallback()` silenciosamente, só loga `Log::warning` para
  status inesperado, ou nada se a exceção for de rede) — não é uma falha visível ao usuário, só ao
  olhar `storage/logs/laravel.log`.
- `$hasGoogleConfig` na Blade não garante que a API vai funcionar, só que **tentará** — a seção pode
  cair no fallback mesmo com config presente, se a key for inválida.

## Debug

1. Confirme se a seção decidiu mostrar "ao vivo" ou "em breve" — veja se `data-google-reviews` está
   presente no HTML renderizado.
2. Se "ao vivo": abra `/api/google-reviews` diretamente no navegador para ver o JSON cru.
3. Se `"source": "fallback"` no JSON: a API não respondeu `OK` ou não está configurada — confira
   `storage/logs/laravel.log` por `'Google Places status inesperado'` ou `'Falha ao buscar avaliações Google Places'`.
4. Se `"source": "google"` mas sem `reviews`: a API respondeu, mas sem reviews para o `place_id`
   configurado — confirme o `GOOGLE_PLACE_ID` no Google Business Profile.

## Validação

- Testar os três estados manualmente: (a) sem `google_places_api_key`/`google_place_id`/`google_maps_url`
  → estado "em breve"; (b) com `google_maps_url` mas sem API key → fallback com link para o Maps;
  (c) com API key + place_id válidos → cards reais.
- Confirmar que nenhum HTML de review é inserido via `innerHTML` (checar `createReviewCard()` em
  `google-reviews.js` continua usando `textContent`/`createElement`).
