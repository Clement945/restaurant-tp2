<?php

require_once __DIR__ . '/config/database.php';

// Récupération du mot de passe depuis le fichier .env
$motDePasse = $env['ADMIN_PASSWORD'];

// Hachage du mot de passe
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

// Mise à jour du compte administrateur
$sql = "UPDATE utilisateur
        SET mot_de_passe_hash = :hash
        WHERE nom_utilisateur = :nom AND role = 'admin'";

$requete = $pdo->prepare($sql);

$requete->execute([
    'hash' => $hash,
    'nom' => $env['ADMIN_USERNAME']
]);

if ($requete->rowCount() > 0) {
    echo "Compte administrateur configuré avec succès.";
} else {
    echo "Compte administrateur introuvable.";
}

?>