
<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/core/Repository.php';
require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';
require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';
require_once __DIR__ . '/core/functions.php';
require_once __DIR__ . '/core/validation.php';

// Récupération des artistes
$artistRepository = new ArtistRepository();
$artists = $artistRepository->findAll();

// Initialisation du formulaire
$form = [
    'title' => '',
    'year' => '',
    'artist_id' => '',
    'tracks' => []
];

// Création de cinq lignes de morceaux vides
for ($i = 0; $i < 5; $i++) {
    $form['tracks'][] = [
        'title' => '',
        'duration' => ''
    ];
}

$error = null;
$success = null;

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs principaux
    $form['title'] = $_POST['title'] ?? '';
    $form['year'] = $_POST['year'] ?? '';
    $form['artist_id'] = $_POST['artist_id'] ?? '';

    // Récupération des tableaux de morceaux
    $postedTracks = $_POST['track'] ?? [];
    $postedDurations = $_POST['duration'] ?? [];

    // Reconstruction des morceaux en conservant les indices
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

    // Validation du formulaire
    $error = validateAlbum($form, $artists);

    // Si aucune erreur
    if ($error === null) {

        // Comptage des morceaux renseignés
        $trackCount = 0;

        foreach ($form['tracks'] as $track) {
            if (trim($track['title']) !== '') {
                $trackCount++;
            }
        }

        // Singulier ou pluriel
        $word = ($trackCount === 1) ? 'morceau' : 'morceaux';

        $success = "Album « {$form['title']} » ajouté avec {$trackCount} {$word}.";
    }
}

// Affichage de la vue
render('album_form', [
    'pageTitle' => 'Nouvel album — Onzer',
    'artists' => $artists,
    'form' => $form,
    'error' => $error,
    'success' => $success
]);

?>

