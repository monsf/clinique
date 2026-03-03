<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/Back-Confirmation.php";
$id_rdv = $_GET['id_rdv'];
?>
<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageConfirmation.css">
<section class="titre-etapes">
<h1>Réservez votre créneau en quelques étapes simples</h1>
    <section class="etapes">
        <p>Vétérinaire</p>
        <hr>
        <p>Date et Heure</p>
        <hr>
        <p>Informations</p>
        <hr>
        <p>Confirmation</p>
    </section>
</section>

<section class="bloc-choix">
    <h2>Votre rendez-vous a été confirmé !</h2> 
        <h3>Résumé de votre rendez-vous</h3>

        <section class="infoRDV">
            <p>Date</p>
            <?php
            renderDate($connexion, $id_rdv);
            ?>
        </section>

        <section class="infoRDV">
            <p>Heure</p>
            <?php 
            renderHour($connexion,$id_rdv);
            ?>
        </section>

        <section class="infoRDV">
            <p>Type de consultation</p>
            <?php 
            renderMotif($connexion, $id_rdv);
            ?>
        </section>

        <section class="infoRDV">
            <p>Vétérinaire</p>
            <?php
            renderVet($connexion, $id_rdv);
            if(isset($_SESSION['User_Mail'])){
                mailing($connexion,$id_rdv);
            }
            ?>
        </section>
        <a class="btn btn-retour" href="../index.php">Retour à la page d'accueil</a>
</section>

<?php include __DIR__ . "/../footer.php"?>