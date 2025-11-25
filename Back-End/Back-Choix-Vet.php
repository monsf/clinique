<?php
require_once "pdo.php";
function getFreeVet(PDO $connexion){
    $sql = "SELECT DISTINCT u.id_utilisateur, u.prenom, u.nom, sv.specialisation FROM Utilisateur AS u INNER JOIN Disponibilite_Veterinaire AS dv ON u.id_utilisateur = dv.id_veterinaire INNER JOIN Specialisation_Veterinaire AS sv ON u.id_utilisateur = sv.id_veterinaire WHERE dv.est_disponible = 1 AND u.role = 'veterinaire'";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();

    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $vetosGroupes = [];

    foreach($resultats as $row) {
        $id = $row['id_utilisateur'];
        if (!isset($vetosGroupes[$id])){
            $vetosGroupes[$id] = [
                'id_utilisateur' => $row['id_utilisateur'],
                'prenom' => $row['prenom'],
                'nom' => $row['nom'],
                'specialisations' => []
            ];
        }
        $vetosGroupes[$id]['specialisations'][] = $row['specialisation'];
    }
    return $vetosGroupes;
}


function renduVetDispo(PDO $connexion){
    $vetosGroupes = getFreeVet($connexion);
    foreach($vetosGroupes as $vet){
        $specs = implode(', ', $vet['specialisations']);
        echo "<a href=\"../commun/pageChoisirHoraire.php?id_vet=" . $vet['id_utilisateur'] . "\">
                    <li class=\"infoVet\">
                        <span class=\"nomVet\">" . $vet['prenom'] . ' ' . $vet['nom'] . "</span>
                        <span class=\"specVet\">" . $specs . "</span>
                    </li>
                </a>";
    }
}

?>