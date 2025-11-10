<?php session_start();
error_reporting(E_ALL); ?>
<html>
    <head>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../header.css">
    <title>Clinique Vétérinaire</title>
  </head>
            <header>
                <nav>
                    <a href="index.php">
                    <img src="../imageSite\logo.png" class="logo">
                    <a>
                    <ul>
                        <li><a href="index.php">Accueil</a></li>
                        <li><a href="pageBoutique.php">Boutique</a></li>
                        <li><a href="pageContact.php">Contact</a></li>
                    </ul>
                    <section>
                        <a href="pageChoisirVet.php" class="btn btn-prendre">Prendre rendez-vous</a>
                        <a href="pageConnexion.php" class="btn btn-connexion">Se connecter</a>
                    </section>
                </nav>
    </header>
    <body>