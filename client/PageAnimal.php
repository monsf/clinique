<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-End-Client/Back-End-Animal.php";
$id_animal = $_GET['id_animal'];
?>
<link rel="stylesheet" href="<?php echo CSS_CLIENT_URL; ?>pageAnimal.css">


<div id ="bigContainer">
<?php 
renduAnimalInfo($connexion,$id_animal);
renduMaladiAnimal($connexion,$id_animal);
renduAppointmentAnimal($connexion,$id_animal);
?>
</div>




<?php 
require_once __DIR__ . "/../footer.php";
?>