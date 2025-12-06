<?php 
session_start();
error_reporting(E_ALL);

if (empty($_SESSION['Role']) || $_SESSION['Role'] != "veterinaire") {
    header('Location: ../commun/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cssVeterinaire/headerVeterinaire.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Clinique Vétérinaire - Espace Vétérinaire</title>
</head>
<body>
<section class="contenu">
<header>
    <nav>
        <a href="index.php">
            <img src="../imageSite/logo.png" class="logo" alt="Logo Clinique">
        </a>
        
        <section class="menu">
            <ul>
                <li><a href="index.php">Tableau de bord</a></li>
                <li><a href="pagelisteanimeau.php">Animaux</a></li>
                <li><a href="pageprochainrdv.php">Mon agenda</a></li>
                <li><a href="pagedisponibilité.php">Disponibilités</a></li>
                <li><a href="pagePrendreRDV.php">Prendre RDV</a></li>
            </ul>
        </section>
        
        <section class="deconnexion">
            <a href="../commun/deconnexion.php" class="btn-deconnexion">Déconnexion</a>
        </section>
    </nav>
</header>
<main>
