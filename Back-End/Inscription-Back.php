<?php 
require_once __DIR__ . "/pdo.php";
try {

    function usedMail(PDO $connexion, $email) {
        $sql = "SELECT email FROM Utilisateur WHERE email = :email";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC); // returns array or false
    }

    function setTel($connexion, $mail, $tel){
        $sql = "UPDATE Utilisateur SET telephone = :tel WHERE email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":tel",$tel,PDO::PARAM_STR);
        $stmt->bindValue(":mail",$mail,PDO::PARAM_STR);
        $stmt->execute();
    }

    function setPrenom($connexion, $mail, $prenom){
        $sql = "UPDATE Utilisateur SET prenom = :prenom WHERE email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":prenom",$prenom,PDO::PARAM_STR);
        $stmt->bindValue(":mail",$mail,PDO::PARAM_STR);
        $stmt->execute();
    }

    function setNom($connexion, $mail, $nom){
        $sql = "UPDATE Utilisateur SET nom = :nom WHERE email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":nom",$nom,PDO::PARAM_STR);
        $stmt->bindValue(":mail",$mail,PDO::PARAM_STR);
        $stmt->execute();
    }

    function inscription(PDO $connexion, $email, $mdp) {
        $UsedMail = usedMail($connexion, $email);
        if ($UsedMail !== false) {
            throw new Exception('Mail already used', 101);
        }

        $hashed = password_hash($mdp, PASSWORD_DEFAULT);
        $sql = "INSERT INTO Utilisateur (`email`, `mot_de_passe`,`role`) VALUES (:email, :mot_de_passe,:role)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':mot_de_passe', $hashed, PDO::PARAM_STR);
        $stmt->bindValue(':role', "client", PDO::PARAM_STR);
        $stmt->execute();
    }
}
catch (Exception $e){
    echo "ERREUR : " . $e->getCode();
    echo "Message d'erreur : " . $e->getMessage();
}
?>