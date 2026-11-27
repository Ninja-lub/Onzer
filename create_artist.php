<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';

// Récupération du nom saisi
$name = trim($_POST['name'] ?? '');

$error = null;
$success = null;

// Règle 1 : nom vide
if ($name === '') {
    $error = "Saisissez le nom de l'artiste.";
}

// Règle 2 : nom de plus de 255 caractères
elseif (mb_strlen($name) > 255) {
    $error = "Le nom de l'artiste ne peut pas dépasser 255 caractères.";
}

// Règle 3 : artiste déjà existant
else {
    $artistRepository = new ArtistRepository();

    if ($artistRepository->findOneByName($name) !== null) {
        $error = "Cet artiste existe déjà.";
    }
}

// Ajout réussi
if ($error === null) {
    $success = "Artiste « $name » ajouté.";
}

// Affichage de la vue
render('artist_form', [
    'pageTitle' => 'Nouvel artiste — Onzer',
    'name' => $name,
    'error' => $error,
    'success' => $success
]);

?>
