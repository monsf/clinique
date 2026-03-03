<?php require_once "header.php";
if (isset($_SESSION['role'])) {

 if ($_SESSION['role']=='admin') { 

        header('Location: ../admin/index.php');
        exit();

    }

    if ($_SESSION['role']=='veterinaire') { 

        header('Location: ../veterinaire/index.php');
        exit();

    }

}

?>

<link rel="stylesheet" href="./commun/cssCommun/index.css">
    <section class="intro">
        <section class="contenu">
            <h1>Votre compagnon mérite les meilleurs soins</h1>
            <p>Prenez rendez-vous en ligne 24h/24 avec nos veterinaires experts. Une prise en charge rapide et personnalisée pour votre animal</p>
            <div class="btn-contenu">
                <a href="./commun/pageChoisirVet.php" class="btn btn-prendre">Prendre rendez-vous</a>
                <a href="#services" class="btn btn-dec">Découvrir nos services</a>
            </div>
        </section>
    </section>

    <section class="pourquoi">
        <h1>Pourquoi choisir notre clinique ?</h1>
        <p>Une approche moderne et bienveillante pour le bien-être de vos animaux</p>
    </section>
    <section class="elem">
        <section class="bloc-elem">
            <h2>Prise de RDV 24h/24</h2>
            <p>Réservez votre créneau en quelques clics, à toute heure. Confirmation immédiate par SMS.</p>
        </section>
        <section class="bloc-elem">
            <h2>Equipe d’expert</h2>
            <p>Vétérinaires diplômés et passionnés, spécialisés dans tous types d'animaux de compagnie</p>
        </section>
        <section class="bloc-elem">
            <h2>Soins personnalisés</h2>
            <p>Chaque animal est unique. Nous adaptons nos soins à ses besoins spécifiques et à votre budget.</p>
        </section>
        </section>

        <section class="services" id="services">
        <h1>Nos services</h1>
        <p>Une game complète de soins vétérinaires</p>
        </section>

        <section class="serv">
            <p><a href="client/pageSuivis.php">Suivi de vos animaux</a></p>
            <p><a href="commun/pageBoutique.php">Boutique vitrine</a></p>
            <p><a href="commun/pageChoisirVet.php">Prise de rendez-vous</a></p>
        </section>

<?php include "footer.php"?>