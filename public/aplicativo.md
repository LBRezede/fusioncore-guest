# FUSIONCORE GUEST APP
## App do Hóspede – Escopo Completo + Próximos Passos

Subdomínio oficial: **guest.fusioncore.com.br**  
Plataformas: **Android · iOS · Windows**  
Status: 🔵 Planejamento aprovado – pronto para execução

---

## 1. OBJETIVO DO PROJETO

Criar o **App Oficial do Hóspede FusionCore**, um hub digital que centraliza toda a experiência do hóspede durante e após a estadia, conectado diretamente ao **PMS**, alimentando automaticamente o **CRM / SaaS de Marketing e Vendas**.

O app deve ser:
- extremamente rápido
- intuitivo para qualquer faixa etária
- utilizável com uma mão
- focado em experiência, não em burocracia

---

## 2. STACK E ARQUITETURA (DECISÃO FINAL)

### Frontend (App)
- **Flutter** (Android / iOS / Windows)
- Arquitetura: **Clean Architecture + MVVM**
- State Management: **Riverpod**
- UI: Material + Custom Design System FusionCore
- Offline-first (cache local)

### Backend
- APIs já existentes do **PMS FusionCore**
- WebSocket para chat e eventos em tempo real
- REST para dados operacionais
- Autenticação via **token temporário por reserva**

---

## 3. AUTENTICAÇÃO DO HÓSPEDE

Sem criação de conta.

Formas de acesso:
- QR Code (check-in / quarto)
- Link enviado por WhatsApp / Email
- Código da reserva + sobrenome

Regras:
- Token vinculado à reserva
- Token expira automaticamente no check-out
- Isolamento total de dados por reserva

---

## 4. FUNCIONALIDADES – MVP OBRIGATÓRIO

### 4.1 Home (Resumo)
- Nome do hóspede
- Hotel / filial
- Quarto
- Datas da estadia
- Status da conta
- Atalhos rápidos:
  - Chat
  - Conta
  - Pedidos
  - Táxi

---

### 4.2 Conta & Consumos
- Diárias
- Restaurante / Bar
- Lavanderia
- Passeios
- Outros serviços
- Total parcial e total geral
- Status (aberto / pago)

---

### 4.3 Pagamentos
- Histórico de pagamentos
- Status financeiro
- Placeholder para “Pagar agora”

---

### 4.4 Pedidos & Serviços
- Room Service
- Limpeza
- Manutenção
- Amenities
- Passeios
- Campo de observações
- Status do pedido (em tempo real)
- Integração direta com PMS

---

### 4.5 Chat com Recepção (CORE)
- Interface estilo WhatsApp
- Histórico completo
- Mensagens do sistema
- Relacionado à reserva
- Tempo real (WebSocket)

---

### 4.6 Táxi / Transporte
- Solicitar táxi interno
- Abrir Uber / app externo
- Registrar pedido no PMS

---

### 4.7 Passeios & Experiências
- Lista de passeios
- Detalhes
- Solicitação de reserva
- Feedback pós-experiência

---

### 4.8 Clube de Descontos
- Estabelecimentos parceiros
- Categorias
- Benefícios
- Código / QR Code

---

### 4.9 Outras Filiais
- Lista de hotéis da rede
- Cards informativos
- CTA “Quero conhecer”
- Geração automática de lead no SaaS

---

## 5. UX / UI – DIRETRIZES

- Bottom Navigation
- Uso confortável com uma mão
- Fontes grandes
- Ícones claros
- Zero telas poluídas
- Feedback visual para toda ação
- Dark mode opcional
- Abertura do app < 2s

---

## 6. EVENTOS QUE ALIMENTAM CRM / SAAS (OBRIGATÓRIO)

Todo evento abaixo deve gerar registro no CRM:

### Eventos de Navegação
- app_open
- screen_view

### Eventos de Engajamento
- chat_message_sent
- pedido_realizado
- pedido_concluido
- solicitacao_taxi
- clique_parceiro
- visualizacao_passeio
- interesse_filial

### Eventos Financeiros
- visualizou_conta
- consumo_adicionado
- pagamento_realizado

### Eventos Pós-Estadia
- avaliacao_experiencia
- retorno_interesse
- nova_intencao_reserva

Todos os eventos devem conter:
- lead_id
- reserva_id
- hotel_id
- timestamp
- metadata (JSON)

---

## 7. MODELO DE DADOS – RELAÇÃO APP ↔ PMS ↔ CRM

- Reserva = chave principal
- Hóspede = lead unificado
- Consumos, pedidos e mensagens = histórico do lead
- Dados alimentam:
  - ficha do lead
  - score
  - segmentações
  - automações de marketing

---

## 8. PRÓXIMOS PASSOS OBRIGATÓRIOS (CHECKLIST)

### 8.1 Wireframes (Tela a Tela)
Criar wireframes das seguintes telas:
1. Splash / Loading
2. Login por QR / Código
3. Home
4. Conta
5. Consumos
6. Chat
7. Pedidos
8. Passeios
9. Clube de Descontos
10. Outras Filiais
11. Perfil do Hóspede

---

### 8.2 Contratos de API (App ↔ PMS)

Definir endpoints claros para:
- autenticação por reserva
- dados da reserva
- consumos
- pedidos
- chat
- pagamentos
- eventos

Documentar:
- método
- payload
- response
- erros
- exemplos reais

---

### 8.3 Integração com CRM / SaaS
- Mapear todos os eventos
- Garantir que nenhum evento relevante seja perdido
- Criar base para automações futuras:
  - remarketing
  - fidelização
  - upsell
  - cross-sell

---

## 9. REGRA FINAL (NÃO NEGOCIÁVEL)

Este app **não é administrativo**.  
É feito para **hóspedes cansados, felizes ou com pressa**.

Se algo exigir explicação → está errado.  
Se algo não gerar dado → está incompleto.

---

## STATUS
✅ Escopo aprovado  
✅ Stack definida  
🟡 Aguardando início da execução pela TRae
