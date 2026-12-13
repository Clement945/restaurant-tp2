<?php

require_once __DIR__ . '/../Entity/Choisir.php';

interface ChoisirDaoInterface
{
    public function ajouter(Choisir $choix): bool;

    public function trouverParReservation(int $idReservation): array;

    public function supprimer(int $idReservation, int $idPlat): bool;
}
?>