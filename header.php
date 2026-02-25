<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
require_once __DIR__ . '/config.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role']=='admin') { 
        header('Location: ' . ADMIN_URL . 'index.php');
        exit();
    }

    if ($_SESSION['role']=='veterinaire') { 
        header('Location: ' . VETERINAIRE_URL . 'index.php');
        exit();
    }
} 
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
    <meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo BASE_PATH; ?>header.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <title>Clinique Vétérinaire</title>
  </head>
        <body>
            <header>
                <nav>
                    <a href="<?php echo BASE_PATH; ?>index.php">
                    <img src="<?php echo IMAGES_URL; ?>logo.png" class="logo">
                    </a>
                    <section class="menu"> 
                    <ul>
                        <li><a href="<?php echo BASE_PATH; ?>index.php">Accueil</a></li>

                        <?php if (isset($_SESSION['role']) && $_SESSION['role']=='client') { ?>

                        <li><a href="<?php echo CLIENT_URL; ?>pageSuivis.php">Vos animaux</a></li>

                        <?php } ?>

                        <li><a href="<?php echo COMMUN_URL; ?>pageBoutique.php">Boutique</a></li>
                        <li><a href="<?php echo COMMUN_URL; ?>pageContact.php">Contact</a></li>
                    </ul>
                    </section>
                    <section>
                        <a href="<?php echo COMMUN_URL; ?>pageChoisirVet.php" class="btn btn-prendre">Prendre rendez-vous</a>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role']=='client') { ?>

                        <a href="<?php echo CLIENT_URL; ?>pageProfil.php" class="btn btn-profil">Profil</a>
                        <a href="<?php echo COMMUN_URL; ?>deconnexion.php" class="btn btn-deconnexion">Déconnexion</a>

                        <?php } else { ?>
                        <a href="<?php echo COMMUN_URL; ?>pageConnexion.php" class="btn btn-connexion">Se connecter</a>

                        <?php } ?>
                    </section>
                </nav>
    </header>
    <main>
