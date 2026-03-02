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
                echo "<a href=\"./PageAnimal.php?id_animal=" . $animal['id_animal'] . "\"><div class=\"Card_Animal\"> <p><strong>Nom : </strong>" . $animal['nom'] . "</p><br><p><strong>Espece : </strong>" . $animal['espece'] . "</p><br><p> <strong> Race : </strong>".$animal['race']."</p><br><p><strong> Prochain Rendez-vous : </strong>" . $nextappointment[0]['date_rdv'] . " " . $nextappointment[0]['heure_rdv'] . "</p></div></a>";
            } else {
                echo "<a href=\"./PageAnimal.php?id_animal=" . $animal['id_animal'] . "\"><div class=\"Card_Animal\"> <p><strong>Nom : </strong> " . $animal['nom'] . "</p><br><p><strong>Espece : </strong>" . $animal['espece'] . "</p><br><p> <strong> Race : </strong> ".$animal['race']."</p><br><p><strong> Prochain Rendez-vous : </strong> Pas de Rendez-vous prévu </p></div></a>";
            }
        }
        echo '</div>';
    }
    else {
        header("Location: ../commun/pageConnexion.php");
    }
}

function renduBtnAjoutAnimal(){
<<<<<<< HEAD
    echo "<a id=Ajout href=\"./PageAjoutAnimal.php\"> <div class=\"Card_Animal btn btn-confirmer\"> <p> + Ajouter un Animal </p> </div></a>";
=======
    echo "<a id=Ajout href=\"./../client/pageAjoutAnimal.php\"> <div class=\"Card_Animal btn btn-confirmer\"> <p> Ajouter un Animal </p> </div></a>";
>>>>>>> 35562c48b16a30a48d07fe83ac897c73ed2c9526
}

 



?>