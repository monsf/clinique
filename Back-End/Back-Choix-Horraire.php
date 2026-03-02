<?php 
require_once __DIR__ . "/pdo.php";



function getFreeDay(PDO $connexion, int $id_vet_concerned){
    setlocale(LC_TIME, 'fr_FR.UTF-8');
    $sql = "SELECT DISTINCT dv.date_dispo FROM  Disponibilite_Veterinaire AS dv WHERE dv.id_veterinaire = :idveto AND dv.est_disponible = 1" ;
    $stmt = $connexion->prepare($sql);
    $stmt ->bindValue(":idveto", $id_vet_concerned,PDO::PARAM_INT);
    $stmt -> execute();
    $date = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $dateformaté = [];
    $jours = ['Mon' => 'Lundi', 'Tue' => 'Mardi', 'Wed' => 'Mercredi', 'Thu' => 'Jeudi', 'Fri' => 'Vendredi', 'Sat' => 'Samedi', 'Sun' => 'Dimanche'];
    $mois = ['Jan' => 'Janvier', 'Feb' => 'Février', 'Mar' => 'Mars', 'Apr' => 'Avril', 'May' => 'Mai', 'Jun' => 'Juin', 'Jul' => 'Juillet', 'Aug' => 'Août', 'Sep' => 'Septembre', 'Oct' => 'Octobre', 'Nov' => 'Novembre', 'Dec' => 'Décembre'];
    foreach($date as $dat){
        $dateobj = new DateTime($dat['date_dispo']);
        $dateFormatee = $dateobj->format('D,d,M,Y');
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
    
    $moisFr = ['janvier' => '01', 'février' => '02', 'mars' => '03', 'avril' => '04', 'mai' => '05', 'juin' => '06', 
           'juillet' => '07', 'août' => '08', 'septembre' => '09', 'octobre' => '10', 'novembre' => '11', 'décembre' => '12'];
    
    $moisNum = $moisFr[strtolower($mois)] ?? '00';  // Sécurité au cas où
    
    return $annee . '-' . $moisNum . '-' . $numJour;
}

function getFreeTime(PDO $connexion, int $id_vet_concerned, String $date_concerned){
    $sql= "SELECT id_disponibilite, heure_debut, heure_fin FROM Disponibilite_Veterinaire as dv where id_veterinaire = :id_vet_concerned AND date_dispo = :date_dispo AND est_disponible = 1";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_vet_concerned",$id_vet_concerned,PDO::PARAM_INT);
    $stmt->bindValue(":date_dispo", $date_concerned, PDO::PARAM_STR);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $result;
}


function renderDispoDay(PDO $connexion, int $id_vet_concerned, $selectedDate = null){
    $DayDispo = getFreeDay($connexion, $id_vet_concerned);
    echo '<option value="">Choisir une date</option>';
    
    foreach($DayDispo as $Day){
        $valeurSql = unformatDate($Day);
        $selected = ($valeurSql === $selectedDate) ? 'selected' : '';
        
        echo '<option value="' . $valeurSql . '" ' . $selected . '>' . $Day . '</option>';
    }
}


function renderDispoTime(PDO $connexion, int $id_vet_concerned, String $date_concerned){
    $timeDispo = getFreeTime($connexion,$id_vet_concerned,$date_concerned);
    foreach ($timeDispo as $creneau){
        echo '<a href="pageInfoRDV.php?id_creneau=' . $creneau['id_disponibilite'] . '&id_vet='. $id_vet_concerned . '">
        <li class="creneau">' . $creneau['heure_debut'] . ' - ' . $creneau['heure_fin'] .'</li> </a>';
    }
}



?>