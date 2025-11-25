<?php 
require_once "headerAdmin.php";
require_once "../Back-End/RecuperationInformation-Back.php";

?>
<link rel="stylesheet" href="cssAdmin/index.css">

<h1>Bienvenue administrateur</h1>

<section class="bloc">

    <?php $rdvInfos = getInfosRDV($connexion); ?>
    <section class="rdv">
    <h2>Les prochains rendez-vous</h2>
    <section class="info">
    <?php foreach ($rdvInfos as $rdv) {
        // Infos du vétérinaire
        $vetInfos = getInfosUtilisateurID($connexion, $rdv['id_veterinaire']);

        // Liste des spécialisations → toujours tableau
        $specialisations = getSpecialisation($connexion, $rdv['id_veterinaire']);
        $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";

        $animalInfos = getInfosAnimal($connexion, $rdv['id_animal']);
    
        $proprietaireInfos = getInfosUtilisateurID($connexion, $animalInfos['id_proprietaire']);

        if ($rdv['statut'] == 'prévu') {
            ?><section class="rdv-info"> <?php
            echo "
            <p>Docteur {$vetInfos['nom']} {$vetInfos['prenom']}<p>
            <p>Spécialisation : {$nomSpec}<p>
            <p>Motif : {$rdv['motif']}<p>
            <p>Commentaire : {$rdv['commentaire']}<p>
            <p>Animal : {$rdv['nom']}<br>
            <p>Propriétaire : {$proprietaireInfos['nom']} {$proprietaireInfos['prenom']}</p>";
            ?></section> <?php
        }

        
    }
    ?>
    </section>
    </section>


    <section class="rdv">
    <h2>Les derniers rendez-vous</h2>
     <section class="info">
    <?php foreach ($rdvInfos as $rdv) {

        // Infos du vétérinaire
        $vetInfos = getInfosUtilisateurID($connexion, $rdv['id_veterinaire']);

        // Liste des spécialisations → toujours tableau
        $specialisations = getSpecialisation($connexion, $rdv['id_veterinaire']);
        $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";

        $animalInfos = getInfosAnimal($connexion, $rdv['id_animal']);
    
        $proprietaireInfos = getInfosUtilisateurID($connexion, $animalInfos['id_proprietaire']);
        if ($rdv['statut'] == 'terminé') {
            ?><section class="rdv-info"> <?php
            echo "
            <p>Docteur {$vetInfos['nom']} {$vetInfos['prenom']}<p>
            <p>Spécialisation : {$nomSpec}<p>
            <p>Motif : {$rdv['motif']}<p>
            <p>Commentaire : {$rdv['commentaire']}<p>
            <p>Animal : {$rdv['nom']}<br>
            <p>Propriétaire : {$proprietaireInfos['nom']} {$proprietaireInfos['prenom']}</p>";
            
            ?></section> <?php
        }
        
    }
    ?>
    </section>
</section>
</section>
<?php 
include "footerAdmin.php";
?>