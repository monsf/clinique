<<<<<<< HEAD
<?php 
// Chemins adaptés pour quand ce fichier sera déplacé à la racine (htdocs/)
// En dev: __DIR__ . '/../config.php' | En prod: __DIR__ . '/config.php'
$configPath = file_exists(__DIR__ . '/config.php') ? __DIR__ . '/config.php' : __DIR__ . '/clinique_vet_sae_s3/config.php';
$headerPath = file_exists(__DIR__ . '/header.php') ? __DIR__ . '/header.php' : __DIR__ . '/clinique_vet_sae_s3/header.php';

require_once $configPath;
require_once $headerPath;

=======
<?php
>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
if (isset($_SESSION['role'])) {

 if ($_SESSION['role']=='admin') { 

<<<<<<< HEAD
        header('Location: ' . ADMIN_URL . 'index.php');
=======
        header('Location: admin/index.php');
>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
        exit();

    }

    if ($_SESSION['role']=='veterinaire') { 

<<<<<<< HEAD
        header('Location: ' . VETERINAIRE_URL . 'index.php');
=======
        header('Location: veterinaire/index.php');
>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
        exit();

    }

<<<<<<< HEAD
}

?>

<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>index.css">
    <section class="intro">
        <section class="contenu">
            <h1>Votre compagnon mérite les meilleurs soins</h1>
            <p>Prenez rendez-vous en ligne 24h/24 avec nos veterinaires experts. Une prise en charge rapide et personnalisée pour votre animal</p>
            <div class="btn-contenu">
                <a href="<?php echo COMMUN_URL; ?>pageChoisirVet.php" class="btn btn-prendre">Prendre rendez-vous</a>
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
<<<<<<<< HEAD:index.php
            <p><a href="<?php echo CLIENT_URL; ?>pageSuivis.php">Suivi de vos Animaux</a></p>
            <p>services 2</p>
            <p>services 3</p>
            <p>services 4</p>
            <p>services 5</p>
            <p>services 6</p>
========
            <p><a href="../client/pageSuivis.php">Suivi de vos animaux</a></p>
            <p><a href="../commun/pageBoutique.php">Boutique vitrine</a></p>
            <p><a href="../commun/pageChoisirVet.php">Prise de rendez-vous</a></p>
>>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526:commun/index.php
        </section>

<?php 
$footerPath = file_exists(__DIR__ . '/footer.php') ? __DIR__ . '/footer.php' : __DIR__ . '/../footer.php';
include $footerPath;
=======
    if ($_SESSION['role']=='client') { 

        header('Location: client/index.php');
        exit();

    }

} else { 
    header('Location: commun/index.php');
        exit();

}

>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
?>