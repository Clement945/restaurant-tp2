<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Dao/UtilisateurDao.php';

$utilisateurDao = new UtilisateurDao($pdo);

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if ($nom === '' || $motDePasse === '' || $confirmation === '') {

        $erreur = "Veuillez remplir tous les champs.";

    } elseif ($motDePasse !== $confirmation) {

        $erreur = "Les mots de passe ne correspondent pas.";

    } elseif (strlen($motDePasse) < 8) {

        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";

    } elseif ($utilisateurDao->trouverParNom($nom)) {

        $erreur = "Ce nom d'utilisateur est déjà utilisé.";

    } else {

        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $utilisateur = new Utilisateur(
            0,
            $nom,
            $hash,
            'client'
        );

        if ($utilisateurDao->ajouter($utilisateur)) {

            header('Location: login.php?inscription=succes');
            exit;

        } else {

            $erreur = "Erreur lors de l'inscription.";
        }
    }
}

?>

<?php

$titrePage = "Inscription - Saveur";

require_once __DIR__ . '/../templates/header.php';

?>

<main class="page-connexion">

    <form method="post" class="formulaire-connexion">

        <h1>SAVEUR</h1>
        <h2>Inscription</h2>

        <?php if ($erreur !== ''): ?>
            <p class="erreur">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php endif; ?>

        <label for="nom">Nom d'utilisateur</label>
        <input type="text" id="nom" name="nom"
               maxlength="100" autocomplete="username" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe"
               name="mot_de_passe" minlength="8"
               autocomplete="new-password" required>

        <label for="confirmation">Confirmer le mot de passe</label>
        <input type="password" id="confirmation"
               name="confirmation" minlength="8"
               autocomplete="new-password" required>

        <button type="submit">Créer mon compte</button>

        <a href="login.php">Déjà un compte ? Se connecter</a>

        <a href="index.php">Retour à l'accueil</a>

    </form>
    
</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>