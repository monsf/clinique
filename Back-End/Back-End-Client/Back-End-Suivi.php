<?php 
require_once __DIR__ . "/../pdo.php";

function getAnimalOfUser(PDO $connexion){
    $sql = "SELECT id_animal, nom, espece, race FROM Animal Where id_proprietaire = :id_proprio";
    $stmt = $connexion->prepare($sql);
    $stmt ->bindValue(":id_proprio",$_SESSION['User_ID'], PDO::PARAM_INT);
    $stmt ->execute();
    $result = $stmt->fetchAll();
    return $result;
}

function getNextAppointment(PDO $connexion, $id_animal){
    $sql = "SELECT date_rdv, heure_rdv from Rendez_Vous WHERE id_animal = :id_animal ORDER BY date_rdv ASC, heure_rdv ASC ";
    $stmt = $connexion ->prepare($sql);
    $stmt -> bindValue(":id_animal", $id_animal,PDO::PARAM_INT);
    $stmt -> execute();
    $result = $stmt->fetchAll();
    return $result;
}

function renduAnimalOfUser(PDO $connexion){
    if($_SESSION['User_ID'] != null){
        $animals = getAnimalOfUser($connexion);
        echo '<div class="Container-Animal">';
        foreach ($animals as $animal){
            $nextappointment = getNextAppointment($connexion, $animal['id_animal']);
            if($nextappointment != null ){
                echo "<a href=\"./../client/pageAnimal.php?id_animal=" . $animal['id_animal'] . "\"><div class=\"Card_Animal\"> <p>Nom : " . $animal['nom'] . "</p><br><p>Espece : " . $animal['espece'] . "</p><br><p> Race : ".$animal['race']."</p><br><p>Prochain Rendez-vous : " . $nextappointment[0]['date_rdv'] . " " . $nextappointment[0]['heure_rdv'] . "</p></div></a>";
            } else {
                echo "<a href=\"./../client/pageAnimal.php?id_animal=" . $animal['id_animal'] . "\"><div class=\"Card_Animal\"> <p>Nom : " . $animal['nom'] . "</p><br><p>Espece : " . $animal['espece'] . "</p><br><p> Race : ".$animal['race']."</p><br><p>Prochain Rendez-vous : Pas de Rendez-vous prévu </p></div></a>";
            }
        }
        echo '</div>';
    }
    else {
        header("Location: ../commun/pageConnexion.php");
    }
}




?>