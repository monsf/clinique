<?php
/**
 * Configuration de la connexion à la base de données
 * Adapté pour fonctionner en local (WAMP) et sur hébergement distant (InfinityFree, etc.)
 */

// Détecter l'environnement
$isLocal = ($_SERVER['HTTP_HOST'] === 'localhost' || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false);

if ($isLocal) {
    // CONFIGURATION LOCALE (WAMP/XAMPP)
    // Connexion MySQL locale - Décommentez si vous avez une BDD locale
    /*
    $dsn = 'mysql:host=localhost;dbname=nom_de_votre_bdd;charset=utf8mb4';
    $user = 'root';
    $password = '';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
    ];
    */
    
    // OU gardez la connexion distante même en local pour les tests
    $caPath = __DIR__ . '/../certificat/ca.pem';
    
    if (!file_exists($caPath)) {
        throw new Exception("Certificat CA non trouvé : $caPath");
    }
    
    $dsn = 'mysql:host=bdd-clinique-vet-s3-cliniquevetsaes3.b.aivencloud.com;dbname=defaultdb;port=18117;charset=utf8mb4;ssl_mode=REQUIRED';
    $user = 'avnadmin';
    $password = 'AVNS_OJfLTsJ8Wn6ZeoqinnH';
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
        PDO::MYSQL_ATTR_SSL_CA => $caPath,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
    ];
    
} else {
    // CONFIGURATION POUR HÉBERGEMENT (InfinityFree, etc.)
    // Option 1 : Si vous utilisez une BDD MySQL sur InfinityFree
    /*
    $dsn = 'mysql:host=sql123.infinityfree.com;dbname=votre_bdd;charset=utf8mb4';
    $user = 'votre_utilisateur';
    $password = 'votre_mot_de_passe';
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
    ];
    */
    
    // Option 2 : Garder la connexion distante Aiven (si accessible depuis InfinityFree)
    $caPath = __DIR__ . '/../certificat/ca.pem';
    
    if (!file_exists($caPath)) {
        throw new Exception("Certificat CA non trouvé : $caPath");
    }
    
    $dsn = 'mysql:host=bdd-clinique-vet-s3-cliniquevetsaes3.b.aivencloud.com;dbname=defaultdb;port=18117;charset=utf8mb4;ssl_mode=REQUIRED';
    $user = 'avnadmin';
    $password = 'AVNS_OJfLTsJ8Wn6ZeoqinnH';
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
        PDO::MYSQL_ATTR_SSL_CA => $caPath,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
    ];
}

try {
    $connexion = new PDO($dsn, $user, $password, $options);
} catch (PDOException $e) {
    // En production, ne pas afficher les détails de l'erreur
    if ($isLocal) {
        echo "✗ Erreur de connexion : " . $e->getMessage() . "\n";
        echo "Code erreur : " . $e->getCode() . "\n";
    } else {
        // En production, logger l'erreur au lieu de l'afficher
        error_log("Erreur de connexion BDD : " . $e->getMessage());
        die("Erreur de connexion à la base de données. Veuillez réessayer plus tard.");
    }
    die();
}
?>