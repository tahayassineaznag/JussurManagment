<!doctype html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Associação Jussur — projetos, atividades e participação comunitária.">
  <title><?= e($GLOBALS['config']['name']) ?></title>
  <link rel="stylesheet" href="<?= e(url('/assets/css/app.css')) ?>">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="<?= e(url('/')) ?>"><span>J</span> Jussur</a>
    <button class="menu-toggle" aria-label="Abrir menu">☰</button>
    <nav>
      <a href="<?= e(url('/sobre')) ?>">Sobre</a>
      <a href="<?= e(url('/projetos')) ?>">Projetos</a>
      <a href="<?= e(url('/atividades')) ?>">Atividades</a>
      <a href="<?= e(url('/noticias')) ?>">Notícias</a>
      <a href="<?= e(url('/contactos')) ?>">Contactos</a>
      <a class="button button-small" href="<?= e(url('/login')) ?>">Área privada</a>
    </nav>
  </header>
  <main><?= $content ?></main>
  <footer>
    <div><strong>Associação Jussur</strong><p>Gestão comunitária, participação e impacto social.</p></div>
    <p>© <?= date('Y') ?> Jussur Management</p>
  </footer>
  <script src="<?= e(url('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
