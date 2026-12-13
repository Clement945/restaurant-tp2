<?php

require_once __DIR__ . '/PlatDaoInterface.php';

class PlatDao implements PlatDaoInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function trouverParId(int $id): ?Plat
    {
        $sql = "SELECT * FROM plat WHERE id_plat = :id";

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        $resultat = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$resultat) {
            return null;
        }

        return new Plat(
            $resultat['id_plat'],
            $resultat['nom'],
            $resultat['description'],
            $resultat['prix'],
            $resultat['id_categorie']
        );
    }

    public function trouverTous(): array
    {
        $sql = "SELECT * FROM plat ORDER BY nom";

        $requete = $this->pdo->prepare($sql);
        $requete->execute();

        $plats = [];

        while ($resultat = $requete->fetch(PDO::FETCH_ASSOC)) {
            $plats[] = new Plat(
                $resultat['id_plat'],
                $resultat['nom'],
                $resultat['description'],
                $resultat['prix'],
                $resultat['id_categorie']
            );
        }

        return $plats;
    }

    public function trouverParCategorie(int $idCategorie): array
    {
        $sql = "SELECT * FROM plat
                WHERE id_categorie = :idCategorie
                ORDER BY nom";

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['idCategorie' => $idCategorie]);

        $plats = [];

        while ($resultat = $requete->fetch(PDO::FETCH_ASSOC)) {
            $plats[] = new Plat(
                $resultat['id_plat'],
                $resultat['nom'],
                $resultat['description'],
                $resultat['prix'],
                $resultat['id_categorie']
            );
        }

        return $plats;
    }

    public function ajouter(Plat $plat): bool
    {
        $sql = "INSERT INTO plat (nom, description, prix, id_categorie)
                VALUES (:nom, :description, :prix, :idCategorie)";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            'nom' => $plat->getNom(),
            'description' => $plat->getDescription(),
            'prix' => $plat->getPrix(),
            'idCategorie' => $plat->getIdCategorie()
        ]);
    }
}

?>