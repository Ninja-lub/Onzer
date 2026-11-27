<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle ?? 'Onzer') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" rel="stylesheet">
  <link href="css/onzer.css" rel="stylesheet">
</head>
<body>

<?php if (($authLayout ?? true)): ?>

<header class="onzer-header">
  <a href="list_albums.php" class="onzer-logo">
    <span>ϑ</span> Onzer
  </a>

  <nav class="onzer-nav" aria-label="Navigation principale">
    <a class="nav-link" href="list_albums.php">
        <i class="fa-solid fa-house" aria-hidden="true"></i> &nbsp; Catalogue
    </a>

    <a class="nav-link" href="create_album.php">
        <i class="fa-solid fa-compact-disc" aria-hidden="true"></i> &nbsp; Ajouter un album
    </a>

    <a class="nav-link" href="create_artist.php">
        <i class="fa-solid fa-microphone" aria-hidden="true"></i> &nbsp; Ajouter un artiste
    </a>

    <a class="nav-link" href="login.php">
        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> &nbsp; Connexion
    </a>

    <a class="nav-link" href="create_user.php">
        <i class="fa-solid fa-user-plus" aria-hidden="true"></i> &nbsp; Inscription
    </a>
</nav>
</header>

<?php endif; ?>

<main class="<?= ($authLayout ?? true)
    ? 'onzer-main'
    : 'auth-page' . (($homeLayout ?? false) ? ' home-page' : '') ?>">
