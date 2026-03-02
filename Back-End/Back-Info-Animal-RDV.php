<?php 

function getEspeceAnimal(PDO $connexion){
    $sql = "SELECT DISTINCT espece from Animal";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function renduEspeceAnimal(PDO $connexion){
    $Species = getEspeceAnimal($connexion);
    foreach($Species as $specie){
        echo '<option value="'.$specie['espece'] .'"> ' . $specie['espece'] .'</option>';
    }
}

function add_animal(PDO $connexion, $Nom, $race, $date_naissance, $espece){
    // Accepter les formats : aaaa-mm-jj (input date HTML) ou jj/mm/aaaa
    $date_sql = $date_naissance;
    
    // Si le format est jj/mm/aaaa, convertir en aaaa-mm-jj
    if (strpos($date_naissance, '/') !== false) {
        $date = DateTime::createFromFormat('d/m/Y', $date_naissance);
        if ($date === false) {
            throw new Exception('Format de date invalide (attendu: jj/mm/aaaa)');
        }
        $date_sql = $date->format('Y-m-d');
    } else {
        // Vérifier que le format aaaa-mm-jj est valide
        $date = DateTime::createFromFormat('Y-m-d', $date_naissance);
        if ($date === false) {
            throw new Exception('Format de date invalide');
        }
    }
    
    $sql = "SELECT id_animal FROM Animal WHERE race = :race AND date_naissance = :date_naissance AND espece = :espece AND nom = :nom";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":date_naissance", $date_sql, PDO::PARAM_STR);
    $stmt->bindValue(":race", $race, PDO::PARAM_STR);
    $stmt->bindValue(":espece", $espece, PDO::PARAM_STR);
    $stmt->bindValue(":nom", $Nom, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetch();
    if($result !== false){
        return $result['id_animal'];
    }
    else {
        // Insert l'animal (id_veterinaire sera NULL par défaut)
        $sql = "INSERT INTO Animal (nom, espece, race, date_naissance, id_proprietaire) VALUES (:nom, :espece, :race, :date_naissance, :id_proprio)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":date_naissance", $date_sql, PDO::PARAM_STR);
        $stmt->bindValue(":race", $race, PDO::PARAM_STR);
        if (isset($_SESSION['User_ID'])){
            $stmt->bindValue(":id_proprio",$_SESSION['User_ID'], PDO::PARAM_INT);
        } else {
            $stmt->bindValue(":id_proprio", 9,PDO::PARAM_INT);
        }
        $stmt->bindValue(":espece", $espece, PDO::PARAM_STR);
        $stmt->bindValue(":nom", $Nom, PDO::PARAM_STR);
        $stmt->execute();
        return $connexion->lastInsertId();
    }
}

function addAnimalRDV(PDO $connexion, int $id_rdv, int $id_animal){
    $sql="UPDATE Rendez_Vous SET id_animal = :id_animal WHERE id_rendezvous = :id_rdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_rdv", $id_rdv, PDO::PARAM_INT);
    $stmt->bindValue(":id_animal", $id_animal, PDO::PARAM_INT);
    $stmt->execute();
}

function getAnimalUser(PDO $connexion, int $id_user){
    $sql="SELECT id_animal, nom FROM Animal Where id_proprietaire = :id_User";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_User", $id_user,PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function renderAnimalSelect(PDO $connexion, int $id_user){
    $Animals = getAnimalUser($connexion,$id_user);
    echo '<select name="Animals">';
    foreach($Animals as $animal){
        echo '<option value="'. $animal['id_animal'] .'">'. $animal['nom'] .'</option>';
    }
    echo '</select>';
}

?>