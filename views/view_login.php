<?php require __DIR__ . '/header.php'; ?>
<section class="auth-login-shell">
  <a href="index.php" class="onzer-logo auth-brand"><span>ϑ</span> Onzer</a>
  <div class="onzer-card auth-box">
    <div class="auth-form-heading mb-4">
      <div class="text-uppercase small fw-bold onzer-muted">Heureux de te revoir</div>
      <h1 class="h1 fw-bold mt-2 mb-2">Identifie-toi</h1>
      <p class="onzer-muted mb-0">Connecte-toi pour retrouver ton univers musical.</p>
    </div>
    <?php if (!empty($error)): ?>
      <p class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($welcome)): ?>
      <p class="alert alert-success" role="alert"><?= htmlspecialchars($welcome) ?></p>
    <?php endif; ?>

    <!-- Se connecter, étape 2 : formulaire POST vers login.php.
         Champs : email (name="email", réaffiché depuis $email), mot de passe (name="password", jamais réaffiché),
         puis le bouton d'envoi.
         Classes utiles : form-label, form-control form-control-lg, btn btn-onzer btn-lg w-100. -->
    <form action="login.php" method="post">
    	<label> Email <input type="email" name="email" value="<?= htmlspecialchars($email ?? '')?>"></label>
    	<label> Mot de passe <input type="password" name="password">
    	<button type="submit" class="btn btn-onzer btn-lg w-100"> Se connecter </button>
    </form> 

    <p class="text-center onzer-muted mt-4 mb-0">Nouveau sur Onzer ? <a href="create_user.php" class="auth-link">Créer un compte</a></p>
  </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
