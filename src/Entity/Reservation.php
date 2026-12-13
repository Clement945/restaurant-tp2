<?php

class Reservation
{
    private int $idReservation;
    private string $dateHeure;
    private int $nombrePersonnes;
    private string $statut;
    private int $idUtilisateur;

    public function __construct(
        int $idReservation,
        string $dateHeure,
        int $nombrePersonnes,
        string $statut,
        int $idUtilisateur
    ) {
        $this->idReservation = $idReservation;
        $this->dateHeure = $dateHeure;
        $this->nombrePersonnes = $nombrePersonnes;
        $this->statut = $statut;
        $this->idUtilisateur = $idUtilisateur;
    }

    public function getIdReservation(): int
    {
        return $this->idReservation;
    }

    public function getDateHeure(): string
    {
        return $this->dateHeure;
    }

    public function getNombrePersonnes(): int
    {
        return $this->nombrePersonnes;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getIdUtilisateur(): int
    {
        return $this->idUtilisateur;
    }
}

?>