<?php

require_once __DIR__ . '/config.php';

require_once __DIR__ . '/core/Repository.php';

require_once __DIR__ . '/entities/Artist.php';
require_once __DIR__ . '/entities/Album.php';

require_once __DIR__ . '/repositories/ArtistRepository.php';
require_once __DIR__ . '/repositories/AlbumRepository.php';

require_once __DIR__ . '/core/functions.php';

$albumId = (int) ($_GET['album_id'] ?? 0);
$trackIndex = (int) ($_GET['track'] ?? 0);

$albumRepository = new AlbumRepository();
$album = $albumRepository->findById($albumId);

if ($album === null)
{
    http_response_code(404);
    render('404');
    exit;
}

$tracks = $album->getTracks();

if (!isset($tracks[$trackIndex]))
{
    http_response_code(404);
    render('404');
    exit;
}

$track = $tracks[$trackIndex];

render('player', [
    'pageTitle' => $track['title'] . ' - Onzer',
    'album' => $album,
    'trackIndex' => $trackIndex,
    'track' => $track,
    'showPlayerFooter' => true
]);

?>

