<section class="auth-card">
  <a class="brand" href="<?= e(url('/')) ?>"><span>J</span> Jussur</a>
  <h1>Recuperar acesso</h1>
  <?php if ($message = flash('success')): ?><div class="alert success"><?= e($message) ?></div><?php endif ?>
  <form method="post" action="<?= e(url('/recuperar-password')) ?>">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Email<input type="email" name="email" required></label>
    <button class="button" type="submit">Solicitar recuperação</button>
  </form>
  <a class="text-link" href="<?= e(url('/redefinir-password')) ?>">Já tenho um token de recuperação</a>
  <a class="text-link" href="<?= e(url('/login')) ?>">Voltar ao login</a>
</section>
