<?php

session_start();

require_once __DIR__ . '/../../authentication/Guard.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Dao/ReservationDao.php';
require_once __DIR__ . '/../../src/Dao/PlatDao.php';
require_once __DIR__ . '/../../src/Dao/ChoisirDao.php';

Guard::verifierRole('client');

date_default_timezone_set('Europe/Paris');

$reservationDao = new ReservationDao($pdo);
$platDao = new PlatDao($pdo);
$choisirDao = new ChoisirDao($pdo);

$plats = $platDao->trouverTous();

$erreur = '';

if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit("Requête invalide.");
    }

    $date = $_POST['date'] ?? '';
    $heure = $_POST['heure'] ?? '';
    $personnes = filter_var(
        $_POST['personnes'] ?? '',
        FILTER_VALIDATE_INT
    );

    $quantites = $_POST['quantites'] ?? [];

    $dateHeure = $date . ' ' . $heure;

    $dateReservation = DateTime::createFromFormat(
        '!Y-m-d H:i',
        $dateHeure
    );

    if (!$dateReservation
        || $dateReservation->format('Y-m-d H:i') !== $dateHeure
        || $dateReservation <= new DateTime()) {

        $erreur = "Veuillez choisir une date et une heure futures.";

    } elseif (!$personnes || $personnes < 1 || $personnes > 6) {

        $erreur = "Le nombre de personnes doit être compris entre 1 et 6.";

    } elseif (!is_array($quantites)) {

        $erreur = "Quantités incorrectes.";

    } else {

        $choixPlats = [];

        foreach ($plats as $plat) {

            $idPlat = $plat->getIdPlat();

            $quantite = filter_var(
                $quantites[$idPlat] ?? 0,
                FILTER_VALIDATE_INT
            );

            if ($quantite === false || $quantite < 0 || $quantite > 99) {
                $erreur = "Quantité incorrecte.";
                break;
            }

            if ($quantite > 0) {
                $choixPlats[$idPlat] = $quantite;
            }
        }

        if ($erreur === '') {

            try {

                $pdo->beginTransaction();

                // Création de la réservation
                $reservation = new Reservation(
                    0,
                    $dateReservation->format('Y-m-d H:i:s'),
                    $personnes,
                    'en_attente',
                    $_SESSION['id_utilisateur']
                );

                $idReservation = $reservationDao->ajouter($reservation);

                // Enregistrement des plats choisis
                foreach ($choixPlats as $idPlat => $quantite) {

                    $choix = new Choisir(
                        $idReservation,
                        $idPlat,
                        $quantite
                    );

                    $choisirDao->ajouter($choix);
                }

                $pdo->commit();

                header('Location: reserver.php?succes=1');
                exit;

            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $erreur = "Erreur lors de la réservation.";
            }
        }
    }
}

?>

<?php

$titrePage = "Réserver - Saveur";
$classeBody = "page-admin";

require_once __DIR__ . '/../../templates/header.php';

?>
    <main class="dashboard">

        <h1>Réserver une table</h1>

        <form method="post" class="formulaire-admin">

            <input type="hidden" name="csrf"
                   value="<?= $_SESSION['csrf'] ?>">

            <?php if (isset($_GET['succes'])): ?>
                <p class="succes">
                    Votre réservation a bien été enregistrée !
                </p>
            <?php endif; ?>

            <?php if ($erreur !== ''): ?>
                <p class="erreur">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php endif; ?>

            <label for="date">Date</label>
            <input type="date" id="date" name="date"
                   min="<?= date('Y-m-d') ?>" required>

            <label for="heure">Heure</label>
            <input type="time" id="heure" name="heure" required>

            <label for="personnes">Nombre de personnes</label>
            <input type="number" id="personnes" name="personnes"
                   min="1" max="6" required>

            <h2>Choisissez vos plats</h2>

            <?php foreach ($plats as $plat): ?>

                <label for="plat-<?= $plat->getIdPlat() ?>">

                    <?= htmlspecialchars($plat->getNom()) ?>

                    — <?= number_format($plat->getPrix(), 2, ',', ' ') ?> €

                </label>

                <input type="number"
                       id="plat-<?= $plat->getIdPlat() ?>"
                       name="quantites[<?= $plat->getIdPlat() ?>]"
                       min="0" max="99" value="0" required>

            <?php endforeach; ?>

            <button type="submit">Réserver ma table</button>

        </form>

    </main>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>