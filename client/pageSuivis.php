<?php 
require_once "../header.php";
require_once "../Back-End/Back-End-Client/Back-End-Suivi.php";
?>

<link rel="stylesheet" href="./cssClient/pageSuivis.css">


<?php
$animals_count = count(getAnimalOfUser($connexion));
echo "<h1>Mes Animaux <span class=\"compteur-animaux\">$animals_count</span></h1>";
renduAnimalOfUser($connexion);
renduBtnAjoutAnimal();



require_once "../footer.php";
?>