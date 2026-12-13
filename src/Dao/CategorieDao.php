<?php

require_once __DIR__ . '/CategorieDaoInterface.php';

class CategorieDao implements CategorieDaoInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function trouverParId(int $id): ?Categorie
    {
        $sql = "SELECT * FROM categorie WHERE id_categorie = :id";

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        $resultat = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$resultat) {
            return null;
        }

        return new Categorie(
            $resultat['id_categorie'],
            $resultat['nom']
        );
    }

    public function trouverTous(): array
    {
        $sql = "SELECT * FROM categorie ORDER BY id_categorie";

        $requete = $this->pdo->prepare($sql);
        $requete->execute();

        $categories = [];

        while ($resultat = $requete->fetch(PDO::FETCH_ASSOC)) {
            $categories[] = new Categorie(
                $resultat['id_categorie'],
                $resultat['nom']
            );
        }

        return $categories;
    }

    public function ajouter(Categorie $categorie): bool
    {
        $sql = "INSERT INTO categorie (nom) VALUES (:nom)";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            'nom' => $categorie->getNom()
        ]);
    }
}

?>