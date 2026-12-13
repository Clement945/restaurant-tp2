<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../authentication/Auth.php';

$utilisateurDao = new UtilisateurDao($pdo);
$auth = new Auth($utilisateurDao);

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($auth->connexion($nom, $motDePasse)) {

        if ($_SESSION['role'] === 'admin') {
            header('Location: admin/dashboard.php');

        } elseif ($_SESSION['role'] === 'client') {
            header('Location: client/reserver.php');

        } else {
            http_response_code(403);
            exit("Accès interdit.");
        }

        exit;

    } else {
        $erreur = 'Nom d’utilisateur ou mot de passe incorrect.';
    }
}

?>

<?php

$titrePage = "Connexion - Saveur";

require_once __DIR__ . '/../templates/header.php';

?>

<main class="page-connexion">

    <form method="post" class="formulaire-connexion">

        <h1>SAVEUR</h1>
        <h2>Connexion</h2>
        <?php if (($_GET['inscription'] ?? '') === 'succes'): ?>
    <p class="succes">
        Votre compte a été créé avec succès !
    </p>
    <?php endif; ?>

        <?php if ($erreur !== ''): ?>
            <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <label for="nom">Nom d'utilisateur</label>
        <input type="text" id="nom" name="nom"
               autocomplete="username" required>

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               autocomplete="current-password" required>

        <button type="submit">Se connecter</button>

        <a href="register.php">Pas encore de compte ? S'inscrire</a>

        <a href="index.php">Retour à l'accueil</a>

    </form>

</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>