<?php
require_once "../Back-End/pdo.php";

// Paramètres du compte vétérinaire
$email = "vet@clinique.fr";
$mot_de_passe = "Vet12345!";  // Change ceci
$nom = "Dupont";
$prenom = "Marie";

// Hash du mot de passe
$hashed = password_hash($mot_de_passe, PASSWORD_DEFAULT);

// Insertion dans la base
$sql = "INSERT INTO Utilisateur (email, mot_de_passe, role, nom, prenom) 
        VALUES (:email, :mdp, 'veterinaire', :nom, :prenom)";
$stmt = $connexion->prepare($sql);
$stmt->bindValue(':email', $email, PDO::PARAM_STR);
$stmt->bindValue(':mdp', $hashed, PDO::PARAM_STR);
$stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
$stmt->bindValue(':prenom', $prenom, PDO::PARAM_STR);
$stmt->execute();

$id_vet = $connexion->lastInsertId();

echo "<h2>Compte vétérinaire créé !</h2>";
echo "<p>Email: <strong>$email</strong></p>";
echo "<p>Mot de passe: <strong>$mot_de_passe</strong></p>";
echo "<p>ID: $id_vet</p>";
echo "<p><a href='pageConnexion.php'>Se connecter</a></p>";

// Optionnel : Ajouter une spécialisation
$sql2 = "INSERT INTO Specialisation_Veterinaire (id_veterinaire, specialisation, date_obtention) 
         VALUES (:id_vet, 'Médecine générale', CURDATE())";
$stmt2 = $connexion->prepare($sql2);
$stmt2->bindValue(':id_vet', $id_vet, PDO::PARAM_INT);
$stmt2->execute();

echo "<p>Spécialisation ajoutée : Médecine générale</p>";
?>
