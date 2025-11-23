<?php
require_once "pdo.php";

    function estClient(PDO $connexion, int $id_utilisateur): bool {
        $sql = "SELECT id_utilisateur FROM utilisateur WHERE mail = :mail AND LOWER(role) = 'client'";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user !== false;
    }

    function estVeterinaire(PDO $connexion, int $id_utilisateur): bool {
        $sql = "SELECT id_utilisateur FROM utilisateur WHERE id_utilisateur = :id_utilisateur AND LOWER(role) = 'veterinaire'";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user !== false;
    }

    function estAdmin(PDO $connexion, int $id_utilisateur): bool {
        $sql = "SELECT id_utilisateur FROM utilisateur WHERE id_utilisateur = :id_utilisateur AND LOWER(role) = 'admin'";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user !== false;
    }
?>