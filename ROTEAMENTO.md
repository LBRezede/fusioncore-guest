# PMS + Guest App — Solicitações & Relacionamento (Inbox Unificado)

## Objetivo
Implementar um “Inbox Unificado” no PMS para tratar:
1) Solicitações do Guest App (room service, limpeza, manutenção, táxi, etc)
2) Mensagens do Chat do hóspede

Regras:
- Toda nova solicitação/mensagem deve notificar:
  ✅ Recepcionista (Front desk)
  ✅ Responsável pelo PDV (quando for de A&B / Room Service / Restaurante)
  ✅ Admin (sempre)
- Devem existir ícones/badges de aviso EM QUALQUER TELA do PMS quando houver pendências novas.

## 1) Menu PMS
Criar item no menu PMS:
**“Solicitações e Relacionamento”** → rota `/pms/solicitacoes`
Subitens (tabs dentro da tela):
- **Solicitações**
- **Chats**
- **Configurações de Roteamento** (somente admin)

## 2) Modelo de Dados (DB – PMS ou SaaS DB, preferir pms_db se existir)
Criar tabelas (ou usar existentes se já houver, mas manter exatamente estes campos):

### 2.1 `guest_requests`
- id (PK)
- filial_id (hotel)
- reservation_id (nullable)  // link com a reserva
- guest_id (nullable)        // link com hóspede se existir
- channel (enum: 'guest_app', 'pms', 'whatsapp', 'email') default 'guest_app'
- type (enum/string): 'room_service','cleaning','maintenance','taxi','tour','partner','other'
- title (string)             // ex: "Pedido de Room Service"
- description (text)
- metadata_json (json)       // ex: itens, quantidades, preço, quarto, etc
- priority (enum: low, normal, high) default normal
- status (enum): 'a_confirmar','confirmada','indisponivel','concluida','cancelada'
- assigned_role (enum/string): 'reception','pdv','admin' (pode ser múltiplo via tabela secundária)
- assigned_user_id (nullable)
- unavailable_reason (text, nullable)
- proposed_alternative (text, nullable)
- confirmed_at, completed_at, cancelled_at (nullable)
- created_at, updated_at

### 2.2 `guest_request_events` (histórico/auditoria)
- id, request_id
- actor_type ('guest','staff','system')
- actor_id (nullable)
- action (string): created, status_changed, assigned, message_sent, etc
- payload_json (json)
- created_at

### 2.3 Chat (se já existe, reaproveitar)
Se não existir de forma sólida, criar:
`guest_chat_threads` (por reserva/quarto)
`guest_chat_messages` (mensagens)

Campos mínimos:
- thread: id, filial_id, reservation_id, guest_id, status(open/closed), created_at
- message: id, thread_id, sender('guest','staff'), sender_user_id(nullable), message(text), created_at, read_at(nullable)

## 3) Roteamento por Papel (Recepção/PDV/Admin)
Criar regra automática ao criar solicitação:
- type in ('room_service','restaurant','pdv') => inclui role PDV + Admin
- type in ('taxi','cleaning','maintenance','other') => inclui role Recepção + Admin
- Admin sempre recebe tudo.

Se existir cadastro de funcionário com função/cargo (ex: barman/garçom/recepção):
- mapear cargos para role (ex: barman => PDV; recepcionista => reception)
- permitir override manual na tela (reatribuir)

## 4) Notificações Globais (PMS)
Em QUALQUER tela do PMS:
- Exibir ícone no header (sino) com badge vermelho:
  - número de solicitações em `a_confirmar` + mensagens não lidas
- Exibir também um ícone de chat com badge (não lidas)
- Atualização em tempo real:
  - Preferir SSE/WebSocket se já existir infra
  - Caso contrário, polling leve a cada 10s (somente contadores)

Endpoints necessários:
- GET `/api/pms/notifications/counters?filial_id=...`
  -> { pending_requests, unread_chats }
- GET `/api/pms/requests?status=a_confirmar&filial_id=...`
- GET `/api/pms/chats?unread=1&filial_id=...`

## 5) Tela “Solicitações e Relacionamento” (PMS)
### 5.1 Lista de Solicitações
- Filtros: status, tipo, prioridade, data, quarto/reserva, atribuído
- Colunas: tipo(ícone), título, quarto/reserva, criado em, status, atribuído, SLA (opcional)
- Clique abre Drawer/Modal com detalhes + histórico

### 5.2 Fluxo de Status (obrigatório)
Estados e ações:
- `a_confirmar` (default ao receber)
  Botões: ✅ Confirmar | ❌ Indisponível | ↩ Reatribuir
- `confirmada`
  Botões: ✅ Concluir | ↩ Reatribuir | ❌ Cancelar
- `indisponivel`
  Regras:
  - obrigatório preencher `unavailable_reason`
  - obrigatório preencher `proposed_alternative`
  - ao salvar, notificar hóspede no Guest App com motivo + alternativa
- `concluida` e `cancelada` são finais (somente leitura)

Ao mudar status, salvar em `guest_request_events`.

### 5.3 Chats
- Inbox estilo WhatsApp:
  - lista de threads à esquerda (ou topo no mobile)
  - thread aberto com mensagens
  - marcar como lido automaticamente ao abrir
- Responder como staff (gravar sender_user_id)

## 6) Integração com Guest App
Quando hóspede criar solicitação no Guest App:
- Criar registro em `guest_requests` (status a_confirmar)
- Criar evento “created”
- Disparar contadores/badges no PMS

Quando staff responder/atualizar:
- Guest App deve ver:
  - status atualizado (confirmada/indisponivel/concluida)
  - se indisponível: motivo + alternativa
  - se confirmado: mensagem de confirmação
- Implementar endpoints no `api.php` do Guest App:
  - GET `...action=requests` já existe: incluir `status`, `unavailable_reason`, `proposed_alternative`, `updated_at`
  - POST `...action=ack_request` (opcional) para hóspede confirmar leitura

## 7) Permissões
- Recepção: vê solicitações atribuídas a recepção + chats do hotel
- PDV: vê solicitações tipo PDV + chats do hotel (ou apenas threads vinculadas a solicitações PDV)
- Admin: vê tudo + configura roteamento

## 8) Testes / Critérios de Aceite (sem “quase”)
1) Criar solicitação no Guest App → aparece no PMS em até 10s (ideal instantâneo)
2) Badge aparece no header em qualquer tela do PMS
3) Recepção vê solicitação de táxi; PDV vê room service; Admin vê ambas
4) Indisponível exige motivo + alternativa e o hóspede recebe essa resposta no app
5) Confirmar/Concluir atualiza imediatamente o app do hóspede
6) Chat: nova msg do hóspede → badge + inbox atualizado; ao abrir, marca como lida
7) Mobile: tela `/pms/solicitacoes` usável 100% (lista, filtros, drawer, chat)

Entrega final:
- rotas PMS + endpoints API + tabelas + UI funcionando + smoke tests executados
- registrar no CHANGELOG o que foi criado e como testar (passo a passo)
