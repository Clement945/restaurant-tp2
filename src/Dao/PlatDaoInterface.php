<?php

require_once __DIR__ . '/../Entity/Plat.php';

interface PlatDaoInterface
{
    public function trouverParId(int $id): ?Plat;

    public function trouverTous(): array;

    public function trouverParCategorie(int $idCategorie): array;

    public function ajouter(Plat $plat): bool;
}

?>