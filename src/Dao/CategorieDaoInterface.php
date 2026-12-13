<?php

require_once __DIR__ . '/../Entity/Categorie.php';

interface CategorieDaoInterface
{
    public function trouverParId(int $id): ?Categorie;

    public function trouverTous(): array;

    public function ajouter(Categorie $categorie): bool;
}
?>