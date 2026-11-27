
<?php require __DIR__ . '/header.php'; ?>

<div class="catalog-heading mb-5">
  <div>
    <div class="text-uppercase small fw-bold onzer-muted">Bienvenue sur</div>
    <h1 class="display-5 onzer-title mb-1">Catalogue des albums</h1>
    <p class="onzer-muted mb-0">Explore les albums de ton catalogue musical.</p>
  </div>

  <form class="catalog-search" role="search" action="list_albums.php" method="GET">
    <label class="visually-hidden" for="catalog-search">
      Rechercher dans le catalogue
    </label>

    <div class="input-group input-group-lg">
      <span class="input-group-text">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
      </span>

      <input
        id="catalog-search"
        class="form-control"
        type="search"
        name="q"
        value="<?= htmlspecialchars($q ?? '') ?>"
        placeholder="Rechercher un album ou un artiste…"
        aria-label="Rechercher un album ou un artiste"
      >

      <button
        class="btn btn-onzer catalog-search-button"
        type="submit"
        aria-label="Lancer la recherche"
        title="Rechercher"
      >
        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
      </button>
    </div>
  </form>
</div>

<section class="mb-5" aria-labelledby="artists-title">
  <h2 id="artists-title" class="h5 fw-bold mb-3">Artistes</h2>

  <div class="artist-avatars">
    <?php foreach ($artists as $artist): ?>
      <div class="artist-avatar-item">
        <img
          class="artist-avatar"
          src="<?= htmlspecialchars($artist->getAvatarUrl()) ?>"
          alt="Portrait de <?= htmlspecialchars($artist->getName()) ?>"
        >
        <span><?= htmlspecialchars($artist->getName()) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<div class="row g-4">
  <?php foreach ($albums as $album): ?>
    <div class="col-6 col-md-4 col-xl-3">
      <article class="onzer-card album-card">

        <a href="play_track.php?album_id=<?= $album->getId() ?>&track=0" class="d-block">
          <img
            class="album-cover"
            src="<?= htmlspecialchars($album->getCoverUrl()) ?>"
            alt="Pochette de <?= htmlspecialchars($album->getTitle()) ?>"
          >
        </a>

        <div class="album-info d-flex align-items-end gap-2">
          <a
            href="play_track.php?album_id=<?= $album->getId() ?>&track=0"
            class="flex-grow-1 min-width-0"
          >
            <div class="album-title">
              <?= htmlspecialchars($album->getTitle()) ?>
            </div>
            <div class="onzer-muted">
              <?= htmlspecialchars((string) $album->getYear()) ?>
            </div>
          </a>

          <a
            href="play_track.php?album_id=<?= $album->getId() ?>&track=0"
            class="album-play-button"
            aria-label="Lire l'album <?= htmlspecialchars($album->getTitle()) ?>"
            title="Lire l'album"
          >
            <i class="fa-solid fa-play" aria-hidden="true"></i>
            <span>Lire</span>
          </a>

        </div>
      </article>
    </div>
  <?php endforeach; ?>
</div>

</main>

<?php if (!empty($showPlayerFooter)) { require __DIR__ . '/player_footer.php'; } ?>

</body>
</html>

