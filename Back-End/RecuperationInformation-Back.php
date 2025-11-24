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

    function getInfosRDV (PDO $conn): array {
        $sql = "SELECT * FROM Rendez_Vous r
        JOIN Utilisateur u ON r.id_veterinaire=u.id_utilisateur
        JOIN Animal a ON a.id_animal=r.id_animal;";
        $stmt = $conn->query($sql);
        $rdv = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $rdv;
    }

?>