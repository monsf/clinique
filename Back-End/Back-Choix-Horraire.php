<?php 
require_once "pdo.php";



function getFreeDay(PDO $connexion, int $id_vet_concerned){
    setlocale(LC_TIME, 'fr_FR.UTF-8');
    $sql = "SELECT DISTINCT dv.date_dispo FROM  Disponibilite_Veterinaire AS dv WHERE dv.id_veterinaire = :idveto";
    $stmt = $connexion->prepare($sql);
    $stmt ->bindValue(":idveto", $id_vet_concerned,PDO::PARAM_INT);
    $stmt -> execute();
    $date = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $dateformaté = [];
    $jours = ['Mon' => 'Lundi', 'Tue' => 'Mardi', 'Wed' => 'Mercredi', 'Thu' => 'Jeudi', 'Fri' => 'Vendredi', 'Sat' => 'Samedi', 'Sun' => 'Dimanche'];
    $mois = ['Jan' => 'Janv', 'Feb' => 'Févr', 'Mar' => 'Mars', 'Apr' => 'Avr', 'May' => 'Mai', 'Jun' => 'Juin', 'Jul' => 'Juil', 'Aug' => 'Août', 'Sep' => 'Sept', 'Oct' => 'Oct', 'Nov' => 'Nov', 'Dec' => 'Déc'];
    foreach($date as $dat){
        $dateobj = new DateTime($dat['date_dispo']);
        $dateFormatee = $dateobj->format('D d M Y');
        $dateFormatee = str_replace(array_keys($mois), array_values($mois), $dateFormatee);
        $dateFormatee = str_replace(array_keys($jours), array_values($jours), $dateFormatee);
        $dateformaté[] = $dateFormatee;
    }
    return $dateformaté;
}

function unformatDate(string $date){
    $parties = explode(',', $date);
    
    if(count($parties) != 4) {
        return "Format invalide: $date";
    }
    
    $jour = $parties[0];
    $numJour = $parties[1];
    $mois = $parties[2];
    $annee = $parties[3];
    
    $moisFr = ['janv' => '01', 'févr' => '02', 'mars' => '03', 'avr' => '04', 'mai' => '05', 'juin' => '06', 
               'juil' => '07', 'août' => '08', 'sept' => '09', 'oct' => '10', 'nov' => '11', 'déc' => '12'];
    
    $moisNum = $moisFr[strtolower($mois)] ?? '00';  // Sécurité au cas où
    
    return $annee . '-' . $moisNum . '-' . $numJour;
}

function renderDispoDay(PDO $connexion, int $id_vet_concerned){
    $DayDispo = getFreeDay($connexion, $id_vet_concerned);
    foreach($DayDispo as $Day){
        echo '<option value="' . unformatDate($Day) . '">' . $Day . '</option>';
    }
}

?>