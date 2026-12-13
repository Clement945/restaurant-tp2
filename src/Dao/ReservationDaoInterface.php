<?php

require_once __DIR__ . '/../Entity/Reservation.php';

interface ReservationDaoInterface
{
    public function trouverParId(int $id): ?Reservation;

    public function trouverTous(): array;

    public function trouverParUtilisateur(int $idUtilisateur): array;

    public function ajouter(Reservation $reservation): int;

    public function modifierStatut(int $id, string $statut): bool;
}

?>