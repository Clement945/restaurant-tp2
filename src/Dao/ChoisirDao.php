<?php

require_once __DIR__ . '/ChoisirDaoInterface.php';

class ChoisirDao implements ChoisirDaoInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ajouter(Choisir $choix): bool
    {
        $sql = "INSERT INTO choisir (id_reservation, id_plat, quantite)
                VALUES (:idReservation, :idPlat, :quantite)";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            'idReservation' => $choix->getIdReservation(),
            'idPlat' => $choix->getIdPlat(),
            'quantite' => $choix->getQuantite()
        ]);
    }

    public function trouverParReservation(int $idReservation): array
    {
        $sql = "SELECT * FROM choisir
                WHERE id_reservation = :idReservation";

        $requete = $this->pdo->prepare($sql);

        $requete->execute([
            'idReservation' => $idReservation
        ]);

        $choix = [];

        while ($resultat = $requete->fetch(PDO::FETCH_ASSOC)) {
            $choix[] = new Choisir(
                $resultat['id_reservation'],
                $resultat['id_plat'],
                $resultat['quantite']
            );
        }

        return $choix;
    }

    public function supprimer(int $idReservation, int $idPlat): bool
    {
        $sql = "DELETE FROM choisir
                WHERE id_reservation = :idReservation
                AND id_plat = :idPlat";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            'idReservation' => $idReservation,
            'idPlat' => $idPlat
        ]);
    }
}

?>