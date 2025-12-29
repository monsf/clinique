<?php 
require_once "../header.php";
require_once "../Back-End/Back-End-Client/Back-Ajout-Animal.php"
?>

<h1>Ajout de votre animal</h1>
<form>
    <label for="Name">Nom :</label> <br>
    <input name="Name"><br>
    <label for="Race">Race :</label><br>
    <input name="Race">
    <label for="Birthday">Date de Naissance :</label><br>
    <input name="Birthday">
    <label for="Specie">Espece</label>
    <select name="Specie">
        <?php 
            renderSpecie($connexion);
        ?>
    </select>
</form>




<?php 
require_once "../footer.php";
?>