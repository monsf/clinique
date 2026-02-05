<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-Choix-Vet.php";
require_once __DIR__ . "/../Back-End/pdo.php";
?>
<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageChoisirVet.css">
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
    <h2>Choisissez un vétérinaire</h2>
    <form method="post" name="vetchoix">
        <label for="listeTypeVet">Type de vétérinaire </label>
        <select name="Specialisation" id="listeTypeVet">
            <?php 
            renduSpecialisation($connexion);
            ?>
        </select>
        <input name="Specialisation_Input" type ="submit"></input>
        <br><br>
        <label for="listeVet">Vétérinaire</label>
        <ul class="choix" id="listeVet">
            <?php 
            if(isset($_SESSION['specia_choosen'])){
                
                renduVetDispoSpecia($connexion, $_SESSION['specia_choosen']);
                unset($_SESSION['specia_choosen']);
            }
            else{
                renduVetDispo($connexion);
            }
            ?>

        </ul>
    </form>
</section>
<?php
if(isset($_POST['Specialisation_Input'])){
    if($_POST['Specialisation'] != 0){
        $_SESSION['specia_choosen'] = $_POST['Specialisation'];
        header("Location: pageChoisirVet.php");
    }
    else {
        unset($_SESSION['specia_choosen']);
        header("Location: pageChoisirVet.php");
    }
    
}

include "../footer.php"?>
