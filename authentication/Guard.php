<?php

class Guard
{
    public static function verifierRole(string $role): void
    {
        if (!isset($_SESSION['id_utilisateur'])) {
            header('Location: ../login.php');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== $role) {
            http_response_code(403);
            exit("Accès interdit.");
        }
    }
}

?>