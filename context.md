# Contexto do Projeto — Murilo Detail

## 1) O que é o projeto
**Murilo Detail** é um site (landing page) com base em **Laravel + Blade + Tailwind CSS** para divulgar e vender serviços de **estética automotiva residencial** (atendimento em casa) em **Curitiba e região**. Além da landing, o projeto deve estar pronto para um “sistema simples” evolutivo (ex: formulário de contato, cadastro/gestão básica de conteúdo no futuro), sem virar um app pesado.

O produto principal não é “um site bonito”; é um funil direto que transforma visitas orgânicas (SEO local) e visitas de indicação em **conversas no WhatsApp** e **agendamentos**.

## 2) Objetivo principal (conversão via WhatsApp)
O objetivo número 1 do site é **converter**:
- Visitante → clique no WhatsApp (CTA)
- Clique → conversa com mensagem contextualizada (serviço, bairro, tipo de carro)
- Conversa → orçamento/agendamento

Toda decisão de UI, copy e estrutura deve responder a: “isso aumenta a chance do visitante chamar no WhatsApp agora?”

## 3) Público-alvo
- Pessoas em **Curitiba e região** que:
  - Querem manter o carro limpo e conservado
  - Valorizam praticidade (atendimento em casa)
  - Procuram custo-benefício e capricho (não luxo/premium extremo, nem serviço amador)
- Perfil típico:
  - Donos de carro do dia a dia
  - Pessoas que usam o carro com família/trabalho e percebem sujeira/cheiro/bactérias como problema real
  - Quem procura “lavagem detalhada” e “polimento” mas quer clareza de preço e do que está incluso

## 4) Estrutura da landing page (componentes obrigatórios)
A landing deve ser construída em seções claras, com headings corretos e CTAs estratégicos:

1) **Hero (acima da dobra)**
   - H1 único com foco local (Curitiba)
   - Uma frase direta do que é: estética automotiva em casa
   - Benefícios objetivos: conservação, higiene, praticidade
   - CTA principal WhatsApp (“Orçar no WhatsApp”)
   - Microcopy: tempo de resposta / atendimento direto

2) **Serviços**
   - Lista/grades com:
     - Nome do serviço
     - O que está incluso (em bullets)
     - Para quem é (ex: “carro do dia a dia”, “pós-viagem”, “carro de família”)
   - Serviços citados no negócio (base):
     - Pré-lavagem
     - Lavagem com lavadora de alta pressão
     - Aplicação de cera
     - Higienização com produtos antibacterianos

3) **Preços**
   - Tabela simples com planos/faixas
   - Sempre dizer “o que está incluso”
   - CTA após a tabela para orçar e agendar

4) **Prova social**
   - Depoimentos curtos e específicos
   - Preferir contexto local (Curitiba/bairro) e qual serviço foi feito

5) **Galeria (antes/depois)**
   - Grid responsivo (sem carrossel pesado)
   - Cada item com descrição do serviço e resultado
   - Imagens reais e otimizadas (peso controlado)

6) **Sobre o profissional**
   - Reforçar:
     - atendimento direto com o cliente
     - cuidado nos detalhes
     - serviço feito em casa (o diferencial central)

7) **CTA WhatsApp fixo**
   - Sempre visível, acessível, sem atrapalhar navegação
   - Link com mensagem pré-preenchida

8) **FAQ**
   - Responder objeções que travam a conversão:
     - Quanto tempo demora?
     - O que está incluso em cada serviço?
     - Atende quais bairros/regiões?
     - Precisa de água/energia no local?
     - Formas de pagamento?
     - Como funciona o agendamento?

## 5) Estratégia de SEO (foco local)
O site deve ser construído para ranquear em buscas locais e de intenção comercial. Regras práticas:

- **SEO local acima de tudo**: deixar claro “Curitiba e região”, atendimento em casa e serviços específicos.
- **Sem keyword stuffing**: usar termos de forma natural em headings e copy.
- **Páginas/Seções com intenção**:
  - Se for apenas 1 landing, as seções precisam ter textos curtos porém informativos.
  - Se houver páginas dedicadas no futuro, cada uma deve ter title/description próprios e conteúdo focado (ex: “Higienização automotiva em Curitiba”).

Palavras-chave e variações (usar com naturalidade):
- “estética automotiva Curitiba”
- “lavagem detalhada Curitiba”
- “polimento automotivo Curitiba”
- “higienização automotiva Curitiba”
- “lavagem automotiva em casa Curitiba”
- “detalhamento automotivo Curitiba”

Requisitos técnicos obrigatórios:
- HTML semântico e headings corretos (1 H1).
- Meta tags completas: title, description, canonical, robots.
- Open Graph e Twitter Card.
- Imagens com alt específico + width/height + lazy-loading fora da dobra.
- JSON-LD schema.org `LocalBusiness` com área atendida (Curitiba e região) e lista de serviços.
- Preparar suporte a sitemap (rotas públicas) e robots.txt.

## 6) Estratégia de conversão
Conversão aqui significa **WhatsApp**. O site deve reduzir dúvidas e dar motivo para clicar.

Regras de CTA:
- O CTA principal deve aparecer:
  - no Hero (acima da dobra)
  - após preços
  - após prova social/galeria
  - como botão fixo
- Texto de CTA deve ser específico:
  - “Orçar no WhatsApp”
  - “Agendar atendimento em casa”
  - “Tirar dúvidas no WhatsApp”
- Mensagem pré-preenchida deve pedir o mínimo necessário para orçamento:
  - serviço desejado
  - bairro/cidade
  - tipo/modelo do carro

Prova social:
- Depoimentos curtos e críveis, sem exageros.
- Sempre que possível, citar o resultado (“tirou cheiro”, “ficou sem marcas”, “carro mais conservado”) sem prometer milagres.

Imagens reais:
- Antes/depois e detalhes de acabamento são gatilhos de conversão.
- Preferir poucas imagens bem escolhidas e otimizadas a muitas imagens pesadas.

## 7) Diretrizes de escrita (copy)
Tom e estilo:
- Linguagem direta e clara.
- Sem exagero e sem promessas irreais.
- Proibido:
  - “o melhor de Curitiba” sem prova
  - “qualidade e excelência” como frase vazia
  - “resultado garantido” se não houver base/condições explícitas

O que escrever:
- O que está incluso (passo a passo em bullets quando necessário)
- O que o cliente ganha (higiene, conservação, praticidade)
- Como funciona o atendimento em casa (logística simples, o que precisa no local)

## 8) Diferenciais do negócio (o que precisa ficar explícito)
Este projeto vende diferenciais específicos, não “branding genérico”:
- **Atendimento personalizado**: conversa direta com o profissional, sem repasse.
- **Cuidado nos detalhes**: processos claros (pré-lavagem, alta pressão, cera, higienização antibacteriana).
- **Serviço feito em casa**: o cliente não perde tempo indo até uma estética; isso é o argumento central.
- **Custo-benefício**: posicionamento intermediário (caprichado e profissional, sem preço de “estética premium”).

## Diretrizes finais (para qualquer implementação)
- Mobile-first sempre.
- Tailwind sempre (sem CSS custom).
- JS mínimo (sem overengineering).
- Performance e CWV como critério de aceite (LCP/CLS/INP).
- Tudo que impacta SEO e conversão deve ser explícito no HTML (não depender de JS).
