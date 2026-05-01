# HOTFIX DEFINITIVO + GARANTIA DE FUNCIONAMENTO  
## Guest App ↔ PMS — Solicitações, Restaurante, SPA, Taxi, Notificações

**Este documento DEVE ser seguido literalmente.  
Objetivo: eliminar 500 errors, restaurar o fluxo App → PMS, corrigir regressões e garantir funcionamento estável e auditável.  
Não avançar para novas features enquanto TODOS os checkpoints abaixo não estiverem aprovados.**

---

## 1. PROBLEMA ATUAL (DIAGNÓSTICO CONFIRMADO)

### 1.1 Sintomas observados
- Guest App retorna:
POST /api.php?action=create_request → 500 Internal Server Error

markdown
Copiar código
- Nenhuma solicitação chega ao PMS.
- Central de Solicitações do PMS parou após limpeza do banco.
- Botão **Confirmar Pedido (Restaurante)** no App não funciona.
- SPA aparece vazio (tratamentos não listados).
- Taxi continua como campo texto simples.
- Nenhuma ação do App exibe mensagem de sucesso.
- Erros anteriores de:
- `Unexpected token '<'`
- `Unexpected end of JSON input`

### 1.2 Causa raiz mais provável
1. **Limpeza indevida do banco**, removendo registros essenciais (stay, vínculos de reserva).
2. **API do Guest App quebrando antes de responder JSON** (warning, notice, fatal).
3. **Contratos inconsistentes** entre App ↔ API ↔ PMS.
4. **Endpoints do PMS retornando HTML (login/erro)** quando chamados via fetch.

---

## 2. REGRA DE OURO (OBRIGATÓRIA)

> ❗ Qualquer endpoint do Guest App ou PMS chamado via JS:
- **NUNCA** pode retornar HTML.
- **SEMPRE** deve retornar JSON válido, inclusive em erro.
- **NUNCA** deve depender de `display_errors`.

Formato padrão de erro:
```json
{
"success": false,
"error_code": "STRING_PADRAO",
"message": "Mensagem humana",
"trace_id": "abc123ef"
}
3. HOTFIX CRÍTICO — GUEST APP (public/api.php)
3.1 Blindagem global (JSON Firewall)
Adicionar no topo absoluto do api.php:

header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 0);

ini_set('log_errors', 1);

error_reporting(E_ALL);

ob_start();

Criar:

set_error_handler()

set_exception_handler()

Ambos devem:

Gerar trace_id

Registrar error_log("[TRACE_ID] mensagem | arquivo:linha")

Limpar buffer (ob_clean())

Retornar JSON padronizado

exit;

⚠️ Nenhum echo/var_dump permitido.

4. ENDPOINT create_request — REESCRITA OBRIGATÓRIA
4.1 Contrato de entrada (NÃO QUEBRAR)
json
Copiar código
{
  "type": "restaurant | room_service | spa | taxi | laundry",
  "description": "string",
  "items": [
    { "name": "Produto", "qty": 1, "price": 25.00 }
  ],
  "metadata": { "qualquer": "coisa" }
}
4.2 Validações obrigatórias (em ordem)
Token / sessão válida
→ erro: AUTH_REQUIRED

Reserva válida
→ erro: RESERVATION_NOT_FOUND

Reserva possui stay/contexto ativo
→ erro: STAY_CONTEXT_MISSING

Tipo permitido
→ erro: INVALID_REQUEST_TYPE

4.3 Transação de banco (OBRIGATÓRIO)
text
Copiar código
BEGIN
  INSERT guest_requests
  IF restaurant OR room_service:
    INSERT restaurant_orders
    (NÃO criar duplicado)
  IF spa:
    INSERT spa_bookings (status: a_confirmar)
  IF taxi:
    validar destino + data + hora
COMMIT
Em erro:

text
Copiar código
ROLLBACK
return JSON error
5. LIMPEZA CORRETA DO BANCO (SEM QUEBRAR O SISTEMA)
5.1 Criar script idempotente
Arquivo:

bash
Copiar código
/scripts/purge_guest_requests.php
Pode apagar:

guest_requests

chat_messages

restaurant_orders (somente origin app)

spa_bookings (origin app)

notifications_queue

❌ PROIBIDO apagar:

reservas

stays

hospedes

filiais

contas

5.2 Garantir reserva de teste
Script:

bash
Copiar código
/scripts/ensure_reservation_168.php
Deve:

Verificar reserva 168 + sobrenome Ferreira

Garantir stay/contexto

Criar SOMENTE se não existir

Logar ações

6. PMS — CENTRAL DE SOLICITAÇÕES
6.1 Endpoints PMS (AJAX / Fetch)
Se sessão inválida → JSON 401 { success:false, error:"UNAUTH" }

Nunca retornar HTML de login

6.2 Status aceitos
a_confirmar

confirmada

indisponivel

6.3 Ação “Indisponível”
Campo obrigatório:

Motivo

Alternativa sugerida

Retornar isso ao App

7. RESTAURANTE — CORREÇÃO ESPECÍFICA
7.1 Guest App
Botão Confirmar Pedido deve:

Chamar create_request

type = restaurant

Enviar items[]

Mostrar toast de sucesso:

“Pedido enviado à cozinha 🍽️”

7.2 PMS / Cozinha (KDS)
Pedido confirmado:

Aparece no KDS

Estados:

Recebido

Em preparação

Pronto

Entregue

Ao confirmar no PMS:

Lançar consumo em stay_items

Refletir na conta da reserva

Refletir no App (saldo)

8. SPA — OBRIGATÓRIO FUNCIONAR
8.1 Banco
Criar tabelas reais:

spa_services

spa_resources

spa_bookings

Criar seed REAL:

Criobanheira (1)

Camas massagem (3)

Sauna seca (1)

Sauna vapor (1)

Cromoterapia (1)

Criar:

duração

preço

pacotes

8.2 Guest App
Listar tratamentos

Mostrar horários disponíveis

Bloquear horários ocupados

Após confirmação:

Criar booking

Lançar na conta da reserva

Mostrar toast de sucesso

9. TAXI — CORREÇÃO UX
9.1 Formulário obrigatório
Destino (texto)

Data

Hora

❌ Campo único proibido

9.2 PMS
Ao confirmar:

Inserir placa e ETA

Retornar confirmação ao hóspede

10. UX — FEEDBACK VISUAL (OBRIGATÓRIO)
Criar componente único:

Toast sucesso (verde)

Toast erro (vermelho)

Usar em:

Solicitações

Chat

SPA

Restaurante

Taxi

Lavanderia

11. CHECKLIST DE TESTE (NÃO AVANÇAR SEM PASSAR)
11.1 API
curl create_request → nunca 500

Sempre JSON

11.2 Guest App
Restaurante → aparece no PMS

SPA → lista + horários

Taxi → exige data/hora

Sempre aparece mensagem de sucesso

11.3 PMS
Solicitações aparecem em até 15s

Badges funcionam

Confirmar lança na conta

Cozinha recebe pedidos

12. DEFINIÇÃO DE PRONTO (DoD)
✅ Zero erro 500
✅ Zero erro JSON parse
✅ App ↔ PMS 100% funcional
✅ Restaurante, SPA e Taxi operacionais
✅ UX clara para hóspede e staff

Somente após isso avançar para novas features.