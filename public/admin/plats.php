<?php

session_start();

require_once __DIR__ . '/../../authentication/Guard.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/Dao/PlatDao.php';
require_once __DIR__ . '/../../src/Dao/CategorieDao.php';

Guard::verifierRole('admin');

$platDao = new PlatDao($pdo);
$categorieDao = new CategorieDao($pdo);

$categories = $categorieDao->trouverTous();

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix = $_POST['prix'] ?? '';
    $idCategorie = (int) ($_POST['categorie'] ?? 0);

    if ($nom === '' || !is_numeric($prix) || $prix <= 0) {

        $erreur = "Veuillez remplir correctement les champs.";

    } elseif (!$categorieDao->trouverParId($idCategorie)) {

        $erreur = "Veuillez choisir une catégorie valide.";

    } else {

        $plat = new Plat(
            0,
            $nom,
            $description,
            (float) $prix,
            $idCategorie
        );

        if ($platDao->ajouter($plat)) {
            header('Location: plats.php?succes=1');
            exit;
        } else {
            $erreur = "Impossible d'ajouter le plat.";
        }
    }
}

$plats = $platDao->trouverTous();

?>

<?php

$titrePage = "Gestion des plats - Saveur";
$classeBody = "page-admin";

require_once __DIR__ . '/../../templates/header.php';

?>

    <main class="dashboard">

        <h1>Gestion des plats</h1>

        <form method="post" class="formulaire-admin">

            <h2>Ajouter un plat</h2>

            <?php if (isset($_GET['succes'])): ?>
                <p class="succes">Plat ajouté avec succès !</p>
            <?php endif; ?>

            <?php if ($erreur !== ''): ?>
                <p class="erreur">
                    <?= htmlspecialchars($erreur) ?>
                </p>
            <?php endif; ?>

            <label for="nom">Nom du plat</label>
            <input type="text" id="nom" name="nom"
                   maxlength="100" required>

            <label for="description">Description</label>
            <textarea id="description" name="description"
                      rows="4"></textarea>

            <label for="prix">Prix (€)</label>
            <input type="number" id="prix" name="prix"
                   min="0.01" step="0.01" required>

            <label for="categorie">Catégorie</label>

            <select id="categorie" name="categorie" required>

                <option value="">Sélectionnez une catégorie</option>

                <?php foreach ($categories as $categorie): ?>

                    <option value="<?= $categorie->getIdCategorie() ?>">
                        <?= htmlspecialchars($categorie->getNom()) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Ajouter le plat</button>

        </form>

        <h2>Liste des plats</h2>

        <div class="tableau-conteneur">

            <table class="tableau-admin">

                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($plats as $plat): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($plat->getNom()) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($plat->getDescription() ?? '') ?>
                            </td>

                            <td>
                                <?= number_format($plat->getPrix(), 2, ',', ' ') ?> €
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </main>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>