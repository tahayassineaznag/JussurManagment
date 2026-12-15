<section class="auth-card">
  <a class="brand" href="<?= e(url('/')) ?>"><span>J</span> Jussur</a>
  <h1>Entrar na gestão</h1>
  <p>Aceda à área privada da Associação Jussur.</p>
  <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif ?>
  <form method="post" action="<?= e(url('/login')) ?>">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Email<input type="email" name="email" required autocomplete="email"></label>
    <label>Palavra-passe<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="button" type="submit">Entrar</button>
  </form>
  <a class="text-link" href="<?= e(url('/recuperar-password')) ?>">Recuperar palavra-passe</a>
</section>
