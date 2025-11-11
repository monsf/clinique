<?php session_start();
error_reporting(E_ALL); ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../header.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <title>Clinique Vétérinaire</title>
  </head>
        <body>
            <header>
                <nav>
                    <a href="index.php">
                    <img src="../imageSite\logo.png" class="logo">
                    </a>
                    <section class="menu"> 
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="pageBoutique.php">Boutique</a></li>
                        <li><a href="pageContact.php">Contact</a></li>
                    </ul>
                    </section>
                    <section>
                        <a href="pageChoisirVet.php" class="btn btn-prendre">Prendre rendez-vous</a>
                        <a href="pageConnexion.php" class="btn btn-connexion">Se connecter</a>
                    </section>
                </nav>
    </header>
    <main>
