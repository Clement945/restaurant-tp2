<?php

require_once __DIR__ . '/ReservationDaoInterface.php';

class ReservationDao implements ReservationDaoInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    private function creerReservation(array $resultat): Reservation
    {
        return new Reservation(
            $resultat['id_reservation'],
            $resultat['date_heure'],
            $resultat['nombre_personnes'],
            $resultat['statut'],
            $resultat['id_utilisateur']
        );
    }

    public function trouverParId(int $id): ?Reservation
    {
        $sql = "SELECT * FROM reservation
                WHERE id_reservation = :id";

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        $resultat = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$resultat) {
            return null;
        }

        return $this->creerReservation($resultat);
    }

    public function trouverTous(): array
    {
        $sql = "SELECT * FROM reservation
                ORDER BY date_heure DESC";

        $requete = $this->pdo->prepare($sql);
        $requete->execute();

        $reservations = [];

        while ($resultat = $requete->fetch(PDO::FETCH_ASSOC)) {
            $reservations[] = $this->creerReservation($resultat);
        }

        return $reservations;
    }

    public function trouverParUtilisateur(int $idUtilisateur): array
    {
        $sql = "SELECT * FROM reservation
                WHERE id_utilisateur = :idUtilisateur
                ORDER BY date_heure DESC";

        $requete = $this->pdo->prepare($sql);

        $requete->execute([
            'idUtilisateur' => $idUtilisateur
        ]);

        $reservations = [];

        while ($resultat = $requete->fetch(PDO::FETCH_ASSOC)) {
            $reservations[] = $this->creerReservation($resultat);
        }

        return $reservations;
    }

    public function ajouter(Reservation $reservation): int
    {
        $sql = "INSERT INTO reservation
                (date_heure, nombre_personnes, statut, id_utilisateur)
                VALUES (:dateHeure, :nombrePersonnes, :statut, :idUtilisateur)";

        $requete = $this->pdo->prepare($sql);

        $requete->execute([
            'dateHeure' => $reservation->getDateHeure(),
            'nombrePersonnes' => $reservation->getNombrePersonnes(),
            'statut' => $reservation->getStatut(),
            'idUtilisateur' => $reservation->getIdUtilisateur()
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function modifierStatut(int $id, string $statut): bool
    {
        $sql = "UPDATE reservation
                SET statut = :statut
                WHERE id_reservation = :id";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            'statut' => $statut,
            'id' => $id
        ]);
    }
}

?>