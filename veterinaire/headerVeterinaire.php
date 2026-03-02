<?php 
session_start();
error_reporting(E_ALL);
require_once __DIR__ . '/../config.php';

if (empty($_SESSION['Role']) || $_SESSION['Role'] != "veterinaire") {
    header('Location: ' . COMMUN_URL . 'index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo CSS_VETERINAIRE_URL; ?>layoutVet.css">
    <title>Clinique vétérinaire - Espace vétérinaire</title>
</head>
<body>
<header class="vet-header">
    <div class="vet-header-inner">
        <a href="index.php" class="logo-zone">
            <img src="<?php echo IMAGES_URL; ?>logo.png" alt="Clinique vétérinaire" class="logo-img">
            <span class="logo-text">Espace vétérinaire</span>
        </a>

        <nav class="vet-nav">
            <a href="index.php">Tableau de bord</a>
            <a href="pagelisteanimeau.php">Clients</a>
            <a href="pageprochainrdv.php">Mon agenda</a>
            <a href="pagedisponibilité.php">Disponibilités</a>
            <a href="pagePrendreRDV.php">Prendre RDV</a>
        </nav>

        <a href="<?php echo COMMUN_URL; ?>deconnexion.php" class="btn-logout">Déconnexion</a>
    </div>
</header>

<main class="vet-main">
