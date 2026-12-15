<?php use App\Core\Auth; ?>
<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($GLOBALS['config']['name']) ?> — Administração</title>
  <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
</head>
<body>
  <aside class="sidebar">
    <a class="brand brand-light" href="<?= e(url('/admin')) ?>"><span>J</span> Jussur</a>
    <nav>
      <a href="<?= e(url('/admin')) ?>">Painel</a>
      <a href="<?= e(url('/admin/membros')) ?>">Membros</a>
      <a href="<?= e(url('/admin/voluntarios')) ?>">Voluntários</a>
      <a href="<?= e(url('/admin/projetos')) ?>">Projetos</a>
      <a href="<?= e(url('/admin/atividades')) ?>">Atividades</a>
      <?php if (Auth::role() === 'admin'): ?>
        <a href="<?= e(url('/admin/noticias')) ?>">Notícias</a>
        <a href="<?= e(url('/admin/utilizadores')) ?>">Utilizadores</a>
      <?php endif ?>
      <a href="<?= e(url('/admin/relatorios')) ?>">Relatórios</a>
    </nav>
    <form method="post" action="<?= e(url('/logout')) ?>">
      <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
      <button class="link-button">Terminar sessão</button>
    </form>
  </aside>
  <div class="admin-shell">
    <header class="admin-header">
      <button class="menu-toggle admin-menu" aria-label="Abrir menu">☰</button>
      <span><?= e(Auth::user()['name']) ?> · <?= e(Auth::role()) ?></span>
      <a href="<?= e(url('/')) ?>" target="_blank">Ver website</a>
    </header>
    <main class="admin-content">
      <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif ?>
      <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif ?>
      <?= $content ?>
    </main>
  </div>
  <script src="<?= e(url('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
