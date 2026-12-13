<?php

require_once __DIR__ . '/UtilisateurDaoInterface.php';

class UtilisateurDao implements UtilisateurDaoInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function trouverParId(int $id): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateur WHERE id_utilisateur = :id";

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['id' => $id]);

        $resultat = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$resultat) {
            return null;
        }

        return new Utilisateur(
            $resultat['id_utilisateur'],
            $resultat['nom_utilisateur'],
            $resultat['mot_de_passe_hash'],
            $resultat['role']
        );
    }

    public function trouverParNom(string $nom): ?Utilisateur
    {
        $sql = "SELECT * FROM utilisateur WHERE nom_utilisateur = :nom";

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['nom' => $nom]);

        $resultat = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$resultat) {
            return null;
        }

        return new Utilisateur(
            $resultat['id_utilisateur'],
            $resultat['nom_utilisateur'],
            $resultat['mot_de_passe_hash'],
            $resultat['role']
        );
    }

    public function ajouter(Utilisateur $utilisateur): bool
    {
        $sql = "INSERT INTO utilisateur
                (nom_utilisateur, mot_de_passe_hash, role)
                VALUES (:nom, :motDePasse, :role)";

        $requete = $this->pdo->prepare($sql);

        return $requete->execute([
            'nom' => $utilisateur->getNomUtilisateur(),
            'motDePasse' => $utilisateur->getMotDePasseHash(),
            'role' => $utilisateur->getRole()
        ]);
    }
}
?>