<?php
require_once __DIR__ . "/pdo.php";
try {
    function verif_email(PDO $connexion, $mail){
        $sql = "SELECT a.email, a.id_utilisateur, a.role FROM Utilisateur as a Where a.email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindvalue(':mail', $mail, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function verif_mdp(PDO $connexion, $mdp, $email){
        $sql = "SELECT a.mot_de_passe, a.id_utilisateur FROM Utilisateur AS a WHERE a.email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':mail', $email, PDO::PARAM_STR);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // DEBUG TEMPORAIRE
        echo "<pre>DEBUG verif_mdp:";
        echo "\nEmail recherché: " . $email;
        echo "\nMot de passe saisi: " . $mdp;
        echo "\nRow trouvé: " . print_r($row, true);
        if ($row) {
            echo "\nHash en BDD: " . $row['mot_de_passe'];
            echo "\nLongueur hash: " . strlen($row['mot_de_passe']);
            $verify_result = password_verify($mdp, $row['mot_de_passe']);
            echo "\nRésultat password_verify: " . ($verify_result ? 'TRUE' : 'FALSE');
        }
        echo "</pre>";

        if (!$row || !isset($row['mot_de_passe'])) {
            echo "<p>DEBUG: Row non trouvé ou mot_de_passe absent</p>";
            return null;
        }

        if (password_verify($mdp, $row['mot_de_passe'])) {
            return $row; // contient id_utilisateur et mot_de_passe (ou vous pouvez retirer mot_de_passe avant de renvoyer)
        }

        echo "<p>DEBUG: password_verify a échoué</p>";
        return null;
    }

    function verif_co(PDO $connexion, $mail, $mdp){

        $result_mail = verif_email($connexion,$mail);
        $result_mdp = verif_mdp($connexion,$mdp,$mail);
        
        // DEBUG TEMPORAIRE
        echo "<pre>DEBUG verif_co:";
        echo "\nresult_mail: " . print_r($result_mail, true);
        echo "\nresult_mdp: " . print_r($result_mdp, true);
        echo "</pre>";
        
        if($result_mail === null || $result_mdp === null){
            echo "<p>DEBUG: result_mail ou result_mdp est null</p>";
            return null;
        }
        else if($result_mail['id_utilisateur'] === $result_mdp['id_utilisateur']){
            $_SESSION['Role'] = $result_mail['role'];
            return true;
        }
        else{
            echo "<p>DEBUG: Les id_utilisateur ne correspondent pas: '" . $result_mail['id_utilisateur'] . "' !== '" . $result_mdp['id_utilisateur'] . "'</p>";
            echo "<p>Type result_mail: " . gettype($result_mail['id_utilisateur']) . " | Type result_mdp: " . gettype($result_mdp['id_utilisateur']) . "</p>";
            return null;
        }
    }

    function verif_other_info(PDO $connexion,$mail){
        $sql = "SELECT a.id_utilisateur, a.nom, a.prenom, a.telephone, a.email FROM Utilisateur as a WHERE a.email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(":mail", $mail,PDO::PARAM_STR);
        $stmt->execute();
        $info = $stmt->fetch(PDO::FETCH_ASSOC);
        if($info['nom'] !== null){
            $_SESSION['User_Name'] = $info['nom'];
        }
        if($info['prenom'] != null){
            $_SESSION['User_prenom'] = $info['prenom'];
        }
        if($info['telephone'] != null){
            $_SESSION['User_phone'] = $info['telephone'];
        }
        $_SESSION['User_Mail'] = $info['email'];
        $_SESSION['User_ID'] = $info['id_utilisateur'];
    }

}catch (Exception $e ){
    echo "Erreur : " . $e->getMessage() . "<br>";
    echo "Code : " . $e->getCode() . "<br>";
}
?>