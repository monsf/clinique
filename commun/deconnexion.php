<?php
session_start();
require_once __DIR__ . '/../config.php';

// Détruit toutes les variables de session
$_SESSION = [];

// Détruit la session côté serveur
session_destroy();

// Redirige vers la page d'accueil (chemin relatif depuis /commun/)
header("Location: ../index.php");
exit;

?>