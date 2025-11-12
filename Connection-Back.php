<?php
try {
    $caPath = __DIR__ . '/certificat/ca.pem';
    
    // Vérifier que le certificat existe
    if (!file_exists($caPath)) {
        throw new Exception("Certificat CA non trouvé : $caPath");
    }
    
    // DSN avec SSL forcé
    $dsn = 'mysql:host=bdd-clinique-vet-s3-cliniquevetsaes3.b.aivencloud.com;dbname=defaultdb;port=18117;charset=utf8mb4;ssl_mode=REQUIRED';
    $user = 'avnadmin';
    $password = 'AVNS_OJfLTsJ8Wn6ZeoqinnH';
    
    // Options PDO avec SSL/CA
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
        PDO::MYSQL_ATTR_SSL_CA => $caPath,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,  // Vérifier le certificat serveur
    ];
    
    $connexion = new PDO($dsn, $user, $password, $options);
    echo "✓ Connexion réussie !\n";
    echo "Base de données : " . $connexion->query("SELECT DATABASE()")->fetchColumn() . "\n";
    
} catch (PDOException $e) {
    echo "✗ Erreur de connexion : " . $e->getMessage() . "\n";
    echo "Code erreur : " . $e->getCode() . "\n";
    die();
}

try {
    function verif_email(PDO $connexion, $mail){
        $sql = "SELECT a.email a.id_utilisateur FROM Utilisateur as a Where a.email = :mail";
        $stmt = $connexion->prepare($sql);
        $stmt->bindvalue(':mail', $mail, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function verif_mdp(PDO $connexion, $mdp){
        // TODO : remettre un coup de cryptage sur le $mdp passer en paramètre pour vérifier correctement le mdp une fois ceux de l'inscription cryptée
        $sql = "SELECT a.mot_de_passe a.id_utilisateur FROM Utilisateur as a Where a.mot_de_passe = :mdp";
        $stmt = $connexion->prepare($sql);
        $stmt->bindvalue(':mdp', $mdp, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function verif_co(PDO $connexion, $mail, $mdp){

        $result_mail = verif_email($connexion,$mail);
        $result_mdp = verif_mdp($connexion,$mdp);
        if($result_mail === null || $result_mdp === null){
            return null;
        }
        else if($result_mail['id_utilisateur'] === $result_mdp['id_utilisateur']){
            return true;
        }
        else{
            return null;
        }
    }

}catch (Exception $e ){
    echo "Erreur : " . $e->getMessage() . "\n";
    echo "Code : " . $e->getCode() . "\n";
}
?>