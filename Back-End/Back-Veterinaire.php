<?php
require_once "pdo.php";

/* =========================
   ===== ANIMAUX ============
   ========================= */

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
    $sql = "SELECT m.*
            FROM Maladie m
            INNER JOIN Animal_Maladie am ON m.id_maladie = am.id_maladie
            WHERE am.id_animal = :id_animal";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_animal', $id_animal, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllEspeces(PDO $connexion) {
    $sql = "SELECT DISTINCT espece
            FROM Animal
            WHERE espece IS NOT NULL AND espece != ''
            ORDER BY espece ASC";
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

/* =========================
   ===== RENDEZ-VOUS ========
   ========================= */

function getRDVByVeterinaire(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race, a.id_animal,
                   u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone, u.id_utilisateur AS id_proprietaire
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
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race, a.id_animal,
                   u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone, u.id_utilisateur AS id_proprietaire
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet
              AND rv.statut = 'prévu'
              AND (rv.date_rdv > CURDATE() OR (rv.date_rdv = CURDATE() AND rv.heure_rdv >= CURTIME()))
            ORDER BY rv.date_rdv ASC, rv.heure_rdv ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVPasses(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race, a.id_animal,
                   u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone, u.id_utilisateur AS id_proprietaire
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

function getRDVByProprietaire(PDO $connexion, int $id_veterinaire, int $id_proprietaire) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
                   u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet AND u.id_utilisateur = :id_prop
            ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':id_prop', $id_proprietaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVByDate(PDO $connexion, int $id_veterinaire, string $date) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
                   u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet AND rv.date_rdv = :date_rdv
            ORDER BY rv.heure_rdv ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':date_rdv', $date, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVByMonth(PDO $connexion, int $id_veterinaire, int $year, int $month) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece, a.race,
                   u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet
              AND YEAR(rv.date_rdv) = :year
              AND MONTH(rv.date_rdv) = :month
            ORDER BY rv.date_rdv ASC, rv.heure_rdv ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':year', $year, PDO::PARAM_INT);
    $stmt->bindValue(':month', $month, PDO::PARAM_INT);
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

function getProprietairesVeterinaire(PDO $connexion, int $id_veterinaire) {
    $sql = "SELECT DISTINCT u.id_utilisateur, u.nom, u.prenom
            FROM Utilisateur u
            INNER JOIN Animal a ON a.id_proprietaire = u.id_utilisateur
            INNER JOIN Rendez_Vous rv ON a.id_animal = rv.id_animal
            WHERE rv.id_veterinaire = :id_vet
            ORDER BY u.nom ASC, u.prenom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* =========================
   ===== DISPONIBILITÉS =====
   ========================= */
/*
  IMPORTANT:
  - Ici, on renvoie UNIQUEMENT les créneaux libres (pas de statut "réservé").
  - Un créneau est considéré pris s'il existe un RDV "prévu" qui match exactement:
    (id_veterinaire, date_rdv, heure_rdv) = (id_veterinaire, date_dispo, heure_debut)
*/
function getDisponibilitesVeterinaire(PDO $connexion, int $id_veterinaire, ?string $date = null) {
    $sql = "
        SELECT d.*
        FROM Disponibilite_Veterinaire d
        WHERE d.id_veterinaire = :id_vet
          AND d.date_dispo >= CURDATE()
    ";

    if ($date !== null) {
        $sql .= " AND d.date_dispo = :date_dispo ";
    }

    $sql .= "
          AND NOT EXISTS (
              SELECT 1
              FROM Rendez_Vous rv
              WHERE rv.id_veterinaire = d.id_veterinaire
                AND rv.date_rdv = d.date_dispo
                AND rv.heure_rdv = d.heure_debut
                AND rv.statut = 'prévu'
          )
        ORDER BY d.date_dispo ASC, d.heure_debut ASC
    ";

    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);

    if ($date !== null) {
        $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function ajouterDisponibilite(PDO $connexion, int $id_veterinaire, string $date, string $heure_debut, string $heure_fin, int $granularite = 30) {
    $debut = new DateTime($date . ' ' . $heure_debut);
    $fin   = new DateTime($date . ' ' . $heure_fin);

    while ($debut < $fin) {
        $creneau_fin = clone $debut;
        $creneau_fin->modify("+{$granularite} minutes");
        if ($creneau_fin > $fin) $creneau_fin = $fin;

        $sql = "INSERT INTO Disponibilite_Veterinaire
                (id_veterinaire, date_dispo, heure_debut, heure_fin, est_disponible, granularite)
                VALUES (:id_vet, :date_dispo, :heure_debut, :heure_fin, 1, :granularite)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
        $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
        $stmt->bindValue(':heure_debut', $debut->format('H:i:s'), PDO::PARAM_STR);
        $stmt->bindValue(':heure_fin', $creneau_fin->format('H:i:s'), PDO::PARAM_STR);
        $stmt->bindValue(':granularite', $granularite, PDO::PARAM_INT);
        $stmt->execute();

        $debut->modify("+{$granularite} minutes");
    }
}

function supprimerDisponibilite(PDO $connexion, int $id_disponibilite) {
    $sql = "DELETE FROM Disponibilite_Veterinaire WHERE id_disponibilite = :id_dispo";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_dispo', $id_disponibilite, PDO::PARAM_INT);
    $stmt->execute();
}

function modifierDisponibilite(PDO $connexion, int $id_disponibilite, string $date, string $heure_debut, string $heure_fin, int $granularite = 30) {
    $sql = "UPDATE Disponibilite_Veterinaire
            SET date_dispo = :date_dispo,
                heure_debut = :heure_debut,
                heure_fin = :heure_fin,
                granularite = :granularite
            WHERE id_disponibilite = :id_dispo";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_dispo', $id_disponibilite, PDO::PARAM_INT);
    $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_debut', $heure_debut, PDO::PARAM_STR);
    $stmt->bindValue(':heure_fin', $heure_fin, PDO::PARAM_STR);
    $stmt->bindValue(':granularite', $granularite, PDO::PARAM_INT);
    $stmt->execute();
}

function getDisponibiliteByID(PDO $connexion, int $id_disponibilite) {
    $sql = "SELECT * FROM Disponibilite_Veterinaire WHERE id_disponibilite = :id_dispo";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_dispo', $id_disponibilite, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/* =========================
   ===== CRÉNEAUX ===========
   ========================= */

function creneauEstPris(PDO $connexion, int $id_veterinaire, string $date, string $heure) {
    $heure_db = (strlen($heure) === 5) ? ($heure . ":00") : $heure;

    $sql = "SELECT COUNT(*)
            FROM Rendez_Vous
            WHERE id_veterinaire = :id_vet
              AND date_rdv = :date_rdv
              AND heure_rdv = :heure_rdv
              AND statut != 'annulé'";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':date_rdv', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_rdv', $heure_db, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchColumn() > 0;
}

/* =========================
   ===== CLIENTS ============
   ========================= */

function getAllClients(PDO $connexion) {
    $sql = "SELECT * FROM Utilisateur WHERE role = 'client' ORDER BY nom ASC, prenom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAnimauxClient(PDO $connexion, int $id_client) {
    $sql = "SELECT * FROM Animal WHERE id_proprietaire = :id_client ORDER BY nom ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_client', $id_client, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getMotifs(PDO $connexion) {
    $sql = "SELECT * FROM Motif_Consultation ORDER BY nom_motif ASC";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($result)) {
        return [
            ['id_motif' => 1, 'nom_motif' => 'Consultation générale', 'duree_estimee' => 30],
            ['id_motif' => 2, 'nom_motif' => 'Vaccination', 'duree_estimee' => 15],
            ['id_motif' => 3, 'nom_motif' => 'Chirurgie', 'duree_estimee' => 60],
            ['id_motif' => 4, 'nom_motif' => 'Urgence', 'duree_estimee' => 45],
            ['id_motif' => 5, 'nom_motif' => 'Autre', 'duree_estimee' => 30]
        ];
    }
    return $result;
}

function creerRDVParVeterinaire(PDO $connexion, int $id_veterinaire, int $id_animal, string $date, string $heure, string $motif, string $commentaire = '') {
    $heure_db = (strlen($heure) === 5) ? ($heure . ":00") : $heure;

    $sql = "INSERT INTO Rendez_Vous (id_veterinaire, id_animal, date_rdv, heure_rdv, motif, commentaire, statut)
            VALUES (:id_vet, :id_animal, :date_rdv, :heure_rdv, :motif, :commentaire, 'prévu')";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':id_animal', $id_animal, PDO::PARAM_INT);
    $stmt->bindValue(':date_rdv', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_rdv', $heure_db, PDO::PARAM_STR);
    $stmt->bindValue(':motif', $motif, PDO::PARAM_STR);
    $stmt->bindValue(':commentaire', $commentaire, PDO::PARAM_STR);
    $stmt->execute();
    return $connexion->lastInsertId();
}

/**
 * Annule un RDV et remet automatiquement le créneau en disponibilité.
 * - Si la ligne de disponibilité existe: on met est_disponible = 1.
 * - Si elle n'existe pas (par ex. supprimée lors de la réservation): on la recrée.
 */
function annulerRDV(PDO $connexion, int $id_rdv, int $granularite = 30) {
    $connexion->beginTransaction();
    try {
        $rdv = getRDVById($connexion, $id_rdv);
        if (!$rdv) {
            throw new Exception("RDV introuvable (id={$id_rdv}).");
        }

        // 1) Annuler le RDV
        $sql = "UPDATE Rendez_Vous SET statut = 'annulé' WHERE id_rendezvous = :id_rdv";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id_rdv', $id_rdv, PDO::PARAM_INT);
        $stmt->execute();

        // 2) Remettre / recréer la disponibilité correspondante
        $heure = $rdv['heure_rdv'];
        $heure = (strlen($heure) === 5) ? ($heure . ":00") : $heure;

        // Tentative: si le créneau existe déjà dans Disponibilite_Veterinaire, on le remet dispo
        $sql = "UPDATE Disponibilite_Veterinaire
                SET est_disponible = 1
                WHERE id_veterinaire = :id_vet
                  AND date_dispo = :date_dispo
                  AND heure_debut = :heure_debut";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id_vet', (int)$rdv['id_veterinaire'], PDO::PARAM_INT);
        $stmt->bindValue(':date_dispo', $rdv['date_rdv'], PDO::PARAM_STR);
        $stmt->bindValue(':heure_debut', $heure, PDO::PARAM_STR);
        $stmt->execute();

        // Si aucune ligne n'a été mise à jour => le créneau n'existe pas => on le recrée
        if ($stmt->rowCount() === 0) {
            recreerDisponibiliteDepuisRDV(
                $connexion,
                (int)$rdv['id_veterinaire'],
                $rdv['date_rdv'],
                $heure,
                $granularite
            );
        }

        $connexion->commit();
    } catch (Throwable $e) {
        $connexion->rollBack();
        throw $e;
    }
}

function terminerRDV(PDO $connexion, int $id_rdv) {
    $sql = "UPDATE Rendez_Vous SET statut = 'terminé' WHERE id_rendezvous = :id_rdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_rdv', $id_rdv, PDO::PARAM_INT);
    $stmt->execute();
}

/* =========================
   ===== CALENDRIER =========
   ========================= */

function getJoursMoisAvecRDV(PDO $connexion, int $id_veterinaire, int $year, int $month) {
    $sql = "SELECT DISTINCT DAY(date_rdv) as jour, COUNT(*) as nb_rdv
            FROM Rendez_Vous
            WHERE id_veterinaire = :id_vet
              AND YEAR(date_rdv) = :year
              AND MONTH(date_rdv) = :month
              AND statut = 'prévu'
            GROUP BY DAY(date_rdv)";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':year', $year, PDO::PARAM_INT);
    $stmt->bindValue(':month', $month, PDO::PARAM_INT);
    $stmt->execute();

    $result = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $result[$row['jour']] = $row['nb_rdv'];
    }
    return $result;
}

/* =========================
   ===== DISPO EXACTE =======
   ========================= */

function trouverDisponibiliteExacte(PDO $connexion, int $id_veterinaire, string $date, string $heure_debut) {
    $heure = (strlen($heure_debut) === 5) ? ($heure_debut . ":00") : $heure_debut;

    $sql = "SELECT *
            FROM Disponibilite_Veterinaire
            WHERE id_veterinaire = :id_vet
              AND date_dispo = :date_dispo
              AND heure_debut = :heure_debut
            LIMIT 1";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_debut', $heure, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function supprimerDisponibiliteExacte(PDO $connexion, int $id_veterinaire, string $date, string $heure_debut) {
    $dispo = trouverDisponibiliteExacte($connexion, $id_veterinaire, $date, $heure_debut);
    if (!$dispo) return false;

    supprimerDisponibilite($connexion, (int)$dispo['id_disponibilite']);
    return true;
}

function recreerDisponibiliteDepuisRDV(PDO $connexion, int $id_veterinaire, string $date, string $heure_debut, int $granularite = 30) {
    $existe = trouverDisponibiliteExacte($connexion, $id_veterinaire, $date, $heure_debut);
    if ($existe) return false;

    $heure_db = (strlen($heure_debut) === 5) ? ($heure_debut . ":00") : $heure_debut;

    $debut = new DateTime($date . ' ' . $heure_db);
    $fin = clone $debut;
    $fin->modify("+{$granularite} minutes");

    $sql = "INSERT INTO Disponibilite_Veterinaire
            (id_veterinaire, date_dispo, heure_debut, heure_fin, est_disponible, granularite)
            VALUES (:id_vet, :date_dispo, :heure_debut, :heure_fin, 1, :granularite)";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_veterinaire, PDO::PARAM_INT);
    $stmt->bindValue(':date_dispo', $date, PDO::PARAM_STR);
    $stmt->bindValue(':heure_debut', $debut->format('H:i:s'), PDO::PARAM_STR);
    $stmt->bindValue(':heure_fin', $fin->format('H:i:s'), PDO::PARAM_STR);
    $stmt->bindValue(':granularite', $granularite, PDO::PARAM_INT);
    $stmt->execute();

    return true;
}

function getRDVById(PDO $connexion, int $id_rdv) {
    $sql = "SELECT * FROM Rendez_Vous WHERE id_rendezvous = :id";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id', $id_rdv, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
