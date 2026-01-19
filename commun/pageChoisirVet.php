<?php 
require_once "../header.php";
require_once "../Back-End/Back-Choix-Vet.php";
require_once "../Back-End/pdo.php";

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
