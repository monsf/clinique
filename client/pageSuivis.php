<?php 
require_once "../header.php";
require_once "../Back-End/Back-End-Client/Back-End-Suivi.php";
?>

<link rel="stylesheet" href="./cssClient/pageSuivis.css">


<?php
renduAnimalOfUser($connexion);
renduBtnAjoutAnimal();


require_once "../footer.php";
?>