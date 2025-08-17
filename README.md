# 🚀 Forge PHP Boilerplate com Eloquent ORM

Um boilerplate moderno e completo para desenvolvimento com Forge PHP 4, Eloquent ORM e Docker. Inclui sistema de migrations, seeders, models e controllers - tudo gerenciado através do Forge CLI (inspirado no Laravel Artisan).

## ✨ Características

• **Forge PHP 4** com PSR-7
• **Eloquent ORM** para banco de dados
• **Sistema de migrations e seeders**
• **Forge CLI** para automação
• **Docker** para desenvolvimento e produção
• **MySQL 8.0 + Redis**
• **Nginx + PHP-FPM** em produção
• **Bootstrap 5** para UI
• **Estrutura organizada** e escalável

## 🛠️ Tecnologias

- **Backend:** PHP 8.1+, Forge PHP 4, Eloquent ORM
- **Banco:** MySQL 8.0, Redis 7
- **Frontend:** Bootstrap 5, HTML5, CSS3
- **Containerização:** Docker, Docker Compose
- **Servidor:** Nginx, PHP-FPM
- **Gerenciamento:** Composer, Forge CLI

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

## 📁 Estrutura do Projeto

```
forge-php/
├── src/
│   └── Models/          # Modelos Eloquent
├── database/
│   ├── migrations/      # Migrations do banco
│   └── seeders/         # Seeders para dados
├── templates/            # Views PHP
├── public/              # Arquivos públicos
├── docker/              # Configurações Docker
│   ├── php/             # Dockerfile PHP
│   ├── nginx/           # Dockerfile Nginx
│   └── mysql/           # Scripts MySQL
├── scripts/             # Scripts utilitários
├── tests/               # Testes PHPUnit
├── .env.example         # Variáveis de ambiente
├── docker-compose.dev.yml   # Docker para desenvolvimento
├── docker-compose.prod.yml  # Docker para produção
└── forge                # CLI Forge (similar ao Artisan)
```

## Rotas

- `GET /` - Página inicial
- `GET /api/users` - Lista de usuários (JSON)

## 🏷️ Tags

```
forge-php, eloquent, boilerplate, docker, migrations, cli, forge, php8, mysql, redis, nginx, php-fpm
```

## 🤝 Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

---

⭐ **Se este projeto te ajudou, considere dar uma estrela!**
