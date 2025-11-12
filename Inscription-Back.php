<?php 
try {
    function inscription(PDO $connexion,$email,$mdp){
        // TODO : vérifier que l'email soit pas déjà utiliser par un autre compte pour éviter le spamming de compte 
        // TODO : se renseigner sur la loi niveau cryptage du mot de passe pour crypter correctement le mot de passe a l'inscription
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