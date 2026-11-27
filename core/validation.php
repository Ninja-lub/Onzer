
<?php

function validateAlbum(array $form, array $artists): ?string
{
    // Règle 1 : titre obligatoire
    if (trim($form['title']) === '') {
        return "Saisissez le titre de l'album.";
    }

    // Règle 2 : année valide entre 1950 et l'année actuelle
    $year = filter_var($form['year'], FILTER_VALIDATE_INT);

    if (
        $year === false ||
        $year < 1950 ||
        $year > (int) date('Y')
    ) {
        return "L'année doit être comprise entre 1950 et l'année en cours.";
    }

    // Règle 3 : artiste existant
    $artistExists = false;

    foreach ($artists as $artist) {
        if ((string) $artist->getId() === (string) $form['artist_id']) {
            $artistExists = true;
            break;
        }
    }

    if (!$artistExists) {
        return "Choisissez un artiste.";
    }

    // Règle 4 : au moins un morceau renseigné
    $trackCount = 0;

    foreach ($form['tracks'] as $track) {
        if (trim($track['title']) !== '') {
            $trackCount++;
        }
    }

    if ($trackCount === 0) {
        return "Ajoutez au moins un morceau.";
    }

    // Règle 5 : durée au format mm:ss
    foreach ($form['tracks'] as $track) {
        if (trim($track['title']) !== '') {
            if (!preg_match('/^\d{2}:[0-5]\d$/', $track['duration'])) {
                return "La durée de chaque morceau s'écrit mm:ss.";
            }
        }
    }

    // Tout est valide
    return null;
}

?>

