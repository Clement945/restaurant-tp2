<?php

class Utilisateur
{
    private int $idUtilisateur;
    private string $nomUtilisateur;
    private string $motDePasseHash;
    private string $role;

    public function __construct(
        int $idUtilisateur,
        string $nomUtilisateur,
        string $motDePasseHash,
        string $role
    ) {
        $this->idUtilisateur = $idUtilisateur;
        $this->nomUtilisateur = $nomUtilisateur;
        $this->motDePasseHash = $motDePasseHash;
        $this->role = $role;
    }

    public function getIdUtilisateur(): int
    {
        return $this->idUtilisateur;
    }

    public function getNomUtilisateur(): string
    {
        return $this->nomUtilisateur;
    }

    public function getMotDePasseHash(): string
    {
        return $this->motDePasseHash;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}

?>