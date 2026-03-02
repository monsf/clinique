<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-End-Client/Back-End-Suivi.php";
?>

<link rel="stylesheet" href="<?php echo CSS_CLIENT_URL; ?>pageSuivis.css">


<?php
$animals_count = count(getAnimalOfUser($connexion));
echo "<h1>Mes Animaux <span class=\"compteur-animaux\">$animals_count</span></h1>";
renduAnimalOfUser($connexion);
renduBtnAjoutAnimal();


<<<<<<< HEAD
require_once __DIR__ . "/../footer.php";
=======

require_once "../footer.php";
>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
?>