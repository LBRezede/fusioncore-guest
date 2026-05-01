# Public Repo Readiness Guest FusionCore

Projeto: `/var/www/guest.fusioncore.com.br`

Relatorio gerado em 2026-05-01 por leitura de metadados e arquivos do projeto. Nenhum arquivo foi apagado; arquivos classificados como `PROIBIDO_PUBLICO` foram movidos para `legacy/private-dangerous/`; nenhum script foi executado; nenhum banco ou servico foi acessado; nenhum Docker Compose foi executado; nenhum commit, push ou remote foi criado. Arquivos `.env` nao foram impressos.

## Objetivo

Preparar o app Guest para um repositorio publico de portfolio/vitrine, identificando riscos antes de qualquer publicacao no GitHub.

## Status Atual Da Sanitizacao

Arquivos classificados como `PROIBIDO_PUBLICO` foram movidos para `legacy/private-dangerous/` sem apagamento do disco. A configuracao `config/database.php` foi recriada em versao segura usando variaveis de ambiente, sem credenciais hardcoded. `public/index.php` e `public/api.php` nao foram movidos.

`legacy/private-dangerous/` foi adicionado ao `.gitignore` e nao deve ser versionado em repositorio publico.

## Veredito

O projeto esta parcialmente sanitizado para repositorio publico. Os arquivos `PROIBIDO_PUBLICO` foram isolados fora da arvore publicavel, mas a publicacao ainda deve aguardar revisao final de documentacao interna, logs, `node_modules/`, binario local `tailwindcss` e eventuais arquivos ja rastreados pelo Git.

## Achados De Seguranca

| Categoria | Evidencia | Risco | Acao |
|---|---|---|---|
| Credenciais hardcoded | `legacy/private-dangerous/config/database.php` | CRITICO | preservado fora do escopo publico; nao versionar |
| Credenciais hardcoded | `legacy/private-dangerous/public/debug_db_inline.php` | CRITICO | preservado fora do escopo publico; nao versionar |
| Token em teste | `legacy/private-dangerous/test_amenities_api.php` | CRITICO | preservado fora do escopo publico; nao versionar |
| Scripts perigosos em `public/` | movidos para `legacy/private-dangerous/public/` | CRITICO | nao versionar `legacy/private-dangerous/` |
| Scripts operacionais | `scripts/seed_*`, `scripts/purge_guest_requests.php`, `scripts/ensure_reservation_168.php` | ALTO | revisar manualmente; nao publicar sem sanitizacao |
| Logs | `logs/`, `*.log` | ALTO | ignorar e remover do indice |
| Dependencias instaladas | `node_modules/` | MEDIO | ignorar; reconstruir com `npm install` |
| Binario local grande | `tailwindcss` com cerca de 116 MB | MEDIO | ignorar; usar dependencia npm ou release documentado |
| Documentacao interna | `AJUSTESAPP.MD`, `ENV_AUDIT.md`, `ROTEAMENTO.md`, docs em `public/*.md` | MEDIO | revisar conteudo antes de publicar |

Credenciais, senhas, tokens e hosts sensiveis nao sao reproduzidos neste relatorio.

## Classificacao

### CORE_PUBLICO

Arquivos candidatos a permanecer no repo publico apos revisao de segredos:

- `README.md`
- `.gitignore`
- `.env.example`
- `package.json`
- `package-lock.json`
- `tailwind.config.js`
- `src/input.css`
- `public/index.php`
- `public/api.php`
- `public/styles.css`
- `docker/app-guest/docker-compose.yml`
- `docker/app-guest/nginx/default.conf`
- `DOCKER_APP_GUEST.md`

Observacao: `public/index.php` e `public/api.php` ainda precisam de revisao de dados reais e dependencias antes da abertura publica.

### IGNORAR

Itens que devem ficar fora do Git publico:

- `.env`
- `.env.*`
- `node_modules/`
- `logs/`
- `*.log`
- `*.sql`
- `*.zip`
- `*.tar`
- `*.tar.gz`
- `*.bak`
- `dist/`
- `build/`
- `coverage/`
- `tailwindcss`
- arquivos temporarios como `*.tmp`, `*.swp`, `.DS_Store`

### REMOVER_DO_INDICE

Se algum item abaixo estiver rastreado pelo Git, remover apenas do indice em fase aprovada, sem apagar do disco:

- `node_modules/`
- `logs/`
- `tailwindcss`
- arquivos `.env` reais
- dumps, backups e compactados
- scripts de debug/test/check/setup/migrate/seed em `public/`
- testes contendo tokens ou dados internos

