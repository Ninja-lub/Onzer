<?php
require_once __DIR__ . '/../core/functions.php';

class Album
{
    public function __construct(
    	private int $id,
        private string $titre,
        private int $annee,
        private Artist $artiste,
        private string $fileName,
        private array $tracks = []
    ) {
    }
    
    public function getId(): int
    {
    	return $this->id;
    }

    public function getTitle(): string
    {
        return $this->titre;
    }

    public function getYear(): int
    {
        return $this->annee;
    }

    public function getArtist(): Artist
    {
        return $this->artiste;
    }

    public function getCoverUrl(): string
    {
        return POCHETTES_BASE_URL . $this->fileName;
    }
    
    public function getTracks(): array
    {
    	return $this->tracks;
    }

    public function __toString(): string
    {
        return $this->titre . " (" . $this->annee . ") — " . $this->artiste;
    }
}

?>
