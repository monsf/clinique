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

function getInfosVeterinaireParID(PDO $conn, ?int $id_veterinaire): array {
    if ($id_veterinaire === null) {
        return [];
    }

    // On récupère l'utilisateur par son ID, peu importe son rôle exact pour l'instant
    $sql = "SELECT * FROM Utilisateur WHERE id_utilisateur = :id_utilisateur";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id_utilisateur', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    
    $vet = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return ($vet === false) ? [] : $vet;
}

    function CreeOuMajSpecialisation(PDO $conn, int $id_veterinaire, string $specialisation): bool {
    
    $specialisation = trim($specialisation);
    
    $specialisation = mb_ucfirst(mb_strtolower($specialisation)); 

    if (empty($specialisation)) return false;

   
    $sql = "SELECT id_specialisation FROM Specialisation_Veterinaire 
            WHERE id_veterinaire = :id_veterinaire";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id_veterinaire', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    $exist = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$exist) {
        
        $sqlAction = "INSERT INTO Specialisation_Veterinaire (id_veterinaire, specialisation)
                      VALUES (:id_veterinaire, :specialisation)";
        $params = [':id_veterinaire' => $id_veterinaire, ':specialisation' => $specialisation];
    } else {
        
        $sqlAction = "UPDATE Specialisation_Veterinaire 
                      SET specialisation = :specialisation
                      WHERE id_specialisation = :id_spec";
        $params = [':specialisation' => $specialisation, ':id_spec' => $exist['id_specialisation']];
    }

    $stmtAction = $conn->prepare($sqlAction);
    return $stmtAction->execute($params);
}


if (!function_exists('mb_ucfirst')) {
    function mb_ucfirst(string $str, string $encoding = 'UTF-8'): string {
        return mb_strtoupper(mb_substr($str, 0, 1, $encoding), $encoding)
             . mb_substr($str, 1, null, $encoding);
    }
}

function getAllVeterinaires(PDO $conn): array {
    $sql = "SELECT id_utilisateur, nom, prenom, email, telephone 
            FROM Utilisateur 
            WHERE LOWER(role) = 'veterinaire' 
            ORDER BY nom ASC, prenom ASC";

    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getProduitById(PDO $conn, $id) {
  
    $stmt = $conn->prepare("SELECT p.*, c.nom as categorie, c.id_categorie 
        FROM Produit p
        LEFT JOIN Produit_Categorie pc ON p.id_produit = pc.id_produit
        LEFT JOIN Categorie c ON pc.id_categorie = c.id_categorie
        WHERE p.id_produit = :id
    ");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ajouterVeterinaire(PDO $conn, string $nom, string $prenom, string $email, string $telephone, string $motdepasse, ?string $specialisation = null): int {
    $sql = "INSERT INTO Utilisateur (nom, prenom, email, telephone, mot_de_passe, role) 
            VALUES (:nom, :prenom, :email, :telephone, :mot_de_passe, 'veterinaire')";
    $stmt = $conn->prepare($sql);
    $ok = $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':email' => $email,
        ':telephone' => $telephone,
        ':mot_de_passe' => password_hash($motdepasse, PASSWORD_DEFAULT)
    ]);
    
    if (!$ok) return 0;
    
    $id_vet = $conn->lastInsertId();
    
    // Ajoute spécialisation si fournie
    if ($specialisation && trim($specialisation) !== '') {
        $specialisation = trim(mb_ucfirst(mb_strtolower($specialisation)));
        $sqlSpec = "INSERT INTO Specialisation_Veterinaire (id_veterinaire, specialisation) VALUES (:id, :spec)";
        $stmtSpec = $conn->prepare($sqlSpec);
        $stmtSpec->execute([':id' => $id_vet, ':spec' => $specialisation]);
    }
    
    return $id_vet;
}


