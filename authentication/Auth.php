<?php

require_once __DIR__ . '/../src/Dao/UtilisateurDao.php';

class Auth
{
    private UtilisateurDaoInterface $utilisateurDao;

    public function __construct(UtilisateurDaoInterface $utilisateurDao)
    {
        $this->utilisateurDao = $utilisateurDao;
    }

    public function connexion(string $nom, string $motDePasse): bool
    {
        $utilisateur = $this->utilisateurDao->trouverParNom($nom);

        if (!$utilisateur) {
            return false;
        }

        if (!password_verify($motDePasse, $utilisateur->getMotDePasseHash())) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['id_utilisateur'] = $utilisateur->getIdUtilisateur();
        $_SESSION['nom_utilisateur'] = $utilisateur->getNomUtilisateur();
        $_SESSION['role'] = $utilisateur->getRole();

        return true;
    }

    public function deconnexion(): void
    {
        $_SESSION = [];

        session_destroy();
    }

    public function estConnecte(): bool
    {
        return isset($_SESSION['id_utilisateur']);
    }
}

?>