<?php

class Choisir
{
    private int $idReservation;
    private int $idPlat;
    private int $quantite;

    public function __construct(
        int $idReservation,
        int $idPlat,
        int $quantite
    ) {
        $this->idReservation = $idReservation;
        $this->idPlat = $idPlat;
        $this->quantite = $quantite;
    }

    public function getIdReservation(): int
    {
        return $this->idReservation;
    }

    public function getIdPlat(): int
    {
        return $this->idPlat;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }
}
?>