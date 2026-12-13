<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Dao/CategorieDao.php';
require_once __DIR__ . '/../src/Dao/PlatDao.php';

$categorieDao = new CategorieDao($pdo);
$platDao = new PlatDao($pdo);

$categories = $categorieDao->trouverTous();

$titrePage = "Restaurant Saveur";

require_once __DIR__ . '/../templates/header.php';

?>

<main>

    <!-- ACCUEIL -->

    <section id="accueil">

        <h1>SAVEUR</h1>

        <p>
            Un voyage culinaire à travers la cuisine française moderne
        </p>

    </section>

    <!-- NOTRE HISTOIRE -->

    <section id="histoire">

        <div class="contenu">

            <h2 class="titre-section">Notre Histoire</h2>

            <p class="intro-histoire">
                Niché au cœur de la ville, Saveur apporte l’essence
                de l’art culinaire français à votre table.
                Notre engagement envers l’excellence se reflète
                dans chaque plat que nous servons, alliant techniques
                traditionnelles et innovation moderne.
            </p>

            <div class="photos-histoire">

                <img src="./assets/img/paysage.jpg"
                     alt="Rivière bordée de sapins et de montagnes"
                     loading="lazy">

                <img src="./assets/img/tarte.jpg"
                     alt="Tarte aux myrtilles et aux framboises"
                     loading="lazy">

            </div>

        </div>

    </section>

    <!-- MENU DYNAMIQUE -->

    <section id="menu">

        <div class="contenu">

            <h2 class="titre-section">Menu</h2>

            <?php foreach ($categories as $categorie): ?>

                <?php

                $plats = $platDao->trouverParCategorie(
                    $categorie->getIdCategorie()
                );

                ?>

                <?php if (!empty($plats)): ?>

                    <section class="categorie-menu">

                        <h3>
                            <?= htmlspecialchars($categorie->getNom()) ?>
                        </h3>

                        <?php foreach ($plats as $plat): ?>

                            <article class="plat">

                                <div>

                                    <h4>
                                        <?= htmlspecialchars($plat->getNom()) ?>
                                    </h4>

                                    <p>
                                        <?= htmlspecialchars($plat->getDescription() ?? '') ?>
                                    </p>

                                </div>

                                <span class="prix">
                                    <?= number_format($plat->getPrix(), 2, ',', ' ') ?> €
                                </span>

                            </article>

                        <?php endforeach; ?>

                    </section>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    </section>

    <!-- RESERVATIONS -->

    <section id="reservations">

        <div class="contenu">

            <h2 class="titre-section">Réservations</h2>

            <p class="intro-reservation">
                Pour les réservations, veuillez nous appeler
                ou réserver en ligne
            </p>

            <div class="infos-reservation">

                <div>

                    <h3>Contact</h3>

                    <p>
                        <a href="tel:+15551234567">
                            +1 (555) 123-4567
                        </a>
                        <br>
                        <a href="mailto:info@saveur.com">
                            info@saveur.com
                        </a>
                    </p>

                </div>

                <div>

                    <h3>Horaires</h3>

                    <p>
                        Mardi - Dimanche
                        <br>
                        17h30 - 22h00
                    </p>

                </div>

            </div>

        <div class="bouton-reservation">

    <?php if (($_SESSION['role'] ?? '') === 'client'): ?>

        <a href="client/reserver.php">
            Réserver une table
        </a>

    <?php elseif (($_SESSION['role'] ?? '') === 'admin'): ?>

        <a href="admin/reservations.php">
            Gérer les réservations
        </a>

    <?php else: ?>

        <a href="login.php">
            Se connecter pour réserver
        </a>

    <?php endif; ?>

</div>


        </div>

    </section>

</main>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>