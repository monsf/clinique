<?php
require_once __DIR__ . "/../pdo.php";


function getUserInfo(PDO $connexion){
$sql = "SELECT nom,prenom,email,telephone FROM Utilisateur Where id_utilisateur = :idUser";
$stmt = $connexion->prepare($sql);
$stmt ->bindValue(":idUser", $_SESSION['User_ID'], PDO::PARAM_INT);
$stmt -> execute();
$result = $stmt->fetch();
return $result;
}

function renduUserInfo(PDO $connexion){
    $user = getUserInfo($connexion);
    echo "<p><strong> Prénom : </strong>" . $user['prenom'] . "</p> <br> <p> <strong> Nom : </strong>" . $user['nom'] . "</p><br><p> <strong> Email : </strong> " . $user['email'] . "</p><br><p> <strong> Téléphone : </strong> ". $user['telephone']."</p>";
}

function supprimer_compte(PDO $connexion){
    $id_user = $_SESSION['User_ID'];

    // 1. D'abord récupérer les animaux pour nettoyer leurs dépendances
    $sql = "SELECT id_animal from Animal Where id_proprietaire = :id_user";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
    $stmt->execute();
    $animals = $stmt->fetchAll();

    // 2. Supprimer les dépendances des animaux (Rendez-vous, Maladies)
    foreach($animals as $animal){
        $id_animal_courant = $animal['id_animal']; // Récupérer l'ID du tableau

        $sql = "DELETE FROM Animal_Maladie WHERE id_animal = :id_animal";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":id_animal", $id_animal_courant, PDO::PARAM_INT);
        $stmt->execute();

        // Correction de la typo id_animla -> id_animal
        $sql= "DELETE FROM Rendez_Vous WHERE id_animal = :id_animal";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":id_animal", $id_animal_courant, PDO::PARAM_INT);
        $stmt->execute();
    }

    // 3. Maintenant on peut supprimer les animaux
    $sql = "DELETE FROM Animal Where id_proprietaire = :id_user";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
    $stmt->execute();

    // 4. Supprimer les autres données liées à l'utilisateur
    $sql = "DELETE FROM Notification Where id_utilisateur = :id_user";
    $stmt = $connexion ->prepare($sql);
    $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
    $stmt->execute();

    $sql = "DELETE FROM Commande Where id_client = :id_user";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
    $stmt->execute();

    // 5. ENFIN, on supprime l'utilisateur (le parent)
    $sql = "DELETE FROM Utilisateur Where id_utilisateur = :id_user";
    $stmt = $connexion -> prepare($sql);
    $stmt->bindValue(":id_user", $id_user, PDO::PARAM_INT);
    $stmt->execute();
    session_destroy();
}

function modif_account(PDO $connexion,String $prenom, String $nom, String $email, String $tel){
    $sql="UPDATE Utilisateur SET nom = :nom, prenom = :prenom, email=:email, telephone =:tel WHERE id_utilisateur = :id_user";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":nom",$nom,PDO::PARAM_STR);
    $stmt->bindValue(":prenom", $prenom,PDO::PARAM_STR);
    $stmt->bindValue(":email", $email, PDO::PARAM_STR);
    $stmt->bindValue(":tel",$tel,PDO::PARAM_STR);
    $stmt->bindValue(":id_user", $_SESSION['User_ID'], PDO::PARAM_INT);
    $stmt->execute();
    $_SESSION['User_Name'] = $nom;
    $_SESSION['User_prenom'] = $prenom;
    $_SESSION['User_Mail'] = $email;
    $_SESSION['User_phone'] = $tel;
}

function getRDVPrevus(PDO $connexion, int $id){
    $sql="SELECT RV.id_rendezvous, RV.date_rdv, RV.heure_rdv, RV.motif, RV.commentaire, RV.statut, 
                an.nom AS nom_animal, u.nom AS nom_veterinaire 
                FROM Rendez_Vous AS RV 
                LEFT JOIN Animal AS an ON RV.id_animal = an.id_animal 
                LEFT JOIN Utilisateur AS u ON RV.id_veterinaire = u.id_utilisateur 
                WHERE an.id_proprietaire = :id_user AND RV.statut = 'prévu'
                ORDER BY RV.date_rdv ASC, RV.heure_rdv ASC";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":id_user", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
}

