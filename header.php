<?php session_start();
error_reporting(E_ALL);
if (isset($_SESSION['role'])) {

 if ($_SESSION['role']=='admin') { 

        header('Location: ../admin/index.php');
        exit();

    }

    if ($_SESSION['role']=='veterinaire') { 

        header('Location: ../veterinaire/index.php');
        exit();

    }

} ?>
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
                        <li><a href="../commun/index.php">Accueil</a></li>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role']=='client') { ?>

                        <li><a href="../client/pageSuivis.php">Vos animaux</a></li>

                        <?php } ?>

                        <li><a href="../commun/pageBoutique.php">Boutique</a></li>
                        <li><a href="../commun/pageContact.php">Contact</a></li>
                    </ul>
                    </section>
                    <section>
                        <a href="../commun/pageChoisirVet.php" class="btn btn-prendre">Prendre rendez-vous</a>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role']=='client') { ?>

                        <a href="../client/pageProfil.php" class="btn btn-profil">Profil</a>
                        <a href="../commun/deconnexion.php" class="btn btn-deconnexion">Déconnexion</a>

                        <?php } else { ?>
                        <a href="../commun/pageConnexion.php" class="btn btn-connexion">Se connecter</a>

                        <?php } ?>
                    </section>
                </nav>
    </header>
    <main>
