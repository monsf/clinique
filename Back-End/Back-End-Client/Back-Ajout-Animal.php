<?php 
require_once __DIR__ . "/../pdo.php";

function getSpecie(PDO $connexion){
    $sql= "SELECT espece from Animal";
    $stmt = $connexion -> prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function renderSpecie(PDO $connexion){
    $Species = getSpecie($connexion);
    foreach($Species as $specie){
        echo '<option value="'.$specie.'">'. $specie .'</option>';
    }
}
?>