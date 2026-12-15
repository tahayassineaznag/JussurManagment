# Jussur Management

Aplicação web de gestão da Associação Jussur, desenvolvida em PHP 8.2, HTML, CSS, JavaScript e MySQL. O projeto inclui uma área pública e uma área privada com controlo por perfis.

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
2. Copie `.env.example` para `.env`.
3. Ajuste os dados MySQL no `.env`:

   ```env
   APP_URL=http://localhost/JussurManagment2.0/public
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=jussur_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Abra o phpMyAdmin e importe `database/schema.sql`, seguido de `database/seed.sql`.
5. Aceda a `http://localhost/JussurManagment2.0/public`.

Utilizador inicial:

- Email: `admin@jussur.pt`
- Palavra-passe: `password`

Altere esta palavra-passe imediatamente após o primeiro acesso.

## Desenvolvimento

```powershell
php -S localhost:8000 -t public public/index.php
php tests/run.php
```

O servidor PHP integrado não lê `.htaccess`; a rota do ficheiro `public/index.php` é usada como router.

## Estrutura

```text
bootstrap/     Inicialização da aplicação
config/        Configuração
database/      Esquema e dados iniciais
public/        Ponto de entrada, CSS e JavaScript
routes/        Rotas HTTP
src/Controllers Controladores
src/Core/      Router, autenticação, vistas e funções comuns
views/         Vistas públicas e administrativas
tests/         Testes automatizados
```

## GitHub

O repositório remoto configurado é:

```text
https://github.com/tahayassineaznag/JussurManagment
```

O workflow `.github/workflows/ci.yml` valida a sintaxe PHP, cria uma base MySQL, importa o esquema e executa os testes em cada alteração para `main` ou pull request.

## Nota sobre recuperação de palavra-passe

O fluxo gera um token temporário com validade de uma hora. Em ambiente de produção deve ser ligado a um serviço de email; neste projeto PAP, o token é apresentado no ecrã para permitir testar o fluxo sem depender de serviços externos.
