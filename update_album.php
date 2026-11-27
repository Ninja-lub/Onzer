
<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/core/validation.php';

// Récupération de l'identifiant
$albumId = (int) ($_GET['id'] ?? 0);

// Recherche de l'album
$albumRepository = new AlbumRepository();
$album = $albumRepository->findById($albumId);

// Si l'album n'existe pas : erreur 404
if ($album === null) {
    http_response_code(404);
    render('404');
    exit;
}

// Récupération des artistes
$artistRepository = new ArtistRepository();
$artists = $artistRepository->findAll();

// Récupération des informations de l'album
$form = [
    'title' => $album->getTitle(),
    'year' => (string) $album->getYear(),
    'artist_id' => (string) $album->getArtist()->getId(),
    'tracks' => $album->getTracks()
];

// Ajout de lignes vides jusqu'à cinq morceaux minimum
for ($i = count($form['tracks']); $i < 5; $i++) {
    $form['tracks'][] = [
        'title' => '',
        'duration' => ''
    ];
}

$error = null;
$success = null;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs
    $form['title'] = $_POST['title'] ?? '';
    $form['year'] = $_POST['year'] ?? '';
    $form['artist_id'] = $_POST['artist_id'] ?? '';

    // Récupération des morceaux et de leurs durées
    $postedTracks = $_POST['track'] ?? [];
    $postedDurations = $_POST['duration'] ?? [];

    $form['tracks'] = [];

    $numberOfRows = max(
        count($postedTracks),
        count($postedDurations)
    );

    for ($i = 0; $i < $numberOfRows; $i++) {
        $form['tracks'][] = [
            'title' => $postedTracks[$i] ?? '',
            'duration' => $postedDurations[$i] ?? ''
        ];
    }

    // Validation avec la fonction déjà créée
    $error = validateAlbum($form, $artists);

    // Si aucune erreur
    if ($error === null) {
        $success = "Album « {$form['title']} » modifié.";
    }
}

// Affichage de la vue
render('album_form', [
    'pageTitle' => 'Modifier l\'album — Onzer',
    'artists' => $artists,
    'form' => $form,
    'album' => $album,
    'error' => $error,
    'success' => $success
]);

?>

