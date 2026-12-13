<?php

class Plat
{
    private int $idPlat;
    private string $nom;
    private ?string $description;
    private float $prix;
    private int $idCategorie;

    public function __construct(
        int $idPlat,
        string $nom,
        ?string $description,
        float $prix,
        int $idCategorie
    ) {
        $this->idPlat = $idPlat;
        $this->nom = $nom;
        $this->description = $description;
        $this->prix = $prix;
        $this->idCategorie = $idCategorie;
    }

    public function getIdPlat(): int
    {
        return $this->idPlat;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getPrix(): float
    {
        return $this->prix;
    }

    public function getIdCategorie(): int
    {
        return $this->idCategorie;
    }
}

?>