<?php
require_once "pdo.php";

    function getInfosUtilisateurMail(PDO $conn, string $mail): array {
        $sql = "SELECT * FROM Utilisateur WHERE email = :email;";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':email', $mail, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }

    function getInfosUtilisateurID(PDO $conn, int $id_utilisateur): array {
        $sql = "SELECT * FROM Utilisateur WHERE id_utilisateur = :id_utilisateur;";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user;
    }

    function getSpecialisation(PDO $conn, int $id_veterinaire): array {
        $sql = "SELECT * FROM Specialisation_Veterinaire WHERE id_veterinaire = :id_veterinaire;";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_veterinaire', $id_veterinaire, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    function getInfosAnimal(PDO $conn, int $id_animal): array {
        $sql = "SELECT * FROM Animal WHERE id_animal= :id_animal;";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_animal', $id_animal, PDO::PARAM_INT);
        $stmt->execute();
        $animal = $stmt->fetch(PDO::FETCH_ASSOC);
        return $animal;
    }

    function getInfosAnimalParProp(PDO $conn, int $id_utilisateur): array {
        $sql = "SELECT * FROM Animal WHERE id_proprietaire= :id_utilisateur;";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $animal = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $animal;
    }

    
function getInfosRDV(PDO $conn, ?int $id_vet = null, ?string $statut = null): array {
    $sql = "SELECT r.*, u.nom AS vet_nom, u.prenom AS vet_prenom, a.nom AS animal_nom, a.id_proprietaire
            FROM Rendez_Vous r
            JOIN Utilisateur u ON r.id_veterinaire = u.id_utilisateur
            JOIN Animal a ON a.id_animal = r.id_animal
            WHERE 1=1";

    if ($id_vet !== null) {
        $sql .= " AND r.id_veterinaire = :id_vet";
    }

    if ($statut !== null) {
        $sql .= " AND r.statut = :statut";
    }

    $stmt = $conn->prepare($sql);

    if ($id_vet !== null) {
        $stmt->bindValue(':id_vet', $id_vet, PDO::PARAM_INT);
    }

    if ($statut !== null) {
        $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    function getInfosClient (PDO $conn): array {
        $sql = "SELECT * FROM Utilisateur u 
        JOIN Animal a On a.id_proprietaire=u.id_utilisateur
        WHERE lower(role)='client'";
        $stmt = $conn->query($sql);
        $client = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $client;
    }

    function getInfosVeterinaire(PDO $conn): array {
        $sql = "SELECT DISTINCT * FROM Utilisateur u
        WHERE lower(role)='veterinaire'";
        $stmt = $conn->query($sql);
        $vet = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $vet;
    }

    function getInfosVeterinaireParID(PDO $conn, $id_veterinaire): array {
        $sql = "SELECT  * FROM Utilisateur u
        WHERE lower(role)='veterinaire' AND id_utilisateur= :id_utilisateur;";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $id_veterinaire, PDO::PARAM_INT);
        $stmt->execute();
        $vet = $stmt->fetch(PDO::FETCH_ASSOC);
        return $vet;
    }

    function CreeOuMajSpecialisation(PDO $conn, int $id_veterinaire, string $specialisation): bool {

    $sql = "SELECT id_specialisation FROM Specialisation_Veterinaire 
            WHERE id_veterinaire = :id_veterinaire";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id_veterinaire', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si aucune spécialisation on INSERT
    if (!$existing) {
        $sqlInsert = "INSERT INTO Specialisation_Veterinaire (id_veterinaire, specialisation)
                      VALUES (:id_veterinaire, :specialisation)";
        $insert = $conn->prepare($sqlInsert);
        return $insert->execute([':id_veterinaire' => $id_veterinaire, ':specialisation' => $specialisation]);
    }

    // Sinon on UPDATE
    $sqlUpdate = "UPDATE Specialisation_Veterinaire 
                  SET specialisation = :specialisation
                  WHERE id_specialisation = :id_specialisation";

    $update = $conn->prepare($sqlUpdate);
    return $update->execute([':specialisation'   => $specialisation,':id_specialisation' => $existing['id_specialisation']
    ]);

    }

    function ajouterVeterinaire(PDO $conn, string $nom, string $prenom, string $email, string $telephone, string $motdepasse): int {
    $sql = "INSERT INTO Utilisateur (nom, prenom, email, telephone, mot_de_passe, role) 
            VALUES (:nom, :prenom, :email, :telephone, :mot_de_passe, 'veterinaire')";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':telephone' => $telephone,
        ':mot_de_passe' => password_hash($motdepasse, PASSWORD_DEFAULT)
    ]);
}

function getAllVeterinaires(PDO $conn): array {
    $sql = "SELECT id_utilisateur, nom, prenom, email, telephone 
            FROM Utilisateur 
            WHERE LOWER(role) = 'veterinaire' 
            ORDER BY nom ASC, prenom ASC";

    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllProduits(PDO $conn) {
    $sql = "SELECT * FROM Produit ORDER BY nom ASC";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProduitById(PDO $connn, $id) {
    $stmt = $conn->prepare("SELECT * FROM Produit WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ajouterProduit(PDO $conn, $nom, $description, $prix, $stock, $categorie) {
    $stmt = $conn->prepare("
        INSERT INTO Produit (nom, description, prix, stock, categorie) 
        VALUES (:nom, :description, :prix, :stock, :categorie)
    ");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindValue(':description', $description, PDO::PARAM_STR);
    $stmt->bindValue(':prix', $prix);
    $stmt->bindValue(':categorie', $categorie, PDO::PARAM_STR);
    $stmt->bindValue(':stock', $stock, PDO::PARAM_INT);

    return $stmt->execute();
}

function modifierProduit(PDO $conn, $id, $nom, $description, $prix, $categorie, $stock) {
    $stmt = $conn->prepare("
        UPDATE Produit
        SET nom = :nom, description = :description, prix = :prix, categorie = :categorie, stock = :stock
        WHERE id_produit = :id
    ");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    $stmt->bindValue(':description', $description, PDO::PARAM_STR);
    $stmt->bindValue(':prix', $prix);
    $stmt->bindValue(':categorie', $categorie, PDO::PARAM_STR);
    $stmt->bindValue(':stock', $stock, PDO::PARAM_INT);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    return $stmt->execute();
}

function supprimerProduit(PDO $conn, $id) {
    $stmt = $conn->prepare("DELETE FROM Produit WHERE id_produit = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}

?>