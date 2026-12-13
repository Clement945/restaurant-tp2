<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../authentication/Auth.php';

$utilisateurDao = new UtilisateurDao($pdo);
$auth = new Auth($utilisateurDao);

$auth->deconnexion();

header('Location: index.php');
exit;

?>