<?php
// TEST DE CONNEXION INFINITYFREE
// Uploadez ce fichier à la racine de votre site InfinityFree
// Puis accédez à : https://votre-site.infinityfreeapp.com/test_bdd.php

echo "<h1>🔍 Test de connexion BDD InfinityFree</h1>";
echo "<hr>";

// VOS IDENTIFIANTS (même que dans pdo.php)
$host = 'sql123.infinityfree.com';
$dbname = 'if0_41082796_clinique_veterinaire_sae_s3';
$user = 'if0_41082796';
$password = 'Mahe1809';

echo "<h2>Configuration testée :</h2>";
echo "<ul>";
echo "<li><strong>Host:</strong> $host</li>";
echo "<li><strong>Database:</strong> $dbname</li>";
echo "<li><strong>User:</strong> $user</li>";
echo "<li><strong>Password:</strong> " . str_repeat('*', strlen($password)) . "</li>";
echo "</ul>";
echo "<hr>";

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10,
    ];
    
    echo "<p>⏳ Tentative de connexion...</p>";
    
    $connexion = new PDO($dsn, $user, $password, $options);
    
    echo "<h2 style='color:green'>✅ CONNEXION RÉUSSIE !</h2>";
    echo "<p>La base de données est accessible.</p>";
    
    // Test d'une requête
    $stmt = $connexion->query("SELECT VERSION() as version");
    $version = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<p><strong>Version MySQL:</strong> " . $version['version'] . "</p>";
    
    // Liste des tables
    echo "<h3>Tables dans la base de données :</h3>";
    $tables = $connexion->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    if (count($tables) > 0) {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:orange'>⚠️ Aucune table trouvée. Vous devez importer BDD.sql via phpMyAdmin.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>❌ ERREUR DE CONNEXION</h2>";
    echo "<p><strong>Message d'erreur:</strong></p>";
    echo "<pre style='background:#ffeeee;padding:10px;border:1px solid red'>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";
    
    echo "<h3>🔧 Solutions possibles :</h3>";
    echo "<ol>";
    
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<li><strong>Identifiants incorrects</strong><br>";
        echo "→ Vérifiez username et password dans votre panneau InfinityFree<br>";
        echo "→ Panneau InfinityFree → MySQL Databases → Cliquez sur votre BDD</li>";
    }
    
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        echo "<li><strong>Base de données inexistante</strong><br>";
        echo "→ Créez la BDD dans votre panneau InfinityFree<br>";
        echo "→ MySQL Databases → Create New Database</li>";
    }
    
    if (strpos($e->getMessage(), "Can't connect") !== false || strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "<li><strong>Host incorrect</strong><br>";
        echo "→ Vérifiez le host (ex: sql306.infinityfree.com)<br>";
        echo "→ Le numéro (306, 307, etc.) change selon votre compte</li>";
    }
    
    echo "<li><strong>Vérifiez dans votre panneau InfinityFree :</strong><br>";
    echo "→ Allez sur https://app.infinityfree.net/<br>";
    echo "→ Cliquez sur votre site<br>";
    echo "→ MySQL Databases<br>";
    echo "→ Notez les VRAIS identifiants (host, database, user, password)</li>";
    echo "</ol>";
    
    echo "<h3>📞 Besoin d'aide ?</h3>";
    echo "<p>Posez votre question sur : <a href='https://forum.infinityfree.com/' target='_blank'>Forum InfinityFree</a></p>";
}

echo "<hr>";
echo "<p><small>⚠️ Supprimez ce fichier après le test (sécurité)</small></p>";
?>
