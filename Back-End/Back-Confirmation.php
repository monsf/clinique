<?php 
require_once "Back-Choix-Horraire.php";
function getInfo(PDO $connexion, int $id_rdv){
    $sql = "SELECT rv.id_veterinaire, rv.date_rdv, rv.heure_rdv,rv.motif FROM Rendez_Vous as rv WHERE id_rendezvous = :id_rdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_rdv", $id_rdv, PDO::PARAM_INT);
    $stmt->execute();
    
    return $stmt->fetch();
}

function renderDate(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    $date = new DateTime($Info['date_rdv']);
    $date_formatted = $date->format('D,d,M,Y');
    
    $jours = array('Mon' => 'Lundi', 'Tue' => 'Mardi', 'Wed' => 'Mercredi', 'Thu' => 'Jeudi', 'Fri' => 'Vendredi', 'Sat' => 'Samedi', 'Sun' => 'Dimanche');
    $mois = array('Jan' => 'Janvier', 'Feb' => 'Février', 'Mar' => 'Mars', 'Apr' => 'Avril', 'May' => 'Mai', 'Jun' => 'Juin', 'Jul' => 'Juillet', 'Aug' => 'Août', 'Sep' => 'Septembre', 'Oct' => 'Octobre', 'Nov' => 'Novembre', 'Dec' => 'Décembre');
    
    foreach($jours as $en => $fr) {
        $date_formatted = str_replace($en, $fr, $date_formatted);
    }
    foreach($mois as $en => $fr) {
        $date_formatted = str_replace($en, $fr, $date_formatted);
    }
    
    echo "<p>". $date_formatted . "</p>";
}

function renderHour(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    echo "<p>". $Info['heure_rdv'] . "</p>";
}

function renderMotif(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    echo "<p>" . $Info['motif'] ."</p>";
}

function renderVet(PDO $connexion, int $id_rdv){
    $Info = getInfo($connexion,$id_rdv);
    $id_vet = $Info["id_veterinaire"];
    $sql = "SELECT nom FROM Utilisateur WHERE id_utilisateur = :id_vet";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(":id_vet", $id_vet, PDO::PARAM_INT);
    $stmt->execute();
    $vet_name = $stmt->fetch();
    echo "<p> Dr." . $vet_name['nom']."</p>";
}
?>