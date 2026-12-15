# Jussur Management

Aplicação web de gestão da Associação Jussur, desenvolvida em PHP 8.2, HTML, CSS, JavaScript e MySQL.

## Funcionalidades

- autenticação segura, perfis e ativação/desativação de contas;
- gestão de membros, voluntários, projetos e atividades;
- associação de membros e voluntários a projetos;
- participantes, presenças e registo de horas de voluntariado;
- área pública com projetos, atividades, notícias e contactos;
- painel de controlo, relatórios e exportação CSV;
- proteção CSRF, palavras-passe com hash e consultas parametrizadas;
- integração contínua com GitHub Actions e MySQL 8.

## Requisitos

- PHP 8.2 ou superior;
- extensão `pdo_mysql`;
- MySQL 8 ou MariaDB;
- Apache com `mod_rewrite` ou outro servidor compatível;
- Git.

## Instalação no XAMPP

1. Copie o projeto para `C:\xampp\htdocs\JussurManagment2.0`.
2. Configure as variáveis de ambiente do MySQL no XAMPP ou copie `.env.example` para `.env`.
3. Ajuste os dados MySQL:

   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jussur_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Abra o phpMyAdmin e importe `database/schema.sql`, seguido de `database/seed.sql`.
5. Aceda a `http://localhost/JussurManagment2.0/index.html`.

Utilizador inicial:

- Email: `admin@jussur.pt`
- Palavra-passe: `password`

Altere esta palavra-passe imediatamente após o primeiro acesso.

## Desenvolvimento

```powershell
php -S localhost:8000
```

## Estrutura

```text
.vscode/       Configuração do VS Code
assets/css/    Estilos
assets/js/     JavaScript das páginas
database/      Esquema e dados iniciais
src/           Configuração, base de dados, autenticação e API
index.html     Página pública
login.html     Início de sessão
register.html  Criação de conta
dashboard.html Painel administrativo
```

## GitHub

O repositório remoto configurado é:

```text
https://github.com/tahayassineaznag/JussurManagment
```

O workflow `.github/workflows/ci.yml` valida a sintaxe PHP e importa o esquema MySQL em cada alteração para `main` ou para a branch de desenvolvimento.
