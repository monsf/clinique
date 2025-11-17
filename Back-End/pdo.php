<?php
try {
    $caPath = __DIR__ . '/../certificat/ca.pem';
    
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
} catch (PDOException $e) {
    echo "✗ Erreur de connexion : " . $e->getMessage() . "\n";
    echo "Code erreur : " . $e->getCode() . "\n";
    die();
}
?>
