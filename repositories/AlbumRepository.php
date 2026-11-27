<?php

class AlbumRepository extends Repository
{
    private const SELECT = "
        SELECT
            album.*,
            artist.name AS artist_name,
            artist.avatar_file AS artist_avatar_file
        FROM album
        INNER JOIN artist
            ON album.artist_id = artist.id
    ";

    /*
     * Correspondance entre les données de la base et le constructeur Album :
     *
     * 1. id -> int $id
     *    Convertir en entier avec (int).
     *
     * 2. title -> string $titre
     *    Récupérer directement la chaîne.
     *
     * 3. year -> int $annee
     *    Convertir en entier avec (int).
     *
     * 4. artist_id -> Artist $artiste
     *    Créer un objet Artist avec l'identifiant,
     *    le nom et le fichier de portrait de l'artiste.
     *
     * 5. cover_file -> string $fileName
     *    Récupérer le nom du fichier de couverture.
     *
     * 6. tracks -> array $tracks
     *    Transformer les données des pistes en tableau.
     */

    private function hydrate(array $row): Album
    {
        $artist = new Artist(
            (int) $row['artist_id'],
            $row['artist_name'],
            $row['artist_avatar_file']
        );

        $tracks = $row['tracks'];

        if (is_string($tracks)) {
            $tracks = json_decode($tracks, true) ?? [];
        }

        return new Album(
            (int) $row['id'],
            $row['title'],
            (int) $row['year'],
            $artist,
            $row['cover_file'],
            $tracks
        );
    }

    private function hydrateAll(array $rows): array
    {
        $albums = [];

        foreach ($rows as $row) {
            $albums[] = $this->hydrate($row);
        }

        return $albums;
    }

    public function findAll(): array
    {
        $stmt = self::getPdo()->query(
            self::SELECT . ' ORDER BY album.id'
        );

        $rows = $stmt->fetchAll();

        return $this->hydrateAll($rows);
    }

    public function findByKeyword(string $keyword): array
    {
        $sql = self::SELECT
            . " WHERE album.title ILIKE :title"
            . " OR artist.name ILIKE :artist"
            . ' ORDER BY album.id';
        $stmt = self::getPdo()->prepare($sql);
        $pattern = '%' . $keyword . '%';
        $stmt->execute([
            ':title' => $pattern,
            ':artist' => $pattern,
        ]);

        return $this->hydrateAll($stmt->fetchAll());
    }

    public function findById(int $id): ?Album
    {
        $stmt = self::getPdo()->prepare(
            self::SELECT . ' WHERE album.id = :id'
        );

        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }
}

