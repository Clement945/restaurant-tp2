<?php

// Chargement du fichier .env
$env = parse_ini_file(__DIR__ . '/../.env', false, INI_SCANNER_RAW);

if ($env === false) {
    die("Impossible de charger le fichier .env");
}

// Paramètres de connexion
$host = $env['DB_HOST'];
$port = $env['DB_PORT'];
$dbname = $env['DB_NAME'];
$user = $env['DB_USER'];
$password = $env['DB_PASS'];

// Connexion à la base de données
try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données.");
}

?>