Comando modelo para fase futura:

```bash
git rm --cached -- CAMINHO
```

### REVISAR_MANUALMENTE

Arquivos que podem conter contexto interno, contratos legados ou logica sensivel:

- `AJUSTESAPP.MD`
- `ENV_AUDIT.md`
- `ROTEAMENTO.md`
- `public/aplicativo.md`
- `public/continuacao_app.md`
- `config/database.php`
- `scripts/ensure_reservation_168.php`
- `scripts/purge_guest_requests.php`
- `scripts/seed_spa_booking_test.php`
- `scripts/seed_spa_bookings.php`
- `scripts/seed_spa_map.php`
- `check_tables.php`

### PROIBIDO_PUBLICO

Nao publicar enquanto nao forem sanitizados:

- `legacy/private-dangerous/config/database.php`, versao original com credenciais hardcoded.
- `legacy/private-dangerous/public/debug_db_inline.php`, por conter credenciais hardcoded.
- `legacy/private-dangerous/test_amenities_api.php`, por conter token hardcoded.
- `legacy/private-dangerous/public/debug_db.php`
- `legacy/private-dangerous/public/debug_pdv.php`
- `legacy/private-dangerous/public/debug_pms_data.php`
- `legacy/private-dangerous/public/debug_pms_visibility.php`
- `legacy/private-dangerous/public/debug_schema.php`
- `legacy/private-dangerous/public/debug_schema_req.php`
- `legacy/private-dangerous/public/debug_spa.php`
- `legacy/private-dangerous/public/check_db_structure.php`
- `legacy/private-dangerous/public/check_ro.php`
- `legacy/private-dangerous/public/check_ro_cols.php`
- `legacy/private-dangerous/public/check_schema.php`
- `legacy/private-dangerous/public/check_schema_final.php`
- `legacy/private-dangerous/public/check_tables.php`
- `legacy/private-dangerous/public/setup_chat_tables.php`
- `legacy/private-dangerous/public/setup_pms_db.php`
- `legacy/private-dangerous/public/setup_requests_table.php`
- `legacy/private-dangerous/public/setup_tables.php`
- `legacy/private-dangerous/public/migrate_laundry.php`
- `legacy/private-dangerous/public/migrate_requests.php`
- `legacy/private-dangerous/public/migrate_schema.php`
- `legacy/private-dangerous/public/seed_full_menu.php`
- `legacy/private-dangerous/public/test_api_checkout.php`
- `legacy/private-dangerous/public/test_api_full.php`
- `legacy/private-dangerous/public/test_flow.php`
- `legacy/private-dangerous/public/test_rs.php`
- `legacy/private-dangerous/public/add_columns_restaurant_orders.php`
- `legacy/private-dangerous/public/repair_stay_items.php`
- `legacy/private-dangerous/public/reproduce_500.php`
- `legacy/private-dangerous/public/sync_missing_charges.php`

## Docker Isolado Criado

Estrutura:

```text
docker/app-guest/
├── docker-compose.yml
└── nginx/default.conf
```

Caracteristicas:

- usa `nginx:alpine`;
- porta externa `8082`;
- monta `/var/www/guest.fusioncore.com.br` como `/var/www:ro`;
- rede isolada `app-guest-net`;
- serve `root /var/www/public`;
- bloqueia dotfiles, arquivos sensiveis, logs, Markdown, dumps, backups, PHP e scripts perigosos;
- nao executa PHP nesta fase;
- nao executa build Node.

## .gitignore Publico

O `.gitignore` foi atualizado para bloquear segredos, logs, dumps, dependencias instaladas, artefatos temporarios e scripts operacionais que nao devem ir para um repo publico.

## Proximos Passos

1. Remover do indice publico qualquer item ja rastreado e agora ignorado.
2. Revisar documentacao interna antes de publicar.
3. Padronizar scripts NPM de desenvolvimento/build.
4. Adicionar screenshots publicos sem dados reais.
5. Rodar uma varredura final de segredos antes de criar remote.

## Limites Desta Etapa

- Nenhum arquivo foi apagado.
- Arquivos `PROIBIDO_PUBLICO` foram movidos para `legacy/private-dangerous/`.
- Nenhum script foi executado.
- Nenhum Docker Compose foi executado.
- Nenhum banco foi acessado ou alterado.
- Nenhum servico foi reiniciado.
- Nenhum commit, push ou remote foi criado.
