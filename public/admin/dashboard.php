<?php

session_start();

require_once __DIR__ . '/../../authentication/Guard.php';

Guard::verifierRole('admin');

?>

<?php

$titrePage = "Tableau de bord - Saveur";
$classeBody = "page-admin";

require_once __DIR__ . '/../../templates/header.php';

?>

    <main class="dashboard">

        <h1>Tableau de bord</h1>

        <p>
            Bienvenue,
            <?= htmlspecialchars($_SESSION['nom_utilisateur']) ?>
        </p>

        <div class="cartes-admin">

            <article class="carte-admin">
                <h2>Gestion des plats</h2>
                <p>Ajouter et consulter les plats du restaurant.</p>
                <a href="plats.php">Gérer les plats</a>
            </article>

            <article class="carte-admin">
                <h2>Gestion des réservations</h2>
                <p>Consulter et traiter les réservations des clients.</p>
                <a href="reservations.php">Gérer les réservations</a>
            </article>

        </div>

    </main>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>