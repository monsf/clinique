<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-Choix-Vet.php";
require_once __DIR__ . "/../Back-End/pdo.php";

if(isset($_POST['Specialisation'])){
    if($_POST['Specialisation'] !== "0"){
        $_SESSION['specia_choosen'] = $_POST['Specialisation'];
    } else {
        unset($_SESSION['specia_choosen']);
    }
    header("Location: pageChoisirVet.php");
    exit();
}
$maSpecia = $_SESSION['specia_choosen'] ?? "0";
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
    <form method="post" name="vetchoix">
        <label for="listeTypeVet">Type de vétérinaire </label>
        <select name="Specialisation" id="listeTypeVet" onchange="this.form.submit()">
            <?php 
            renduSpecialisation($connexion, $maSpecia);
            ?>
        </select>
        
        <br><br>
        <label for="listeVet">Vétérinaire</label>
        <ul class="choix" id="listeVet">
            <?php 
            if($maSpecia !== "0"){
                renduVetDispoSpecia($connexion, $maSpecia);
            }
            else{
                renduVetDispo($connexion);
            }
            ?>
        </ul>
    </form>
</section>

<?php include "../footer.php"; ?>
