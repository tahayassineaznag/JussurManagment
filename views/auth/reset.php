<section class="auth-card">
  <a class="brand" href="<?= e(url('/')) ?>"><span>J</span> Jussur</a>
  <h1>Definir nova palavra-passe</h1>
  <?php if ($message = flash('error')): ?><div class="alert error"><?= e($message) ?></div><?php endif ?>
  <form method="post" action="<?= e(url('/redefinir-password')) ?>">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Email<input type="email" name="email" required></label>
    <label>Token<input name="token" required></label>
    <label>Nova palavra-passe<input type="password" name="password" minlength="8" required></label>
    <button class="button" type="submit">Alterar palavra-passe</button>
  </form>
</section>
