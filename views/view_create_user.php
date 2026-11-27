
<?php require __DIR__ . '/header.php'; ?>

<section class="onzer-card auth-box">

    <div class="text-center mb-4">
        <a href="index.php" class="onzer-logo d-inline-block m-0">
            <span>ϑ</span> Onzer
        </a>

        <h1 class="h2 fw-bold mt-4">Inscription</h1>
    </div>

    <?php if (!empty($error)): ?>
        <p class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p class="alert alert-success" role="alert">
            <?= htmlspecialchars($success) ?>
        </p>
    <?php endif; ?>

    <form action="create_user.php" method="POST" novalidate>

        <div class="row g-3">

            <!-- Prénom -->
            <div class="col-sm-6">
                <label for="first_name" class="form-label">
                    Prénom
                </label>

                <input
                    type="text"
                    name="first_name"
                    id="first_name"
                    class="form-control form-control-lg"
                    value="<?= htmlspecialchars($firstName ?? '') ?>"
                >
            </div>

            <!-- Nom -->
            <div class="col-sm-6">
                <label for="last_name" class="form-label">
                    Nom
                </label>

                <input
                    type="text"
                    name="last_name"
                    id="last_name"
                    class="form-control form-control-lg"
                    value="<?= htmlspecialchars($lastName ?? '') ?>"
                >
            </div>

            <!-- Email -->
            <div class="col-12">
                <label for="email" class="form-label">
                    Adresse email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control form-control-lg"
                    value="<?= htmlspecialchars($email ?? '') ?>"
                >
            </div>

            <!-- Mot de passe -->
            <div class="col-12">
                <label for="password" class="form-label">
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    class="form-control form-control-lg"
                >
            </div>

            <!-- Confirmation du mot de passe -->
            <div class="col-12">
                <label for="password_confirmation" class="form-label">
                    Confirmer le mot de passe
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    class="form-control form-control-lg"
                >
            </div>

            <!-- Bouton d'inscription -->
            <div class="col-12">
                <button
                    type="submit"
                    class="btn btn-onzer btn-lg w-100"
                >
                    Créer mon compte
                </button>
            </div>

        </div>

    </form>

    <p class="text-center onzer-muted mt-4 mb-0">
        Déjà un compte ?
        <a href="login.php" class="auth-link">
            Connectez-vous
        </a>
    </p>

</section>

<?php require __DIR__ . '/footer.php'; ?>

