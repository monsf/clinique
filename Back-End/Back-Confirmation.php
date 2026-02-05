<?php 
require_once __DIR__ . "/Back-Choix-Horraire.php";
require_once __DIR__ . "/Mailing.php";

function getInfo(PDO $connexion, int $id_rdv){
    $sql = "SELECT rv.id_veterinaire, rv.date_rdv, rv.heure_rdv,rv.motif FROM Rendez_Vous as rv WHERE id_rendezvous = :id_rdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_rdv", $id_rdv, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetch();
}



function getDateConf(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    $date = new DateTime($Info['date_rdv']);
    $date_formatted = $date->format('D,d,M,Y');
    
    $jours = array('Mon' => 'Lundi', 'Tue' => 'Mardi', 'Wed' => 'Mercredi', 'Thu' => 'Jeudi', 'Fri' => 'Vendredi', 'Sat' => 'Samedi', 'Sun' => 'Dimanche');
    $mois = array('Jan' => 'Janvier', 'Feb' => 'Février', 'Mar' => 'Mars', 'Apr' => 'Avril', 'May' => 'Mai', 'Jun' => 'Juin', 'Jul' => 'Juillet', 'Aug' => 'Août', 'Sep' => 'Septembre', 'Oct' => 'Octobre', 'Nov' => 'Novembre', 'Dec' => 'Décembre');
    
    foreach($mois as $en => $fr) {
        $date_formatted = str_replace($en, $fr, $date_formatted);
    }
    foreach($jours as $en => $fr) {
        $date_formatted = str_replace($en, $fr, $date_formatted);
    }
    
    return $date_formatted;
}

function getHour(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    return $Info['heure_rdv'];
}

function getMotif(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    return $Info['motif'];
}

function getVet(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    $id_vet = $Info["id_veterinaire"];
    $sql = "SELECT nom FROM Utilisateur WHERE id_utilisateur = :id_vet";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_vet", $id_vet, PDO::PARAM_INT);
    $stmt->execute();
    $vet_name = $stmt->fetch();
    return "Dr." . $vet_name['nom'];
}


function renderDate(PDO $connexion, int $id_rdv){
    echo "<p>". getDateConf($connexion, $id_rdv) . "</p>";
}

function renderHour(PDO $connexion, int $id_rdv){
    echo "<p>". getHour($connexion, $id_rdv) . "</p>";
}

function renderMotif(PDO $connexion, int $id_rdv){
    echo "<p>" . getMotif($connexion, $id_rdv) ."</p>";
}

function renderVet(PDO $connexion, int $id_rdv){
    echo "<p>" . getVet($connexion, $id_rdv) ."</p>";
}


function mailing(PDO $connexion, int $id_rdv){
    $date = getDateConf($connexion, $id_rdv);
    $heure = getHour($connexion, $id_rdv);
    
    MailRDV($_SESSION['User_Mail'], $date, $heure);
}
?>