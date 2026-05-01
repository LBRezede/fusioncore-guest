# FusionCore Guest App

Guest experience web portal/PWA for showcasing FusionCore hospitality workflows, digital services, and guest-facing interactions.

## Objective

This repository is being prepared as a public portfolio/showcase project. The goal is to present the product experience and code structure without versioning credentials, real data, logs, dumps, installed dependencies, or operational scripts.

The public tree was sanitized so dangerous legacy files are kept outside the publishable scope under `legacy/private-dangerous/`, which is ignored by Git.

## Stack

- HTML, CSS, and JavaScript on the front end.
- Tailwind CSS for styling.
- Legacy PHP for local endpoints, pending review before public release.
- Optional Docker setup with static Nginx for isolated validation.

## Screenshots

Add public screenshots in a folder such as `docs/screenshots/` before publishing:

```text
docs/screenshots/home.png
docs/screenshots/services.png
docs/screenshots/reservation.png
```

Do not version screenshots containing real guest data, tokens, internal emails, or operational information.

## Structure

```text
public/                 App public assets and entry files
src/                    Style sources
config/                 Local configuration, review before publishing
scripts/                Operational scripts, outside public scope
docker/app-guest/       Isolated static Nginx Docker stack
package.json            Front-end development dependencies
tailwind.config.js      Tailwind configuration
```

## Local Setup

```bash
npm install
```

The `.env` file must not be versioned. Use `.env.example` as a base and fill local values only in your development environment.

## Development

The current `package.json` does not define a production build yet. Before publishing the repository, standardize scripts such as:

```bash
npm run dev
npm run build
```

Installed dependencies live in `node_modules/` and must not be committed.

## Docker

The current Docker phase is static Nginx/SPA only, with no PHP and no Node build:

```bash
cd docker/app-guest
docker compose up -d
```

Local test:

```bash
curl -I http://127.0.0.1:8082
```

Full details are available in [DOCKER_APP_GUEST.md](DOCKER_APP_GUEST.md).

## Security

Before making this repository public:

- keep database credentials in environment variables only;
- remove logs, dumps, backups, and compressed artifacts from the Git index;
- keep `.env`, `.env.*`, `node_modules/`, `logs/`, `legacy/private-dangerous/`, and the local `tailwindcss` binary out of Git;
- keep debug, test, setup, seed, and migration scripts outside the public tree;
- ensure no real user, guest, or company data is versioned.

## License And Usage

Demonstration and institutional use by FusionCore. Define the public license before opening the repository on GitHub.

---

# FusionCore Guest App

Portal web/PWA de experiencia do hospede para demonstracao de interface, fluxos de atendimento e servicos digitais da plataforma FusionCore.

## Objetivo

Este repositorio e preparado como vitrine publica do app Guest. O foco e apresentar a estrutura visual e a experiencia do produto sem versionar credenciais, dados reais, logs, dumps, dependencias instaladas ou scripts operacionais.

A arvore publica foi sanitizada para manter arquivos legados perigosos fora do escopo publicavel em `legacy/private-dangerous/`, que fica ignorado pelo Git.

## Stack

- HTML, CSS e JavaScript no front-end.
- Tailwind CSS como ferramenta de estilo.
- PHP legado para endpoints locais, sujeito a revisao antes de publicacao.
- Docker opcional com Nginx estatico para validacao isolada.

## Screenshots

Adicione imagens publicas em uma pasta como `docs/screenshots/` antes da publicacao:

```text
docs/screenshots/home.png
docs/screenshots/services.png
docs/screenshots/reservation.png
```

Nao versionar telas contendo dados reais de hospedes, tokens, emails internos ou informacoes operacionais.

## Estrutura

```text
public/                 Arquivos servidos pelo app
src/                    Fontes de estilo
config/                 Configuracoes locais, revisar antes de publicar
scripts/                Scripts operacionais, fora do escopo publico
docker/app-guest/       Stack Docker isolada para Nginx estatico
package.json            Dependencias de desenvolvimento front-end
tailwind.config.js      Configuracao Tailwind
```

## Instalacao Local

```bash
npm install
```

O arquivo `.env` nao deve ser versionado. Use `.env.example` como base e preencha valores locais somente no ambiente de desenvolvimento.

## Desenvolvimento

O `package.json` atual ainda nao define um build de producao. Antes de publicar o repo, padronizar scripts como:

```bash
npm run dev
npm run build
```

Dependencias instaladas ficam em `node_modules/` e nao devem ser commitadas.

## Docker

A fase Docker atual e somente Nginx estatico/SPA, sem PHP e sem build Node:

```bash
cd docker/app-guest
docker compose up -d
```

Teste local:

```bash
curl -I http://127.0.0.1:8082
```

Detalhes completos estao em [DOCKER_APP_GUEST.md](DOCKER_APP_GUEST.md).

## Seguranca

Antes de tornar o repositorio publico:

- manter credenciais de banco somente em variaveis de ambiente;
- remover logs, dumps, backups e artefatos compactados do indice;
- manter `.env`, `.env.*`, `node_modules/`, `logs/`, `legacy/private-dangerous/` e o binario local `tailwindcss` fora do Git;
- manter scripts de debug, teste, setup, seed e migracao fora da arvore publica;
- garantir que dados reais de usuarios, hospedes e empresas nao estejam versionados.

## Licenca E Uso

Uso demonstrativo e institucional da FusionCore. Definir a licenca publica antes de abrir o repositorio no GitHub.
