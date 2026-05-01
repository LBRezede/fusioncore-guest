# Docker App Guest FusionCore

Projeto: `/var/www/guest.fusioncore.com.br`

Estrutura Docker isolada para validar o app Guest em container proprio, em paralelo com a producao e sem alterar Nginx do host, banco, codigo funcional ou servicos atuais.

## Objetivo

Subir a primeira fase do app como Nginx estatico/SPA, sem PHP e sem build Node, usando porta alternativa `8082`.

## Estrutura Criada

```text
docker/app-guest/
├── docker-compose.yml
└── nginx/default.conf
```

## Servico

- `nginx`: usa `nginx:alpine`.
- container: `app-guest-nginx`.
- porta externa: `8082`.
- rede isolada: `app-guest-net`.
- volume do app: `/var/www/guest.fusioncore.com.br:/var/www:ro`.
- config Nginx: `./nginx/default.conf:/etc/nginx/conf.d/default.conf:ro`.

## Nginx

A configuracao em `docker/app-guest/nginx/default.conf` usa:

- `root /var/www/public`;
- `index index.html index.htm`;
- `try_files $uri $uri/ /index.html`;
- bloqueio de dotfiles;
- bloqueio de `.env`, `.git`, `logs`, `.sql`, `.zip`, `.tar`, `.bak`, `.ini`, `.conf`, `.md` e logs;
- bloqueio de arquivos PHP e scripts com nomes de debug/check/test/setup/migrate/seed/update/fix/reset/repair;
- nenhuma execucao PHP nesta fase.

## Como Subir Futuramente

Nao executado nesta etapa.

```bash
cd /var/www/guest.fusioncore.com.br/docker/app-guest
docker compose up -d
```

## Como Testar

Depois de subir futuramente:

```bash
curl -I http://127.0.0.1:8082
curl -I http://127.0.0.1:8082/.env
curl -I http://127.0.0.1:8082/logs/
```

Resultado esperado:

- `/`: resposta do app estatico/SPA;
- `.env`: `403` ou `404`;
- `/logs/`: `403` ou `404`.

## Logs

```bash
cd /var/www/guest.fusioncore.com.br/docker/app-guest
docker compose logs --tail=100 nginx
```

## Parar

```bash
cd /var/www/guest.fusioncore.com.br/docker/app-guest
docker compose down
```

## Observacoes

- Esta fase nao executa build Node.
- Esta fase nao usa PHP.
- Esta fase nao altera producao.
- Esta fase nao altera Nginx do host.
- Esta fase nao move nem apaga arquivos existentes.
- `node_modules/` e o binario local `tailwindcss` devem ficar fora de versionamento quando forem artefatos locais.
