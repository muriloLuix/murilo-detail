# SEO — Murilo Detail

Documentação da estrutura de SEO local implementada no projeto Laravel + Blade.

## Diagnóstico do projeto

| Item | Valor |
|------|--------|
| Framework | Laravel 13 |
| Views | Blade |
| CSS | Tailwind CSS 4 (Vite) |
| JS | Vite + Alpine mínimo (AOS, FAQ, galeria) |
| Layout / `<head>` | `resources/views/layouts/site.blade.php` |
| Rotas | `routes/web.php` |
| Config da empresa | `config/business.php` |
| Conteúdo das páginas de serviço | `config/seo-services.php` |
| Domínio atual (`.env`) | `APP_URL=http://localhost` (definir domínio real em produção) |

## Palavras-chave principais

- Murilo Detail
- estética automotiva Curitiba
- estética automotiva Novo Mundo / no Novo Mundo Curitiba
- lavagem detalhada Curitiba
- higienização automotiva / interna Curitiba
- proteção de pintura automotiva Curitiba
- aplicação de cera automotiva Curitiba
- estética automotiva a domicílio Curitiba
- limpeza detalhada de motor Curitiba

## Títulos e descrições

### Página inicial (`/`)

- **Title:** Murilo Detail | Estética Automotiva no Novo Mundo, Curitiba
- **Description:** Estética automotiva no Novo Mundo, Curitiba, com lavagem detalhada, higienização interna e proteção de pintura. Agende seu atendimento com a Murilo Detail.

### Pacotes (`/servicos`)

- **Title:** Serviços de estética automotiva e lavagem detalhada em Curitiba | Murilo Detail
- **Description:** Pacotes de estética automotiva em Curitiba: Pacote Essencial, Pacote Completo e Pacote Premium…

### Páginas de serviço

| URL | Title |
|-----|--------|
| `/servicos/lavagem-detalhada-curitiba` | Lavagem Detalhada em Curitiba \| Murilo Detail |
| `/servicos/higienizacao-interna-curitiba` | Higienização Interna Automotiva em Curitiba \| Murilo Detail |
| `/servicos/protecao-pintura-automotiva-curitiba` | Proteção de Pintura Automotiva em Curitiba \| Murilo Detail |
| `/servicos/limpeza-motor-curitiba` | Limpeza Detalhada de Motor em Curitiba \| Murilo Detail |

Meta descriptions estão em `config/seo-services.php`.

### Outras páginas

- Sobre, Contato e Políticas mantêm titles/descriptions próprios nas views Blade.

## Dados estruturados (JSON-LD)

| Página | Schema |
|--------|--------|
| Home | `AutoWash` + `WebSite` + `FAQPage` |
| Serviço | `Service` + `BreadcrumbList` + `FAQPage` |

Regras:

- Sem `address` sem endereço real
- Sem `sameAs` sem Instagram / Google Business reais
- Sem `AggregateRating` / `Review` inventados
- JSON-LD da home **não** é repetido em todas as páginas

Validação: [Rich Results Test](https://search.google.com/test/rich-results) ou Schema Markup Validator.

## Imagens

| Uso | Arquivo atual |
|-----|----------------|
| OG / capa | `public/images/hero/heroSection.png` |
| Logo | `public/murilo-detail-logo-header.png` |
| Pacotes | `public/images/servicos/*.png` |
| Galeria | `public/images/resultados/**` |

**Não foram renomeados em massa** para não quebrar referências. Alts foram melhorados nas views. Conversão WebP/AVIF é recomendação futura (ferramenta de imagem + atualizar paths).

## Variáveis de ambiente

Definir no `.env` (ver `.env.example`):

```env
APP_URL=https://SEU-DOMINIO.com.br
APP_NAME="Murilo Detail"

PUBLIC_BUSINESS_ADDRESS=
PUBLIC_BUSINESS_POSTAL_CODE=
PUBLIC_BUSINESS_EMAIL=
PUBLIC_INSTAGRAM_URL=
PUBLIC_GOOGLE_BUSINESS_URL=

GOOGLE_PLACES_API_KEY=
GOOGLE_PLACE_ID=
GOOGLE_MAPS_REVIEWS_URL=
```

**Importante:** não publicar placeholders no HTML. Campos vazios são omitidos do schema e da UI.

## Como alterar telefone e WhatsApp

Edite `config/business.php`:

- `phone_display`
- `phone_international`
- `whatsapp_number`
- `whatsapp_default_message`

Helper: `wa_url()` / `wa_base()` em `app/helpers.php`.

## Sitemap e robots

- Dinâmicos: `GET /sitemap.xml` (`SitemapController`)
- `GET /robots.txt` (`RobotsController`)
- Após mudar `APP_URL`, limpe cache de config: `php artisan config:clear`

## Google Search Console

1. Configurar `APP_URL` com HTTPS e domínio canônico
2. Verificar propriedade (DNS ou meta/arquivo)
3. Enviar sitemap: `https://SEU-DOMINIO.com.br/sitemap.xml`
4. Solicitar indexação da home e das páginas de serviço
5. Validar JSON-LD no Rich Results Test
6. Testar preview de compartilhamento (WhatsApp / Facebook Sharing Debugger)

## Checklist

```text
[ ] Configurar domínio real (APP_URL)
[ ] Configurar endereço real, caso seja exibido
[ ] Configurar CEP real
[ ] Configurar Instagram (PUBLIC_INSTAGRAM_URL)
[ ] Configurar Perfil da Empresa no Google
[ ] Verificar propriedade no Google Search Console
[ ] Enviar sitemap.xml
[ ] Solicitar indexação da página inicial
[ ] Validar dados estruturados
[ ] Validar compartilhamento no WhatsApp
[ ] Testar desempenho mobile
[ ] Inserir / conectar avaliações reais (GOOGLE_PLACE_ID + API key)
[ ] Converter imagens pesadas para WebP/AVIF
[ ] Configurar HTTPS e redirecionamento www/non-www no provedor de hospedagem
```

## Campos pendentes (não inventados)

- Endereço completo e CEP
- Instagram
- URL do Perfil da Empresa no Google
- Domínio de produção
- Formas de pagamento detalhadas (FAQ responde de forma neutra)
- Horário de funcionamento fixo

## Recomendações futuras

- Otimizar peso das imagens da galeria (WebP + thumbnails)
- Conteúdo com fotos/depoimentos reais por serviço
- Páginas de bairro **somente** com conteúdo real (evitar doorway pages)
- Monitorar Core Web Vitals após deploy
- Self-host de fontes ou subset para reduzir dependência do Google Fonts

## Arquivos principais

**Criados**

- `config/seo-services.php`
- `resources/views/servicos/show.blade.php`
- `resources/views/partials/jsonld-home.blade.php`
- `resources/views/partials/jsonld-service.blade.php`
- `resources/views/partials/breadcrumb.blade.php`
- `resources/views/partials/faq-section.blade.php`
- `resources/views/partials/whatsapp-cta.blade.php`
- `resources/views/partials/service-links.blade.php`
- `resources/views/errors/404.blade.php`
- `public/site.webmanifest`
- `tests/Feature/SeoPagesTest.php`
- `SEO.md`

**Modificados (principais)**

- `config/business.php`, `config/pricing.php`, `.env.example`
- `routes/web.php`, controllers de serviços/sitemap
- `resources/views/layouts/site.blade.php`, `landing.blade.php`
- Header, footer, reviews, pricing section
