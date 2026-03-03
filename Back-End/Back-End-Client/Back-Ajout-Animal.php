<?php 
require_once __DIR__ . "/../pdo.php";
require_once __DIR__ . "/../Back-Choix-Horraire.php";

function getSpecie(PDO $connexion){
    $sql= "SELECT DISTINCT espece  from Animal";
    $stmt = $connexion -> prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function renderSpecie(PDO $connexion){
    $Species = getSpecie($connexion);
    foreach($Species as $specie){
        echo '<option value="'.$specie['espece'].'">'. $specie['espece'] .'</option>';
    }
}

function createAnimal(PDO $connexion, String $name,String $Specie, String $Race, String $Birthday){
    $sql = "INSERT INTO Animal (nom,espece,race,date_naissance,id_proprietaire,id_veterinaire) VALUES(:name, :Specie, :Race, :Birthday, :id_proprietaire, :id_veterinaire)";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":name",$name,PDO::PARAM_STR);
    $stmt->bindValue(":Specie", $Specie, PDO::PARAM_STR);
    $stmt->bindValue(":Race",$Race,PDO::PARAM_STR);
    $stmt->bindValue(":Birthday",$Birthday,PDO::PARAM_STR);
    if (isset($_SESSION['User_ID'])){
        $stmt->bindValue(":id_proprietaire", $_SESSION['User_ID'], PDO::PARAM_INT);
    } else {
        $stmt->bindValue(":id_proprietaire", 9, PDO::PARAM_INT);
    }
    $stmt->bindValue(":id_veterinaire", null,PDO::PARAM_NULL);
    $stmt->execute();
}
?>