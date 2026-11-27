
<?php require __DIR__ . '/header.php'; ?>

<section class="onzer-panel p-4 p-lg-5" style="max-width:760px">

    <div class="text-uppercase small fw-bold onzer-muted">
        Administration
    </div>

    <h1 class="display-6 onzer-title mb-4">
        Nouvel artiste
    </h1>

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

    <form action="create_artist.php" method="POST" novalidate>

        <div class="mb-4">
            <label for="name" class="form-label">
                Nom de l'artiste
            </label>

            <input
                type="text"
                name="name"
                id="name"
                class="form-control form-control-lg"
                value="<?= htmlspecialchars($name ?? '') ?>"
            >
        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-onzer">
                Enregistrer
            </button>

            <a href="list_albums.php" class="btn btn-outline-secondary">
                Annuler
            </a>

        </div>

    </form>

</section>

<?php require __DIR__ . '/footer.php'; ?>

