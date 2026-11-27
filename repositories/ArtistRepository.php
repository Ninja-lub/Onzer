<?php

class ArtistRepository extends Repository
{
    private function hydrate(array $row): Artist
    {
        return new Artist(
            (int) $row['id'],
            $row['name'],
            $row['avatar_file']
        );
    }

    private function hydrateAll(array $rows): array
    {
        $artists = [];

        foreach ($rows as $row) {
            $artists[] = $this->hydrate($row);
        }

        return $artists;
    }

    public function findAll(): array
    {
        $stmt = self::getPdo()->query('SELECT * FROM artist ORDER BY id');

        return $this->hydrateAll($stmt->fetchAll());
    }

    public function findById(int $id): ?Artist
    {
        $stmt = self::getPdo()->prepare('SELECT * FROM artist WHERE id = :id');
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }

    public function findOneByName(string $name): ?Artist
    {
        $stmt = self::getPdo()->prepare(
            'SELECT * FROM artist WHERE LOWER(name) = LOWER(:name)'
        );
        $stmt->execute([':name' => $name]);

        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return $this->hydrate($row);
    }
}
