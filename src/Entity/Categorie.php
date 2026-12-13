<?php

class Categorie
{
    private int $idCategorie;
    private string $nom;

    public function __construct(int $idCategorie, string $nom)
    {
        $this->idCategorie = $idCategorie;
        $this->nom = $nom;
    }

    public function getIdCategorie(): int
    {
        return $this->idCategorie;
    }

    public function getNom(): string
    {
        return $this->nom;
    }
}
?>