<?php

session_start();

require_once __DIR__ . '/../../authentication/Guard.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Dao/ReservationDao.php';
require_once __DIR__ . '/../../src/Dao/UtilisateurDao.php';
require_once __DIR__ . '/../../src/Dao/ChoisirDao.php';
require_once __DIR__ . '/../../src/Dao/PlatDao.php';

Guard::verifierRole('admin');

date_default_timezone_set('Europe/Paris');

$reservationDao = new ReservationDao($pdo);
$utilisateurDao = new UtilisateurDao($pdo);
$choisirDao = new ChoisirDao($pdo);
$platDao = new PlatDao($pdo);

$erreur = '';

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Traitement d'une réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit("Requête invalide.");
    }

    $id = (int) ($_POST['id_reservation'] ?? 0);
    $statut = $_POST['statut'] ?? '';

    $reservation = $reservationDao->trouverParId($id);

    if ($reservation
        && $reservation->getStatut() === 'en_attente'
        && $reservation->getDateHeure() >= date('Y-m-d H:i:s')
        && in_array($statut, ['confirmee', 'refusee'], true)) {

        $reservationDao->modifierStatut($id, $statut);

        header('Location: reservations.php');
        exit;
    }

    $erreur = "Impossible de traiter cette réservation.";
}

// Récupération des réservations
$reservations = $reservationDao->trouverTous();

// Récupération des plats
$plats = [];

foreach ($platDao->trouverTous() as $plat) {
    $plats[$plat->getIdPlat()] = $plat;
}

// Séparation des réservations en cours et passées
$enCours = [];
$passees = [];

$dateActuelle = date('Y-m-d H:i:s');

foreach ($reservations as $reservation) {

    if ($reservation->getDateHeure() >= $dateActuelle) {
        $enCours[] = $reservation;
    } else {
        $passees[] = $reservation;
    }
}

$groupes = [
    'Réservations en cours' => $enCours,
    'Réservations passées' => $passees
];

$statuts = [
    'en_attente' => 'En attente',
    'confirmee' => 'Confirmée',
    'refusee' => 'Refusée'
];

$titrePage = "Gestion des réservations - Saveur";
$classeBody = "page-admin";

require_once __DIR__ . '/../../templates/header.php';

?>

<main class="dashboard">

    <h1>Gestion des réservations</h1>

    <?php if ($erreur !== ''): ?>

        <p class="erreur">
            <?= htmlspecialchars($erreur) ?>
        </p>

    <?php endif; ?>

    <?php foreach ($groupes as $titre => $liste): ?>

        <h2 class="titre-reservations">
            <?= htmlspecialchars($titre) ?>
        </h2>

        <?php if (empty($liste)): ?>

            <p>Aucune réservation.</p>

        <?php else: ?>

            <div class="tableau-conteneur">

                <table class="tableau-admin">

                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Date et heure</th>
                            <th>Personnes</th>
                            <th>Plats choisis</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($liste as $reservation): ?>

                            <?php

                            // Récupération du client
                            $client = $utilisateurDao->trouverParId(
                                $reservation->getIdUtilisateur()
                            );

                            // Récupération des plats choisis
                            $choix = $choisirDao->trouverParReservation(
                                $reservation->getIdReservation()
                            );

                            $statut = $reservation->getStatut();

                            ?>

                            <tr>

                                <!-- NOM DU CLIENT -->

                                <td>
                                    <?= htmlspecialchars(
                                        $client
                                            ? $client->getNomUtilisateur()
                                            : 'Inconnu'
                                    ) ?>
                                </td>

                                <!-- DATE ET HEURE -->

                                <td>
                                    <?= date(
                                        'd/m/Y H:i',
                                        strtotime($reservation->getDateHeure())
                                    ) ?>
                                </td>

                                <!-- NOMBRE DE PERSONNES -->

                                <td>
                                    <?= $reservation->getNombrePersonnes() ?>
                                </td>

                                <!-- PLATS CHOISIS -->

                                <td>

                                    <?php if (empty($choix)): ?>

                                        Aucun plat sélectionné

                                    <?php else: ?>

                                        <?php foreach ($choix as $ligne): ?>

                                            <?php
                                            $plat = $plats[$ligne->getIdPlat()] ?? null;
                                            ?>

                                            <?= $ligne->getQuantite() ?> ×
                                            <?= htmlspecialchars(
                                                $plat ? $plat->getNom() : 'Plat inconnu'
                                            ) ?>

                                            <br>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </td>

                                <!-- STATUT COLORE -->

                                <td>

                                    <span class="statut <?= htmlspecialchars($statut) ?>">

                                        <?= htmlspecialchars(
                                            $statuts[$statut] ?? $statut
                                        ) ?>

                                    </span>

                                </td>

                                <!-- ACTIONS -->

                                <td>

                                    <?php if (
                                        $statut === 'en_attente'
                                        && $reservation->getDateHeure() >= $dateActuelle
                                    ): ?>

                                        <form method="post"
                                              class="actions-reservation">

                                            <input type="hidden"
                                                   name="csrf"
                                                   value="<?= $_SESSION['csrf'] ?>">

                                            <input type="hidden"
                                                   name="id_reservation"
                                                   value="<?= $reservation->getIdReservation() ?>">

                                            <button type="submit"
                                                    name="statut"
                                                    value="confirmee"
                                                    class="btn-confirmer">
                                                Confirmer
                                            </button>

                                            <button type="submit"
                                                    name="statut"
                                                    value="refusee"
                                                    class="btn-refuser">
                                                Refuser
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        —

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    <?php endforeach; ?>

</main>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>