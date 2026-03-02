<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-End-Client/Back-Ajout-Animal.php";
?>

<link rel="stylesheet" href="<?php echo CSS_CLIENT_URL; ?>pageAjoutAnimal.css">

<h1>Ajout de votre animal</h1>

<form method="post">
    <label for="Name">Nom :</label> <br>
    <input type="text" required name="Name"><br>
    <label for="Race">Race :</label><br>
    <input type="text" required name="Race">
    <label  for="Birthday">Date de Naissance :</label><br>
    <input type="Date" required name="Birthday">
    <label for="Specie">Espece</label>
    <select required name="Specie">
        <?php 
            renderSpecie($connexion);
        ?>
    </select><br>
    <input name="validation" class="btn btn-confirmer" type="submit">
</form>




<?php 
if(isset($_POST['validation'])){
    createAnimal($connexion,$_POST['Name'],$_POST['Specie'], $_POST['Race'],$_POST['Birthday']);
    header("Location: pageSuivis.php");
    exit();
}
require_once __DIR__ . "/../footer.php";
?>