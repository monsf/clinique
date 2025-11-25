<?php
require_once "../header.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/Back-Choix-Horraire.php";

if(isset($_GET['id_vet'])){
    $id_vet = (int)$_GET['id_vet'];
}



$selectedDate = isset($_GET['date']) ? $_GET['date'] : null;
?>
<link rel="stylesheet" href="cssCommun/pageChoisirHoraire.css">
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

<!--TODO : Modifier le front pour le nouveau bouton -->

<section class="bloc-choix">
    <h2>Choisissez une date et une heure</h2>
    <form name="horairechoix" method="post">
        <label for="date">Date : </label>
        <select id="date" name="date">
            <?php
            renderDispoDay($connexion,$id_vet);
            ?>
        </select>
        <input type="submit" id="valid_day_button" value="Valider la date">
        <br><br>
        <label for="choix">Crénaux disponibles :</label>
<!-- TODO : Les créneaux selon si la journée prise-->
        <ul class="choix" id="listeCrenau">
            <?php
            if($selectedDate){
                renderDispoTime($connexion, $id_vet, $selectedDate);
            } else {
                echo "<option>Pas de date sélectionnée</option>";
            }
            ?>
        </ul>
    </form>
    <a class="btn btn-retour" href="pageChoisirVet.php">Retour</a>
</section>

<?php include "../footer.php"?>
<?php
if(isset($_POST['date'])){
    header('Location: pageChoisirHoraire.php?id_vet=' . $id_vet . '&date=' . $_POST['date']);
    exit; 
}
?>
