# Slim PHP Boilerplate

Boilerplate com Slim PHP e Eloquent ORM.

## Requisitos

- PHP 8.1 ou superior
- Composer
- MySQL/MariaDB

## Instalação

1. Clone o repositório
2. Instale as dependências:
   ```bash
   composer install
   ```

3. Configure as variáveis de ambiente:
   ```bash
   cp env.example .env
   ```
   Edite o arquivo `.env` com suas configurações de banco de dados.

4. Execute o script de configuração:
   ```bash
   php scripts/setup.php
   ```

## Executando

### Desenvolvimento (PHP local + Docker para banco/Redis)

```bash
make dev-up
./forge serve
```

### Produção (Docker completo)

```bash
cp env.prod.example .env
make prod-build
make prod-up
```

A aplicação estará disponível em:
- Desenvolvimento: `http://localhost:8000`
- Produção: `http://localhost`

## Forge Commands

### Migrations
- `./forge make:migration create_posts_table` - Criar nova migration
- `./forge migrate` - Executar migrations pendentes
- `./forge migrate:rollback` - Reverter última batch de migrations
- `./forge migrate:reset` - Reverter todas as migrations
- `./forge migrate:refresh` - Reverter e executar todas as migrations

### Models e Controllers
- `./forge make:model Post` - Criar novo modelo
- `./forge make:controller Post` - Criar novo controller

### Outros
- `./forge db:seed` - Executar seeders
- `./forge serve` - Iniciar servidor de desenvolvimento

## Docker

### Desenvolvimento
- `make dev-up` - Inicia MySQL e Redis
- `make dev-down` - Para MySQL e Redis

### Produção
- `make prod-build` - Constrói as imagens
- `make prod-up` - Inicia todos os serviços
- `make prod-down` - Para todos os serviços
- `make clean` - Limpa volumes e containers

## Estrutura

- `public/index.php` - Ponto de entrada da aplicação
- `src/Models/` - Modelos Eloquent
- `templates/` - Templates PHP
- `database/` - Migrações e seeders
- `scripts/` - Scripts utilitários

## Rotas

- `GET /` - Página inicial
- `GET /api/users` - Lista de usuários (JSON)
