<?php 
require_once "../header.php";
require_once "../Back-End/Back-End-Client/Back-End-Animal.php";
$id_animal = $_GET['id_animal'];
?>
<link rel="stylesheet" href="./cssClient/pageAnimal.css">


<div id ="bigContainer">
<?php 
renduAnimalInfo($connexion,$id_animal);
renduMaladiAnimal($connexion,$id_animal);
renduAppointmentAnimal($connexion,$id_animal);
?>
</div>




<?php 
require_once "../footer.php";
?>