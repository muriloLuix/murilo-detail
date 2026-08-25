# Regra global — Segurança

Escopo de risco real do projeto: é um site público sem login, sem dados de pagamento, sem upload de
arquivo de usuário. Os pontos sensíveis reais são poucos e específicos — liste-os, não trate isso
como um checklist genérico de OWASP.

## Segredos e variáveis de ambiente

- Nunca commitar `.env` (já coberto por `.gitignore`) nem colocar valores reais de
  `GOOGLE_PLACES_API_KEY` em código, config versionado ou neste `.claude/`.
- `GOOGLE_PLACES_API_KEY` só pode ser usada **server-side** (dentro de `GoogleReviewsService`).
  `.env.example` já documenta isso ("nunca exponha ... no frontend") — não crie uma rota ou
  endpoint que devolva a key para o JS.
- Se encontrar uma credencial real exposta durante uma tarefa, **apenas sinalize** ao usuário — não
  a remova/rotacione silenciosamente nem a copie para outro arquivo.

## Formulário de contato (`ContatoController`)

- Validação é feita inline com `$request->validate([...])` no controller (não há FormRequest — ver
  `rules/legado.md`). Ao adicionar campos, siga o mesmo padrão já existente em vez de introduzir
  FormRequest isoladamente sem necessidade real.
- `Log::info('Contato recebido (site)', $data + ['ip' => $request->ip()])` grava a mensagem e o IP
  no log a cada envio. Isso é intencional (é o único "armazenamento" do contato hoje, citado como
  tal na política de privacidade). Não adicione campos sensíveis extras (ex.: dados de cartão,
  documentos) a esse log sem necessidade.
- Envio de e-mail é best-effort (`try/catch` engolindo falha, só loga `Log::warning`) — isso é
  proposital, para o formulário nunca quebrar por causa de SMTP mal configurado. Não torne o erro de
  e-mail fatal para a resposta HTTP.

## CSRF e sessão

- Formulário de contato usa `@csrf` (padrão Laravel) — mantenha em qualquer form novo que faça POST.
- `SESSION_ENCRYPT=false` no `.env.example` é o padrão do scaffold; não é uma decisão específica do
  projeto documentada — não assumir que deve continuar assim em produção sem confirmar com o usuário.

## Rotas e superfícies expostas

- `/api/google-reviews` é a única rota que expõe um endpoint "de API". Ela já limita cache
  (`Cache-Control: public, s-maxage=...`) para não sobrecarregar a API do Google Places a cada
  requisição — não remova esse cache ao alterar o controller.
- `RobotsController` já bloqueia `/api/` no `robots.txt` (`Disallow: /api/`). Se novas rotas
  `/api/*` forem criadas, essa regra já cobre — mas confirme que continua fazendo sentido.
- Não há rate limiting customizado em nenhuma rota (usa o padrão do Laravel, se algum). Se o
  formulário de contato ou o simulador virarem alvo de abuso, isso é uma lacuna real a considerar,
  não algo já resolvido.

## Dados pessoais coletados

O único dado pessoal armazenado pelo sistema hoje é o que passa pelo formulário de contato (nome,
telefone, e-mail opcional, mensagem) — vai para o log e, se `mail.from.address` estiver configurado,
por e-mail. Não existe banco de dados de clientes. Ao considerar qualquer feature nova que colete
dado pessoal, verifique se isso precisa ser refletido em `politicas.blade.php` (seção 12 —
Privacidade) — não deixe o código divergir da política pública já publicada.
