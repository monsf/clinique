<?php 
session_start();
error_reporting(E_ALL);
require_once __DIR__ . '/../config.php';

if (empty($_SESSION['role']) || $_SESSION['role']!='admin') { 

header('Location: ' . COMMUN_URL . 'index.php');
        exit();

    }
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo CSS_ADMIN_URL; ?>headerAdmin.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <title>Clinique Vétérinaire - Espace Administrateur</title>
  </head>
        <body>

<section class="contenu">

    <header>
        <nav>
            <a href="index.php">
                <img src="<?php echo IMAGES_URL; ?>logo.png" class="logo">
            </a>

            <section class="menu"> 
                <ul>
                    <li><a href="index.php">Tableau de bord</a></li>
                    <li><a href="pageCalendrier.php">Calendrier</a></li>
                    <li><a href="pageGererEquipe.php">Gérer l'équipe</a></li>
                    <li><a href="pageGererBoutique.php">Gérer la boutique</a></li>
                    <li><a href="pageListeClient.php">Clients</a></li>
                </ul>
            </section>

            <section class="deconnexion">
                <a href="<?php echo COMMUN_URL; ?>deconnexion.php" class="btn btn-deconnexion">
                    Déconnexion
                </a>
            </section>
        </nav>
    </header>

    <main>
