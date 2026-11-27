
<?php require __DIR__ . '/header.php'; ?>

<div class="mb-4">
    <div class="text-uppercase small fw-bold onzer-muted">
        Administration
    </div>

    <h1 class="display-6 onzer-title">
        <?= !empty($album) ? "Modifier l'album" : 'Ajouter un album' ?>
    </h1>
</div>

<section class="onzer-panel p-4 p-lg-5">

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

    <form
        action="<?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'create_album.php') ?>"
        method="POST"
    >

        <!-- Titre et année -->
        <div class="row g-3 mb-4">

            <div class="col-sm-8">
                <label for="title" class="form-label">
                    Titre de l'album
                </label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    class="form-control form-control-lg"
                    value="<?= htmlspecialchars($form['title']) ?>"
                >
            </div>

            <div class="col-sm-4">
                <label for="year" class="form-label">
                    Année
                </label>

                <input
                    type="number"
                    name="year"
                    id="year"
                    class="form-control form-control-lg"
                    value="<?= htmlspecialchars($form['year']) ?>"
                >
            </div>

        </div>

        <!-- Artiste -->
        <div class="mb-4">

            <label for="artist_id" class="form-label">
                Artiste
            </label>

            <select
                name="artist_id"
                id="artist_id"
                class="form-select form-select-lg"
            >

                <option value="">Choisir un artiste</option>

                <?php foreach ($artists as $artist): ?>

                    <option
                        value="<?= htmlspecialchars((string) $artist->getId()) ?>"
                        <?= (string) $form['artist_id'] === (string) $artist->getId() ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($artist->getName()) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <!-- Morceaux -->
        <div class="mb-4">

            <h2 class="h5 fw-bold mb-3">
                Morceaux de l'album
            </h2>

            <?php foreach ($form['tracks'] as $index => $track): ?>

                <div class="row g-2 mb-3">

                    <div class="col-sm-8">
                        <label class="form-label">
                            Morceau <?= $index + 1 ?>
                        </label>

                        <input
                            type="text"
                            name="track[]"
                            class="form-control"
                            placeholder="Titre du morceau"
                            value="<?= htmlspecialchars($track['title']) ?>"
                        >
                    </div>

                    <div class="col-sm-4">
                        <label class="form-label">
                            Durée (mm:ss)
                        </label>

                        <input
                            type="text"
                            name="duration[]"
                            class="form-control"
                            placeholder="03:42"
                            value="<?= htmlspecialchars($track['duration']) ?>"
                        >
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Boutons -->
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

