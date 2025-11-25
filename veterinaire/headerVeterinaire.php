<?php session_start();
error_reporting(E_ALL); 
if (empty($_SESSION['role']) || $_SESSION['role']!='veterinaire') { 

header('Location: ../commun/index.php');
        exit();

    }
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cssAdmin/headerAdmin.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <title>Clinique Vétérinaire</title>
  </head>
        <body>

<section class="contenu">

    <header>
        <nav>
            <a href="index.php">
                <img src="../imageSite/logo.png" class="logo">
            </a>

            <section class="menu"> 
                <ul>
                    
                    <li><a href="pagelisteanimeau.php">Voir les animeau</a></li>
                    <li><a href="pageprochainrdv.php">Voir mon agenda</a></li>
                    <li><a href="pagedisponibilité.php">Gérer mes disponibilité</a></li>
                </ul>
            </section>

            <section class="deconnexion">
                <a href="../commun/deconnexion.php" class="btn btn-deconnexion">
                    Déconnexion
                </a>
            </section>
        </nav>
    </header>

    <main>
