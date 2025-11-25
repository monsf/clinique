<?php
require_once "pdo.php";

// ===== FONCTIONS POUR LES ANIMAUX =====

function getAllAnimaux(PDO $connexion) {
    $sql = "SELECT a.*, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone 
            FROM Animal a 
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            ORDER BY a.nom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAnimauxByEspece(PDO $connexion, string $espece) {
    $sql = "SELECT a.*, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone 
            FROM Animal a 
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE a.espece = :espece
            ORDER BY a.nom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':espece', $espece, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAnimauxByMaladie(PDO $connexion, int $id_maladie) {
    $sql = "SELECT a.*, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone, m.nom_maladie
            FROM Animal a 
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            INNER JOIN Animal_Maladie am ON a.id_animal = am.id_animal
            INNER JOIN Maladie m ON am.id_maladie = m.id_maladie
            WHERE m.id_maladie = :id_maladie
            ORDER BY a.nom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_maladie', $id_maladie, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getMaladiesAnimal(PDO $connexion, int $id_animal) {
    $sql = "SELECT m.* FROM Maladie m
            INNER JOIN Animal_Maladie am ON m.id_maladie = am.id_maladie
            WHERE am.id_animal = :id_animal";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_animal', $id_animal, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllEspeces(PDO $connexion) {
    $sql = "SELECT DISTINCT espece FROM Animal WHERE espece IS NOT NULL ORDER BY espece ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllMaladies(PDO $connexion) {
    $sql = "SELECT * FROM Maladie ORDER BY nom_maladie ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ===== FONCTIONS POUR LES RENDEZ-VOUS =====

function getRDVByVeterinaire(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet
            ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVFuturs(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet 
            AND rv.statut = 'prévu'
            AND rv.date_rdv >= CURDATE()
            ORDER BY rv.date_rdv ASC, rv.heure_rdv ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVPasses(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet 
            AND (rv.statut = 'terminé' OR rv.date_rdv < CURDATE())
            ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVByAnimal(PDO $connexion, int $id_veterinaire, int $id_animal) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet AND rv.id_animal = :id_animal
            ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':id_animal', $id_animal, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAnimauxVeterinaire(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT DISTINCT a.id_animal, a.nom 
            FROM Animal a
            INNER JOIN Rendez_Vous rv ON a.id_animal = rv.id_animal
            WHERE rv.id_veterinaire = :id_vet
            ORDER BY a.nom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ===== FONCTIONS POUR LES DISPONIBILITÉS =====

function getDisponibilitesVeterinaire(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT * FROM Disponibilite_Veterinaire 
            WHERE id_veterinaire = :id_vet
            ORDER BY date_dispo ASC, heure_debut ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function ajouterDisponibilite(PDO $connexion, int $id_veterinaire, string $date, string $heure_debut, string $heure_fin) {
    $sql = "INSERT INTO Disponibilite_Veterinaire (id_veterinaire, date_dispo, heure_debut, heure_fin, est_disponible)
            VALUES (:id_vet, :date_dispo, :heure_debut, :heure_fin, 1)";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_debut', $heure_debut, PDO::PARAM_STR);
    $stmt->bindValue(':heure_fin', $heure_fin, PDO::PARAM_STR);
    $stmt->execute();
}

function supprimerDisponibilite(PDO $connexion, int $id_disponibilite) {
    $sql = "DELETE FROM Disponibilite_Veterinaire WHERE id_disponibilite = :id_dispo";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_dispo', $id_disponibilite, PDO::PARAM_INT);
    $stmt->execute();
}

function modifierDisponibilite(PDO $connexion, int $id_disponibilite, string $date, string $heure_debut, string $heure_fin) {
    $sql = "UPDATE Disponibilite_Veterinaire 
            SET date_dispo = :date_dispo, heure_debut = :heure_debut, heure_fin = :heure_fin
            WHERE id_disponibilite = :id_dispo";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_dispo', $id_disponibilite, PDO::PARAM_INT);
    $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_debut', $heure_debut, PDO::PARAM_STR);
    $stmt->bindValue(':heure_fin', $heure_fin, PDO::PARAM_STR);
    $stmt->execute();
}

function getDisponibiliteByID(PDO $connexion, int $id_disponibilite) {
    $sql = "SELECT * FROM Disponibilite_Veterinaire WHERE id_disponibilite = :id_dispo";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_dispo', $id_disponibilite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
