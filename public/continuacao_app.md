# FusionCore Guest App — Implementação Completa e Evolução

## OBJETIVO GERAL
Desenvolver e evoluir o **FusionCore Guest App** como um **portal do hóspede (PWA)** altamente performático, mobile-first, integrado ao **PMS** e ao **CRM/SAAS**, com foco em:

- Experiência do hóspede durante a estadia
- Comunicação direta com a recepção
- Consumo, upsell e serviços
- Coleta estruturada de dados comportamentais
- Alimentação automática do CRM para ações de marketing e pós-venda

O Guest App **não é apenas informativo**. Ele é um **canal ativo de dados, vendas e relacionamento**.

---

## SUBDOMÍNIO
O Guest App deve operar isoladamente em:

guest.fusioncore.com.br

shell
Copiar código

### DNS (exemplo)
Tipo: A
Host: guest
Destino: IP_DO_SERVIDOR

yaml
Copiar código

---

## STACK DEFINIDA (MANTER)
- PHP (API)
- MySQL (Banco PMS)
- Tailwind CSS
- PWA (Web App)
- Auth por Reservation ID + Sobrenome

⚠️ **Não migrar stack neste momento. Evoluir incrementalmente.**

---

## ESTRUTURA ATUAL (VALIDADA)
public/
├─ index.php # SPA (Guest App)
├─ api.php # Backend API
├─ styles.css
config/
└─ database.php
src/
└─ input.css

yaml
Copiar código

---

## FASE 1 — TELAS OBRIGATÓRIAS (WIRE FRAME DESCRITIVO)

### 1. LOGIN
- Campo: Reservation ID
- Campo: Sobrenome
- Botão: Entrar
- Loader visual
- Mensagem clara de erro
- Após login bem-sucedido → evento `guest_login`

---

### 2. HOME (DASHBOARD DO HÓSPEDE)
Blocos (ordem obrigatória):
1. Saudação personalizada
2. Datas de check-in / check-out
3. Saldo atual da conta
4. Ações rápidas:
   - Ver Conta
   - Pedir Serviço
   - Chat com Recepção
   - Passeios
   - Clube de Descontos

Evento ao abrir: `guest_app_open`

---

### 3. CONTA / CONSUMOS
- Lista detalhada:
  - Produtos
  - Serviços
  - Passeios
- Total acumulado
- Status de pagamento
- Histórico cronológico

Evento: `guest_view_account`

---

### 4. SERVIÇOS
- Room Service
- Limpeza
- Manutenção
- Outros serviços (dinâmicos)
- Status do pedido: aberto / em andamento / concluído

Evento: `guest_service_requested`

---

### 5. CHAT COM RECEPÇÃO
- Interface estilo WhatsApp
- Histórico persistente
- Identificação do atendente
- Status do atendimento

Eventos:
- `guest_chat_message`
- `guest_chat_opened`

---

### 6. PASSEIOS & EXPERIÊNCIAS
- Cards com imagem
- Descrição
- Valor
- CTA: “Tenho interesse”

Evento: `guest_interest_tour`

---

### 7. CLUBE DE DESCONTOS / PARCEIROS
- Lista de parceiros
- Categoria
- Benefício
- Localização
- CTA: “Quero usar”

Evento: `guest_interest_partner`

---

### 8. OUTRAS FILIAIS
- Lista de hotéis da rede
- Cidade
- Fotos
- CTA: “Conhecer”

Evento: `guest_view_other_hotel`

---

## FASE 2 — CONTRATOS DE API (OBRIGATÓRIO)

### PADRÃO DE RESPOSTA
json
{
  "success": true,
  "data": {},
  "error": null
}
ENDPOINTS EXISTENTES
POST /api.php?action=login

GET /api.php?action=reservation

GET /api.php?action=account

GET /api.php?action=services

POST /api.php?action=place_request

GET /api.php?action=requests

GET /api.php?action=chat_messages

POST /api.php?action=send_chat_message

ENDPOINTS NOVOS
http
Copiar código
GET  /api.php?action=partners
GET  /api.php?action=tours
GET  /api.php?action=hotels
POST /api.php?action=event
POST /api.php?action=rating
ENDPOINT DE EVENTOS (CRM / SAAS)
http
Copiar código
POST /api.php?action=event
Payload:

json
Copiar código
{
  "event": "guest_service_requested",
  "reservation_id": 123,
  "hotel_id": 5,
  "metadata": {
    "service": "room_service"
  }
}
Eventos devem ser persistidos em:

sdm_events ou

nova tabela guest_events

FASE 3 — EVENTOS OBRIGATÓRIOS (CRM / SAAS)
Todos os eventos abaixo devem ser registrados:

guest_login

guest_app_open

guest_view_account

guest_service_requested

guest_chat_message

guest_interest_tour

guest_interest_partner

guest_view_other_hotel

guest_rating_submitted

guest_checkout_completed

⚠️ Nenhuma interação do hóspede pode passar sem evento.

FASE 4 — SEGURANÇA & SESSÃO
Token vinculado à reserva

Token expira automaticamente no checkout

Rate limit:

Chat

Requests

Bloquear acesso após checkout

Validar sempre reservation_id + hotel_id

FASE 5 — UX / PERFORMANCE
Tempo de carregamento inicial < 2s

Mobile-first obrigatório

PWA:

Offline cache

Add to Home Screen

Interface touch-friendly

Estados vazios amigáveis

Mensagens claras para o hóspede

CRITÉRIOS DE ACEITE (CHECKLIST FINAL)
 Todas as telas funcionam em mobile

 Chat funciona e mantém histórico

 Conta reflete corretamente o PMS

 Eventos alimentam CRM/SAAS

 Token expira após checkout

 Nenhum erro PHP visível

 UX clara, simples e rápida

 Código organizado e comentado

PRÓXIMOS PASSOS (APÓS ESTA ENTREGA)
WebSocket no chat

Push Notifications

App nativo (Flutter ou React Native)

Integração com campanhas automáticas do SAAS

Automação pós-estadia (NPS, remarketing)

REGRA DE OURO
O Guest App não é um espelho do PMS.
Ele é a ponte emocional, comercial e de dados entre o hóspede e o FusionCore.