function getHistoRDV(PDO $connexion, int $id) {
    $sql="SELECT RV.date_rdv, RV.heure_rdv, RV.motif, RV.commentaire, RV.statut, 
                an.nom AS nom_animal, u.nom AS nom_veterinaire 
                FROM Rendez_Vous AS RV 
                LEFT JOIN Animal AS an ON RV.id_animal = an.id_animal 
                LEFT JOIN Utilisateur AS u ON RV.id_veterinaire = u.id_utilisateur 
                WHERE an.id_proprietaire = :id_user AND RV.statut != 'prévu'
                ORDER BY RV.date_rdv DESC, RV.heure_rdv DESC";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":id_user", $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
}

function renduHistoRDV(PDO $connexion, int $id){
    $rdvs = getHistoRDV($connexion,$id);
    echo '<div class ="all_rdv"> <h2><strong>Historique des rendez-Vous</strong></h2>';
    if($rdvs == null){
        echo '<p>Aucun Rendez Vous trouver</p>';
    } else {
        foreach($rdvs as $rdv) {
            if ($rdv['commentaire'] != null){
                echo '<div class="rdv">
                    <p> Date : '.$rdv['date_rdv'].' Heure du RDV : '. $rdv['heure_rdv'].' Motif : '. $rdv['motif'].' commentaire : '.$rdv['commentaire'].' Nom de l\'animal : '. $rdv['nom_animal'].' Nom du Veterinaire : '.$rdv['nom_veterinaire'].'</p> <form method="GET"><button>Annuler</button></form>
                    </div>';
            }
            else {
                echo '<div class="rdv">
                    <p> <strong>Date :</strong> '.$rdv['date_rdv'].'<br> <strong>Heure du RDV :</strong> '. $rdv['heure_rdv'].'<br> <strong>Motif :</strong> '. $rdv['motif'].'<br> <strong>Nom de l\'animal :</strong> '. $rdv['nom_animal'].'<br> <strong>Nom du Veterinaire :</strong> '.$rdv['nom_veterinaire'].'</p>
                    </div>';
            }
        }
    }
    
    echo '</div>';
}

function annulerRDV(PDO $connexion, int $id_rdv){
    $sql ="UPDATE Disponibilite_Veterinaire as DV RIGHT JOIN Rendez_Vous AS RV 
    ON RV.heure_rdv = DV.heure_debut AND RV.id_veterinaire = DV.id_veterinaire AND DV.date_dispo = RV.date_rdv
    SET DV.est_disponible = 1 WHERE RV.id_rendezvous =:idrdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":idrdv",$id_rdv,PDO::PARAM_INT);
    $stmt->execute();
    $sql="DELETE FROM Rendez_Vous WHERE id_rendezvous = :idrdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":idrdv", $id_rdv,PDO::PARAM_INT);
    $stmt->execute();
}



function renduRDVPrevu(PDO $connexion, int $id){
    $rdvs = getRDVPrevus($connexion,$id);
    echo '<div class ="all_rdv"> <h2><strong>Rendez-Vous à venir</strong></h2>';
    if($rdvs == null){
        echo '<p>Aucun Rendez Vous trouver</p>';
    } else {
        foreach($rdvs as $rdv) {
            if ($rdv['commentaire'] != null){
                echo '<div class="rdv">
                    <p><strong> Date :</strong> '.$rdv['date_rdv'].'<br> <strong>Heure du RDV :</strong> '. $rdv['heure_rdv'].'<br><strong> Motif :</strong> '. $rdv['motif'].' <br><strong>commentaire :</strong> '.$rdv['commentaire'].' <br><strong>Nom de l\'animal : </strong>'. $rdv['nom_animal'].' <br><strong>Nom du Veterinaire :</strong> '.$rdv['nom_veterinaire'].'</p>
                    <form method="POST">
                    <input type="hidden" name="id_rdv_annuler" value="'. $rdv['id_rendezvous'] .'" >
                    <input class="btn btn-retour" name="Annulation" Value="Annuler"  type="submit">
                    </form>
                    </div>';
            }
            else {
                echo '<div class="rdv">
                    <p> <strong>Date :</strong> '.$rdv['date_rdv'].'<br> <strong>Heure du RDV :</strong> '. $rdv['heure_rdv'].'<br> <strong>Motif :</strong> '. $rdv['motif'].'<br> <strong>Nom de l\'animal :</strong> '. $rdv['nom_animal'].'<br> <strong>Nom du Veterinaire :</strong> '.$rdv['nom_veterinaire'].'</p>
                    <form method="POST">
                    <input type="hidden" name="id_rdv_annuler" value="'. $rdv['id_rendezvous'] .'" >
                    <input class="btn btn-retour" name="Annulation" Value="Annuler" type="submit"> 
                    </form>
                    </div>';
            }
        }
    }

    echo '</div>';
}


?>
