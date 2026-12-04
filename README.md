# Starter Kit — Laravel 13

![PHP 8.5](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?logo=tailwindcss&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-FrankenPHP-2496ED?logo=docker&logoColor=white)

Aplicação web para cadastro e gerenciamento de empresas, integrada a uma API REST própria e aos serviços da **BrasilAPI** (consulta de CNPJ e CEP com cache em Redis).

## Funcionalidades

- **Gestão de empresas (CRUD):** cadastro, edição, exclusão e listagem responsiva sem recarregar a página.
- **Busca e filtros instantâneos:** pesquisa por razão social, nome fantasia, CNPJ ou cidade, além de filtro por situação (ativas/inativas) com indicadores (KPIs).
- **Autopreenchimento via BrasilAPI:** consulta automática de dados cadastrais por **CNPJ** e endereço completo/IBGE por **CEP**, ambos com cache e tratamento padronizado de falhas.
- **Validação e sanitização:** suporte ao formato de CNPJ tradicional e alfanumérico, evitando duplicidade com ou sem máscara.
- **Multi-tema:** alternância entre os temas `nordic-frost`, `midnight-cyber` e `arctic-mint`.

## Stack

- **Back-end:** PHP 8.5, Laravel 13, FrankenPHP, Laravel Sanctum 4.
- **Front-end:** Vite 8, Tailwind CSS 4 e JavaScript Vanilla.
- **Banco e Cache:** MySQL 8.4 e Redis 7 (SQLite em memória para testes).
- **Qualidade e DX:** PHPUnit 12, PHP-CS-Fixer (PER-CS) e Laravel IDE Helper.

## Como rodar (Quick Start)

> **Pré-requisitos:** [Docker](https://www.docker.com/) (com Docker Compose) e `make` (opcional). Não é necessário ter PHP, Composer ou Node instalados na máquina.
>
> *Nota para Windows (10/11): caso o comando `make` não esteja instalado no seu sistema, instale via Winget executando no terminal ( e reinicie o terminal após instalar):*
> ```powershell
> winget install ezwinports.make
> ```

1. Clone o repositório e suba os containers:

```bash
git clone https://github.com/giovanniramos/starter-kit-laravel13
cd starter-kit-laravel13
make build
```

2. Instale as dependências PHP, configure o `.env` e popule o banco de dados:

```bash
make composer install
docker compose exec app bash -lc "cp -n .env.example .env && php artisan key:generate"
make seed
```

### Serviços e portas locais

| Serviço | Endereço / Porta | Credenciais / Observações |
|---|---|---|
| **Aplicação Web / API** | [http://localhost:8080](http://localhost:8080) | FrankenPHP |
| **Vite (HMR)** | `http://localhost:5173` | Node 22 (iniciado automaticamente) |
| **Mailpit (Web UI)** | [http://localhost:8025](http://localhost:8025) | SMTP na porta `1025` |
| **MySQL 8.4** | `127.0.0.1:3306` | DB: `laravel` / User: `laravel` / Pass: `secret` |
| **Redis 7** | `6379` (interno) | Cache, sessão e filas |

## Comandos úteis (`Makefile`)

| Comando | Descrição |
|---|---|
| `make up` / `make down` | Inicia ou encerra os containers em segundo plano |
| `make build` | Reconstrói as imagens e inicia os containers |
| `make logs` | Acompanha os logs dos containers em tempo real |
| `make shell` | Abre um terminal `bash` dentro do container `app` |
| `make migrate` | Executa as migrations pendentes e atualiza os Docblocks `@property` dos Models |
| `make seed` | Executa `migrate --seed` e atualiza os Docblocks `@property` dos Models |
| `make fresh` | Recria todo o banco com `migrate:fresh --seed` e atualiza os Docblocks dos Models |
| `make docs` | Gera `_ide_helper.php` (Facades/Macros) e escreve os Docblocks `@property` nos Models |
| `make model Nome` | Cria Model (já com `#[Fillable([])]`), Migration, Factory e Seeder (`-mfs`) |
| `make controller Nome` | Cria um Controller de API (`NomeController --api`) |
| `make request Nome` | Cria um FormRequest (`NomeRequest`) |
| `make resource Nome` | Cria um API Resource (`NomeResource`) |
| `make artisan ...` | Executa qualquer comando Artisan (ex.: `make artisan route:list`) |
| `make composer ...` | Executa comandos do Composer no container |
| `make npm ...` | Executa comandos do npm no container `node` |
| `make test` | Executa a suíte de testes PHPUnit |
| `make lint` / `make fix` | Verifica ou corrige o estilo de código (PHP-CS-Fixer) |
| `make check` | Executa `lint` e `test` em sequência |

### Criando um novo Model com Docblocks automáticos

1. Gere a estrutura com `make model Produto` (o Model já nasce com `declare(strict_types=1)` e `#[Fillable([])]` via `stubs/model.stub`).
2. Defina as colunas na migration criada e adicione os campos permitidos em `#[Fillable([...])]`.
3. Rode `make migrate` — a tabela será criada e os comentários `@property` serão escritos automaticamente na classe do Model.

## Endpoints da API

| Método | Rota | Descrição |
|---|---|---|
| `GET` | `/api/empresas` | Lista empresas (suporta busca via `?search=termo`) |
| `POST` | `/api/empresas` | Cadastra uma nova empresa |
| `GET` | `/api/empresas/{empresa}` | Retorna os dados de uma empresa |
| `PUT/PATCH` | `/api/empresas/{empresa}` | Atualiza uma empresa |
| `DELETE` | `/api/empresas/{empresa}` | Remove uma empresa |
| `GET` | `/api/cnpj/{cnpj}` | Consulta CNPJ na BrasilAPI v1 (com cache) |
| `GET` | `/api/cep/{cep}` | Consulta CEP na BrasilAPI v2 (com cache) |
| `GET` | `/api/user` | Retorna o usuário autenticado (Sanctum) |

### Variáveis de ambiente da BrasilAPI (opcionais)

Já possuem valores padrão configurados em `src/config/services.php`:

| Variável | Padrão | Descrição |
|---|---|---|
| `BRASILAPI_URL` | `https://brasilapi.com.br/api` | URL base da BrasilAPI |
| `BRASILAPI_CONNECT_TIMEOUT` | `2` | Timeout de conexão (segundos) |
| `BRASILAPI_TIMEOUT` | `5` | Timeout total da requisição (segundos) |
| `BRASILAPI_CACHE_TTL` | `3600` | TTL do cache para consultas de CNPJ (segundos) |
| `BRASILAPI_CEP_CACHE_TTL` | `86400` | TTL do cache para consultas de CEP (segundos) |
