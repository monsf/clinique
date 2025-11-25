<?php 
require_once "../header.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/Back-Info-Animal-RDV.php";

if (!isset($_GET['id_rdv']) || empty($_GET['id_rdv'])) {
    die("Erreur : id_rdv manquant");
}

$id_rdv = $_GET['id_rdv'];
?>
<link rel="stylesheet" href="cssCommun/pageInfoAnimalRDV.css">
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
    <h2>Entrez les informations de votre animal</h2>
    <form name="infosClient" method="POST">
        <label>Nom
        <input type="text" name="nom"/>
        </label>

        <label>Espèce
        <select name="listeEspece">
            <?php 
            renduEspeceAnimal($connexion);
            ?>
        </select>
        </label>

        <label>Race
        <input type="text" name="race"/>
        </label>

        <label>Date de naissance
        <input type="text" name="dateNaiss"/>
        </label>

        <section class="contenu">
            <a class="btn btn-retour" href="pageInfosRDV.php">Retour</a>
            <button class="btn btn-confirmer" name="Submit" type="submit">Confirmer</button>
        </section>
    </form>
</section>

<?php 
if(isset($_POST['Submit'])){
    if (!empty($_POST['nom']) && !empty($_POST['race']) && !empty($_POST['dateNaiss']) && !empty($_POST['listeEspece'])) {
        $id_animal = add_animal($connexion,$_POST['nom'],$_POST['race'], $_POST['dateNaiss'], $_POST['listeEspece']);
        addAnimalRDV($connexion,$id_rdv,$id_animal);
        header("Location: pageConfirmation.php?id_rdv=". $id_rdv);
        exit();
    }
}

include "../footer.php"?>