function ajouterProduit(PDO $conn, $nom, $description, $prix, $stock, $id_categorie, $image = null) {
    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("INSERT INTO Produit (nom, description, prix, stock, image)
            VALUES (:nom, :description, :prix, :stock, :image)
        ");
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        $stmt->bindValue(':prix', $prix);
        $stmt->bindValue(':stock', (int)$stock, PDO::PARAM_INT);

        if ($image === null || $image === '') {
            $stmt->bindValue(':image', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':image', $image, PDO::PARAM_STR);
        }

        $stmt->execute();

        $id_produit = $conn->lastInsertId();

        $stmt2 = $conn->prepare("INSERT INTO Produit_Categorie (id_produit, id_categorie)
            VALUES (:id_produit, :id_categorie)
        ");
        $stmt2->bindValue(':id_produit', (int)$id_produit, PDO::PARAM_INT);
        $stmt2->bindValue(':id_categorie', (int)$id_categorie, PDO::PARAM_INT);
        $stmt2->execute();

        return $conn->commit();
    } catch (Exception $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        return false;
    }
}


function modifierProduit(PDO $conn, $id_produit, $nom, $description, $prix, $id_categorie, $stock, $image = null) {
    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("UPDATE Produit
            SET nom = :nom,
                description = :description,
                prix = :prix,
                stock = :stock,
                image = :image
            WHERE id_produit = :id
        ");
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        $stmt->bindValue(':prix', $prix);
        $stmt->bindValue(':stock', (int)$stock, PDO::PARAM_INT);
        $stmt->bindValue(':id', (int)$id_produit, PDO::PARAM_INT);

        if ($image === null || $image === '') {
            $stmt->bindValue(':image', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':image', $image, PDO::PARAM_STR);
        }

        $stmt->execute();

        $stmtDel = $conn->prepare("DELETE FROM Produit_Categorie WHERE id_produit = :id");
        $stmtDel->bindValue(':id', (int)$id_produit, PDO::PARAM_INT);
        $stmtDel->execute();

        $id_categorie = (int)$id_categorie;
        if ($id_categorie <= 0) {
            throw new Exception("Catégorie invalide");
        }


        $stmtAdd = $conn->prepare("INSERT INTO Produit_Categorie (id_produit, id_categorie)
            VALUES (:id_produit, :id_categorie)
        ");
        $stmtAdd->bindValue(':id_produit', (int)$id_produit, PDO::PARAM_INT);
        $stmtAdd->bindValue(':id_categorie', (int)$id_categorie, PDO::PARAM_INT);
        $stmtAdd->execute();

        return $conn->commit();
    } catch (Exception $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        return false;
    }
}


function supprimerProduit(PDO $conn, $id) {
   
    $stmt = $conn->prepare("DELETE FROM Produit WHERE id_produit = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}
function getAllCategories(PDO $conn) {
    $sql = "SELECT * FROM Categorie ORDER BY nom";
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllProduits($conn) {
    $sql = "SELECT p.*, c.nom as categorie, c.id_categorie 
            FROM Produit p
            LEFT JOIN Produit_Categorie pc ON p.id_produit = pc.id_produit
            LEFT JOIN Categorie c ON pc.id_categorie = c.id_categorie
            ORDER BY p.id_produit DESC";       
    $stmt = $conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function getInfosRDV(PDO $conn, ?string $statut = null): array {
    
    $sql = "SELECT 
                r.*, 
                
                
                MAX(dv.granularite) as granularite,
                
                -- Infos Vétérinaire
                COALESCE(u_vet.nom, 'Non assigné') AS vet_nom, 
                COALESCE(u_vet.prenom, '') AS vet_prenom, 
                
                -- Infos Animal
                COALESCE(a.nom, 'Animal inconnu') AS animal_nom, 
                a.espece AS animal_espece,
                a.race AS animal_race,
                
                -- Infos Propriétaire
                COALESCE(u_prop.nom, 'Propriétaire inconnu') AS prop_nom,
                COALESCE(u_prop.prenom, '') AS prop_prenom,
                u_prop.id_utilisateur AS id_proprietaire

            FROM Rendez_Vous r
            
            LEFT JOIN Utilisateur u_vet ON r.id_veterinaire = u_vet.id_utilisateur
            LEFT JOIN Animal a ON r.id_animal = a.id_animal
            LEFT JOIN Utilisateur u_prop ON a.id_proprietaire = u_prop.id_utilisateur
            
            -- Jointure Dispo
            LEFT JOIN Disponibilite_Veterinaire dv ON r.id_veterinaire = dv.id_veterinaire 
            
            WHERE 1=1";

    if ($statut !== null && $statut !== '') {
        $sql .= " AND r.statut = :statut";
    }
    
    // GROUP BY id_rendezvous 
    $sql .= " GROUP BY r.id_rendezvous";
    
    $sql .= " ORDER BY r.date_rdv ASC, r.heure_rdv ASC";

    $stmt = $conn->prepare($sql);

    if ($statut !== null && $statut !== '') {
        $stmt->bindValue(':statut', $statut, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



function supprimerVeterinaire(PDO $conn, int $id_veterinaire): bool {
    try {
        $conn->beginTransaction();

        $conn->exec("SET FOREIGN_KEY_CHECKS = 0");
       
        $stmt = $conn->prepare("SELECT id_utilisateur FROM Utilisateur 
                                WHERE (lower(role) = 'veterinaire' OR role = 'veterinaire')
                                AND id_utilisateur != :id 
                                ORDER BY RAND() LIMIT 1");
        $stmt->execute([':id' => $id_veterinaire]);
        $idRemplacant = $stmt->fetchColumn();

        if ($idRemplacant) {
            $update = $conn->prepare("UPDATE Animal SET id_veterinaire = :nouveau WHERE id_veterinaire = :ancien");
            $update->execute([
                ':nouveau' => (int)$idRemplacant,
                ':ancien'  => $id_veterinaire
            ]);

           
        }

        $conn->prepare("UPDATE Rendez_Vous SET statut = 'annulé' WHERE id_veterinaire = :id AND statut = 'prévu'")
             ->execute([':id' => $id_veterinaire]);
  
        $conn->prepare("UPDATE Utilisateur SET role = 'ancien_veterinaire' WHERE id_utilisateur = :id")
             ->execute([':id' => $id_veterinaire]);

        
        $conn->exec("SET FOREIGN_KEY_CHECKS = 1");

        return $conn->commit();

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
            $conn->rollBack();
        }
        return false;
    }
}

function categorieExiste(PDO $conn, string $nom): bool {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM Categorie WHERE LOWER(nom) = LOWER(:nom)");
    $stmt->bindValue(':nom', trim($nom), PDO::PARAM_STR);
    $stmt->execute();
    return ((int)$stmt->fetchColumn()) > 0;
}

function verifierDoublonUtilisateur(PDO $conn, string $email, string $telephone): array {
    
    $sql = "SELECT email, telephone FROM Utilisateur WHERE email = :email OR telephone = :telephone LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':email' => $email,
        ':telephone' => $telephone
    ]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    return $result ? $result : [];
}

function basculerStatutVeterinaire(PDO $conn, int $id, string $nouveauRole): bool {
    try {
       
        $stmt = $conn->prepare("UPDATE Utilisateur SET role = :role WHERE id_utilisateur = :id");
        return $stmt->execute([':role' => $nouveauRole, ':id' => $id]);
    } catch (Exception $e) {
        return false;
    }
}


function majCategorieProduit(PDO $conn, int $id_produit, int $id_categorie): bool {
    try {
        $conn->beginTransaction(); 

        $stmtDel = $conn->prepare("DELETE FROM Produit_Categorie WHERE id_produit = :id_produit");
        $stmtDel->bindValue(':id_produit', $id_produit, PDO::PARAM_INT);
        $stmtDel->execute();

        $stmtAdd = $conn->prepare("INSERT INTO Produit_Categorie (id_produit, id_categorie)
                                   VALUES (:id_produit, :id_categorie)");
        $stmtAdd->bindValue(':id_produit', $id_produit, PDO::PARAM_INT);
        $stmtAdd->bindValue(':id_categorie', $id_categorie, PDO::PARAM_INT);
        $stmtAdd->execute();

        return $conn->commit();
    } catch (Exception $e) {
        if ($conn->inTransaction()) $conn->rollBack();
        return false;
    }
}

function ajouterCategorie(PDO $conn, string $nom): bool {
    $nom = trim($nom);
    if ($nom === '') return false;

    $stmt = $conn->prepare("INSERT INTO Categorie(nom) VALUES (:nom)");
    $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
    return $stmt->execute();
}

function categorieEstUtilisee(PDO $conn, int $id_categorie): bool {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM Produit_Categorie WHERE id_categorie = :id");
    $stmt->bindValue(':id', $id_categorie, PDO::PARAM_INT);
    $stmt->execute();
    return ((int)$stmt->fetchColumn()) > 0;
}

/**
 * Supprime une catégorie SI elle n'est pas utilisée par un produit.
 */
function supprimerCategorie(PDO $conn, int $id_categorie): bool {
    if ($id_categorie <= 0) {
        return false;
    }

    // Si la catégorie est utilisée, on refuse
    if (categorieEstUtilisee($conn, $id_categorie)) {
        return false;
    }

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("DELETE FROM Categorie WHERE id_categorie = :id");
        $stmt->bindValue(':id', $id_categorie, PDO::PARAM_INT);

        $ok = $stmt->execute();   // true/false
        if (!$ok) {
            $conn->rollBack();
            return false;
        }

        return $conn->commit();
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return false;
    }
}

function rechercherClientsAvance(PDO $connexion, string $recherche, string $tri) {
    // Sélection des clients (role 'client')
    $sql = "SELECT * FROM Utilisateur 
            WHERE lower(role) = 'client'";
    
    $params = [];

    // Filtre de recherche (Nom, Prénom, Email, Téléphone)
    if ($recherche !== '') {
        $sql .= " AND (nom LIKE :rech OR prenom LIKE :rech OR email LIKE :rech OR telephone LIKE :rech OR CONCAT(nom,' ',prenom) LIKE :rech)";
        $params[':rech'] = '%'.$recherche.'%';
    }

    // Gestion du tri
    switch ($tri) {
        case 'nom_desc': $sql .= " ORDER BY nom DESC, prenom DESC"; break;
        case 'prenom_asc': $sql .= " ORDER BY prenom ASC, nom ASC"; break;
        case 'id_desc':  $sql .= " ORDER BY id_utilisateur DESC"; break;
        default:         $sql .= " ORDER BY nom ASC, prenom ASC"; break; // Par défaut
    }

    $stmt = $connexion->prepare($sql);
    foreach ($params as $k => $v) {
        $stmt->bindValue($k, $v);
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>