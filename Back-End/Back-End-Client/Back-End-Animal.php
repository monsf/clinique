<?php 
require_once __DIR__ . "/../pdo.php";

function getAnimalInfo(PDO $connexion, $id_animal){
    $sql="SELECT nom, espece,race,date_naissance FROM Animal WHERE id_animal = :id_animal";
    $stmt = $connexion -> prepare($sql);
    $stmt->bindValue(":id_animal", $id_animal, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch();
    return $result;
}

function getMaladieAnimal(PDO $connexion, $id_animal) {
    $maladieArray = [];
    $sql = "SELECT id_maladie FROM Animal_Maladie WHERE id_animal = :id_animal";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_animal", $id_animal, PDO::PARAM_INT);
    $stmt->execute();
    $maladies = $stmt->fetchAll();
    
    foreach($maladies as $maladie){
        $sql = "SELECT nom_maladie FROM Maladie WHERE id_maladie = :id_maladie";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":id_maladie", $maladie['id_maladie'], PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch();
        $maladieArray[] = $result['nom_maladie'];
    }
    
    return $maladieArray;
}

function getAppointmentAnimal(PDO $connexion, $id_animal){
    $sql = "SELECT date_rdv,heure_rdv,motif,commentaire FROM Rendez_Vous WHERE id_animal = :id_animal";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_animal", $id_animal,PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetchAll();
    return $result;
}


function renduMaladiAnimal($connexion,$id_animal){
    $Maladies = getMaladieAnimal($connexion,$id_animal);
    echo '<div class="Div_Maladie"> <p> Votre Animal souffre des maladie suivantes : </p>';
    if($Maladies != null){
        foreach($Maladies as $Maladie){
            echo '<br> <p>' . $Maladie . '</p>';
        }
    }
    else {
        echo '<br> <p> Votre Animal est en parfaite santé ! </p> </br>';
    }
    echo "</div>";
}

function renduAppointmentAnimal(PDO $connexion, $id_animal){
    $rdvs = getAppointmentAnimal($connexion,$id_animal);
    echo '<div class="div_Appointment"><p> Votre Animal a les Prochain Rendez Vous de planifié : </p> <br>';
    foreach($rdvs as $rdv){
        if ($rdv['commentaire'] != null){
            echo '<div class="div_rdv"> <p> <strong> Le : </strong>' . $rdv['date_rdv'] . '</p> <br> <p> <strong> à : </strong> ' . $rdv['heure_rdv'] . '</p> <br> <p> <strong> Pour : </strong> ' . $rdv['motif'] .  '</p> <br> <p> <strong> Commentaire : </strong> ' . $rdv['commentaire'] . '</p> </div>';
        }
        else {
            echo '<div class="div_rdv"> <p> <strong> Le : </strong>' . $rdv['date_rdv'] . '</p> <br> <p> <strong> à : </strong> ' . $rdv['heure_rdv'] . '</p> <br> <p> <strong> Pour : </strong> ' . $rdv['motif'] .  '</p> <br> <p> <strong> Commentaire : </strong> ' . 'Aucun Commentaire ' . '</p> </div>';
        }
    }
    echo '</div>';
}

function renduAnimalInfo(PDO $connexion, $id_animal){
    $animal = getAnimalInfo($connexion,$id_animal);
    echo '<div class="InfoAnimal"> <p> Nom : '. $animal['nom'] .' </p> <br>
    <p> Espece : '. $animal['espece'] .'</p> <br>
    <p> Race : '. $animal['race'] .'</p> <br>
    <p> Date de naissance : '.$animal['date_naissance'].'</p> </div>';
}

?>