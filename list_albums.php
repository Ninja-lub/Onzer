<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';

require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';

require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';

require_once __DIR__ . '/core/functions.php';

// Récupération et nettoyage de la recherche
$q = trim($_GET['q'] ?? '');

// Récupération des albums
$albumRepository = new AlbumRepository();
$albums = ($q === '')
    ? $albumRepository->findAll()
    : $albumRepository->findByKeyword($q);

// Récupération des artistes
$artistRepository = new ArtistRepository();
$artists = $artistRepository->findAll();

// Affichage de la page
render('list_albums', [
    'pageTitle' => 'Catalogue - Onzer',
    'albums' => $albums,
    'artists' => $artists,
    'q' => $q,
]);

?>
