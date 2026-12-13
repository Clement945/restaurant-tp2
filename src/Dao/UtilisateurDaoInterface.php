<?php

require_once __DIR__ . '/../Entity/Utilisateur.php';

interface UtilisateurDaoInterface
{
    public function trouverParId(int $id): ?Utilisateur;

    public function trouverParNom(string $nom): ?Utilisateur;

    public function ajouter(Utilisateur $utilisateur): bool;
}

?>