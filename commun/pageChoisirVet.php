<?php 
require_once "../header.php";
require_once "../Back-End/Back-Choix-Vet.php";
require_once "../Back-End/pdo.php"
?>
<link rel="stylesheet" href="cssCommun/pageChoisirVet.css">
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
    <form name="vetchoix">
        <label for="listeTypeVet">Type de vétérinaire </label>
        <select id="listeTypeVet">
            <option value="chirurgien">Chirurgien</option>
            <option value="généraliste">Généraliste</option>
            <option value="dentiste">Dentiste</option>
        </select>
        <br><br>
        <label for="listeVet">Vétérinaire</label>
        <ul class="choix" id="listeVet">

            <a href="pageChoisirHoraire.php">
            <li class="infoVet">
                <span class="nimporteVet">N'importe</span>
            </li>
            </a>

            <?php 
            renduVetDispo($connexion); 
            ?>

        </ul>
    </form>
</section>
<?php include "../footer.php"?>
