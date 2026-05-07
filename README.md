# Solva HelpDesk

Sistema de gerenciamento de chamados de suporte técnico desenvolvido com metodologia **SCRUM**.
Projeto da disciplina de Gestão de Projetos — Ciência da Computação / UFERSA.

---

## Tecnologias

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 8.2+ |
| Framework backend | Laravel 11 |
| Painel administrativo | Filament 5 |
| Frontend (portal do cliente) | Blade + Bootstrap 5 |
| Banco de dados | SQLite (dev) / MySQL 8.0 (prod) |
| Padrão arquitetural | MVC |

---

## Como rodar

### Pré-requisito

PHP 8.2 ou superior com a extensão **pdo_sqlite** habilitada.
Verifique rodando `php -m | grep pdo_sqlite` — se retornar `pdo_sqlite`, está OK.

> No Windows, baixe o PHP em https://windows.php.net/download/ (versão Thread Safe) e certifique-se de que a linha `extension=pdo_sqlite` está descomentada no `php.ini`.

---

### Opção 1 — Clonando o repositório

Requer **Composer** instalado (`https://getcomposer.org`).

```bash
git clone <url-do-repositorio>
cd solva

composer install

cp .env.example .env        # Linux/Mac
copy .env.example .env      # Windows

php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

### Opção 2 — Usando o arquivo ZIP

O ZIP já inclui a pasta `vendor/`, então o Composer não é necessário.

```bash
# Extraia o ZIP e entre na pasta
cd solva

cp .env.example .env        # Linux/Mac
copy .env.example .env      # Windows

php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

---

### Acessos

| Interface | URL |
|---|---|
| Portal do cliente | http://localhost:8000/login |
| Painel admin/técnico | http://localhost:8000/admin |

### Credenciais de teste

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | `admin@solva.com` | `password` |
| Técnico | `joao@solva.com` | `password` |
| Cliente | `maria@empresa.com` | `password` |

> O login em `/login` redireciona automaticamente: admin e técnico vão para `/admin`, clientes vão para `/meus-chamados`.
