<?php

$base = '/saveur/public';
$role = $_SESSION['role'] ?? '';

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
          href="<?= $base ?>/assets/css/styles.css">

    <title><?= htmlspecialchars($titrePage ?? 'Restaurant Saveur') ?></title>
</head>

<body class="<?= htmlspecialchars($classeBody ?? '') ?>">

<header>

    <div class="barre">

        <a class="logo" href="<?= $base ?>/index.php">
            SAVEUR
        </a>

        <button type="button" class="menu-mobile"
                aria-label="Menu de navigation"
                aria-expanded="false"
                aria-controls="navigation-principale">
            ☰
        </button>

        <nav id="navigation-principale"
             aria-label="Navigation principale">

            <!-- Navigation commune -->

            <a href="<?= $base ?>/index.php#accueil">
                Accueil
            </a>

            <a href="<?= $base ?>/index.php#histoire">
                Notre Histoire
            </a>

            <a href="<?= $base ?>/index.php#menu">
                Menu
            </a>

            <a href="<?= $base ?>/index.php#reservations">
                Réservations
            </a>

            <!-- Navigation selon le rôle -->

            <?php if (isset($_SESSION['id_utilisateur'])): ?>

                <?php if ($role === 'admin'): ?>

                    <a href="<?= $base ?>/admin/dashboard.php">
                        Mon espace
                    </a>

                <?php elseif ($role === 'client'): ?>

                    <a href="<?= $base ?>/client/reserver.php">
                        Mon espace
                    </a>

                    <a href="<?= $base ?>/client/mes-reservations.php">
                        Mes réservations
                    </a>

                <?php endif; ?>

                <a href="<?= $base ?>/logout.php">
                    Déconnexion
                </a>

            <?php else: ?>

                <a href="<?= $base ?>/login.php">
                    Connexion
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>