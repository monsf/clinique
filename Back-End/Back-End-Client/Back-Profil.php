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


?>
