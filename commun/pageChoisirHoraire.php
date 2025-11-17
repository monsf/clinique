<?php
require_once "../header.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/Back-Choix-Horraire.php";

if(isset($_GET['id_vet'])){
    $id_vet = (int)$_GET['id_vet'];
}?>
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

<section class="bloc-choix">
    <h2>Choisissez une date et une heure</h2>
    <form name="horairechoix">
        <label for="date">Date : </label>
        <select id="date">
            <?php
            renderDispoDay($connexion,$id_vet);
            ?>
        </select>
        <br><br>
        <label for="choix">Crénaux disponibles :</label>
<!-- TODO : Les créneaux selon si la journée prise-->
        <ul class="choix" id="listeCrenau">

            <a href="pageInfoRDV.php">
            <li class="crenau">14h30</li>
            </a>
        

            <a href="pageInfoRDV.php">
            <li class="crenau">15h10</li>
            </a>

            <a href="pageInfoRDV.php">
            <li class="crenau">15h45</li>
            </a>

            <a href="pageInfoRDV.php">
            <li class="crenau">16h00</li>
            </a>

            <a href="pageInfoRDV.php">
            <li class="crenau">17h10</li>
            </a>

            <a href="pageInfoRDV.php">
            <li class="crenau">18h10</li>
            </a>
        </ul>
    </form>
    <a class="btn btn-retour" href="pageChoisirVet.php">Retour</a>
</section>
<?php include "../footer.php"?>