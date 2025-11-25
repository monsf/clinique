<?php 
function getMotifRDV(PDO $connexion){
    $sql = "SELECT DISTINCT motif from Rendez_Vous";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function renderMotifRDV(PDO $connexion){
    $rendez_vous = getMotifRDV($connexion);
    foreach($rendez_vous as $rdv){
        echo '<option value="'. $rdv['motif'] .'">'. $rdv['motif'] .'</option>';
    }
    echo '<option value="Other"> Autre </option>';
}

function save_Information(PDO $connexion, string $name, string $prenom, string $phone, string $mail ){
    $sql = "UPDATE Utilisateur SET nom = :name, prenom = :prenom, telephone = :phone where email = :mail";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":name",$name,PDO::PARAM_STR);
    $stmt->bindValue(":prenom",$prenom,PDO::PARAM_STR);
    $stmt->bindValue(":phone",$phone,PDO::PARAM_STR);
    $stmt->bindValue(":mail",$mail,PDO::PARAM_STR);
    $stmt->execute();
}

function save_rdv(PDO $connexion, string $motif, string $commentaire,int $id_creneau){
    $sql = "SELECT dv.date_dispo, dv.heure_debut, dv.id_veterinaire FROM Disponibilite_Veterinaire AS dv WHERE dv.id_disponibilite = :id_creneau";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_creneau", $id_creneau, PDO::PARAM_INT);
    $stmt->execute();
    $infocreneau = $stmt->fetch();
    $sql = "INSERT INTO Rendez_Vous (id_veterinaire, id_animal, date_rdv,heure_rdv,motif,commentaire,statut) VALUES 
            (:id_veto, :id_animal,:date_rdv,:heure_rdv,:motif,:commentaire,:statut)";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_veto", $infocreneau['id_veterinaire'], PDO::PARAM_INT);
    $stmt->bindValue(":id_animal", 1, PDO::PARAM_INT);
    $stmt->bindValue(":date_rdv", $infocreneau['date_dispo'], PDO::PARAM_STR);
    $stmt->bindValue(":heure_rdv", $infocreneau['heure_debut'], PDO::PARAM_STR);
    $stmt->bindValue(":motif", $motif, PDO::PARAM_STR);
    $stmt->bindValue(":commentaire", $commentaire, PDO::PARAM_STR);
    $stmt->bindValue(":statut", "prévu", PDO::PARAM_STR);
    $stmt->execute();

    $id_rdv = $connexion->lastInsertId();

    $sql="UPDATE Disponibilite_Veterinaire Set est_disponible = 0 WHERE id_disponibilite = :id_creneau";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_creneau", $id_creneau,PDO::PARAM_INT);
    $stmt->execute();

    return $id_rdv;
}
?>