<?php

session_start();

require_once __DIR__ . '/../../authentication/Guard.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Dao/ReservationDao.php';
require_once __DIR__ . '/../../src/Dao/ChoisirDao.php';
require_once __DIR__ . '/../../src/Dao/PlatDao.php';

Guard::verifierRole('client');

$reservationDao = new ReservationDao($pdo);
$choisirDao = new ChoisirDao($pdo);
$platDao = new PlatDao($pdo);

// Récupération des réservations du client connecté
$reservations = $reservationDao->trouverParUtilisateur(
    $_SESSION['id_utilisateur']
);

$statuts = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'refusee' => 'Refusée'
];

?>

<?php

$titrePage = "Mes réservations - Saveur";
$classeBody = "page-admin";

require_once __DIR__ . '/../../templates/header.php';

?>

    <main class="dashboard">

        <h1>Mes réservations</h1>

        <?php if (empty($reservations)): ?>

            <p>Vous n'avez aucune réservation.</p>

        <?php else: ?>

            <div class="tableau-conteneur">

                <table class="tableau-admin">

                    <thead>
                        <tr>
                            <th>Date et heure</th>
                            <th>Personnes</th>
                            <th>Plats choisis</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($reservations as $reservation): ?>

                        <?php

                        $choix = $choisirDao->trouverParReservation(
                            $reservation->getIdReservation()
                        );

                        $statut = $reservation->getStatut();

                        ?>

                        <tr>
                            <td>
                                <?= date(
                                    'd/m/Y H:i',
                                    strtotime($reservation->getDateHeure())
                                ) ?>
                            </td>

                            <td>
                                <?= $reservation->getNombrePersonnes() ?>
                            </td>

                            <td>
                                <?php if (empty($choix)): ?>

                                    Aucun plat sélectionné

                                <?php else: ?>

                                    <?php foreach ($choix as $ligne): ?>

                                        <?php
                                        $plat = $platDao->trouverParId(
                                            $ligne->getIdPlat()
                                        );
                                        ?>

                                        <?php if ($plat): ?>

                                            <?= $ligne->getQuantite() ?> ×
                                            <?= htmlspecialchars($plat->getNom()) ?>
                                            <br>

                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                <?php endif; ?>
                            </td>

                            <td>
                                <span class="statut <?= htmlspecialchars($statut) ?>">
                                    <?= htmlspecialchars($statuts[$statut] ?? $statut) ?>
                                </span>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </main>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>