<?php
require_once __DIR__ . "/pdo.php";
require_once __DIR__ . "/../config.php";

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

function random_vet($vetosGroupes){
    $id_vet_dispos = [];
    $i = 0;
    foreach($vetosGroupes as $vetos){
        $id_vet_dispos[$i] = $vetos['id_utilisateur'];
        $i++;
    }
    $cle_aleatoire = array_rand($id_vet_dispos);

    return $id_vet_dispos[$cle_aleatoire];

}


function renduVetDispo(PDO $connexion){
    $vetosGroupes = getFreeVet($connexion);
    echo '<a href="' . COMMUN_URL . 'pageChoisirHoraire.php?id_vet='. random_vet($vetosGroupes).'"><li class="infoVet">
                <span class="nimporteVet">N\'importe</span>
            </li></a> ';
    foreach($vetosGroupes as $vet){
        $specs = implode(', ', $vet['specialisations']);
        echo "<a href=\"" . COMMUN_URL . "pageChoisirHoraire.php?id_vet=" . $vet['id_utilisateur'] . "\">
                    <li class=\"infoVet\">
                        <span class=\"nomVet\">" . $vet['prenom'] . ' ' . $vet['nom'] . "</span>
                        <span class=\"specVet\">" . $specs . "</span>
                    </li>
                </a>";
    }
}

function getSpecialisation(PDO $connexion){
    $sql = "SELECT DISTINCT specialisation FROM Specialisation_Veterinaire";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function renduSpecialisation(PDO $connexion, $selectedSpec = "0"){
    $specialisation = getSpecialisation($connexion);
    echo '<option value="0" ' . ($selectedSpec == "0" ? 'selected' : '') . '> N\'importe </option>';
    foreach ($specialisation as $specia) {
        $valeur = htmlspecialchars($specia['specialisation']);
        $selected = ($valeur === $selectedSpec) ? 'selected' : '';
        echo '<option value="' . $valeur . '" ' . $selected . '> ' . $valeur . '</option>';
    }
}


function getVetDispoSpecia(PDO $connexion, string $nomSpecia){
    $sql ="SELECT DISTINCT u.id_utilisateur, u.prenom, u.nom, sv.specialisation 
           FROM Utilisateur AS u 
           INNER JOIN Disponibilite_Veterinaire AS dv ON u.id_utilisateur = dv.id_veterinaire 
           INNER JOIN Specialisation_Veterinaire AS sv ON u.id_utilisateur = sv.id_veterinaire 
           WHERE sv.specialisation = :nomSpecia 
           AND dv.est_disponible = 1 
           AND u.role = 'veterinaire'";
           
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":nomSpecia", $nomSpecia, PDO::PARAM_STR);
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


function renduVetDispoSpecia(PDO $connexion, string $nomSpecia){
    $vets = getVetDispoSpecia($connexion, $nomSpecia);
    if(!empty($vets)){
        foreach($vets as $vet){
            $specs = implode(', ', $vet['specialisations']);
            echo "<a href=\"" . COMMUN_URL . "pageChoisirHoraire.php?id_vet=" . $vet['id_utilisateur'] . "\">
                        <li class=\"infoVet\">
                            <span class=\"nomVet\">" . htmlspecialchars($vet['prenom']) . ' ' . htmlspecialchars($vet['nom']) . "</span>
                            <span class=\"specVet\">" . htmlspecialchars($specs) . "</span>
                        </li>
                    </a>";
        }
    }
    else {
        echo "<p> Aucun vétérinaire ne semble disponible pour cette spécialité. </p>";
    }
}
?>