<?php 
require_once "headerAdmin.php";
require_once "../Back-End/RecuperationInformation-Back.php";
require_once "../Back-End/pdo.php";

?>
<link rel="stylesheet" href="cssCommun/pageConexion.css">

<h1>Tous les clients</h1>
<section>
    <h2>Clients</h2>
    <?php
    $client=getInfosClient($connexion);
    foreach ($client as $c) {
        ?> <section> <?php
            echo "
            <h2>{$c['nom']} {$c['prenom']}</h2>";
            $infosAnimal = getInfosAnimalParProp($connexion,$c['id_utilisateur']);
            
            ?><h4>Ses animaux</h4><?php
            foreach ($infosAnimal as $a) {
                $vetInfos = getInfosVeterinaireParID($connexion, $a['id_veterinaire']);
                if(!empty($a)) {
            ?><section> <?php
            
            echo "

            <p>{$a['espece']} {$a['race']} {$a['nom']}<p>
            <p>Suivis par Docteur {$vetInfos['nom']} {$vetInfos['prenom']}</p>";

                }
            ?></section> <?php
        }
    }
        ?>

    </section>

<?php 
include "footerAdmin.php";
?>