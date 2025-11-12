<?php 
try {

    function usedMail(PDO $connexion,$email){
        $sql = "SELECT email from Utilisateur as User where User.email = :email";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    function inscription(PDO $connexion,$email,$mdp){
        $UsedMail = usedMail($connexion,$email);
        if($UsedMail != null){
            throw new Exception('Mail already Used',101);
        }
        $mdp = password_hash($mdp, PASSWORD_DEFAULT);
        $sql = "INSERT INTO Utilisateur ('email', 'mot_de_passe') values ('$email', '$mdp')"; 
        $stmt = $connexion->prepare($sql);
        $stmt->execute();
    }
}
catch (Exception $e){
    echo "ERREUR : " . $e->getCode();
    echo "Message d'erreur : " . $e->getMessage();
}
?>