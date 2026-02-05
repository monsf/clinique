<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-End-Client/Back-End-Suivi.php";
?>

<link rel="stylesheet" href="<?php echo CSS_CLIENT_URL; ?>pageSuivis.css">


<?php
renduAnimalOfUser($connexion);
renduBtnAjoutAnimal();


require_once __DIR__ . "/../footer.php";
?>