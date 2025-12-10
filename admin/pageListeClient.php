<?php 
require_once "headerAdmin.php";
require_once "../Back-End/RecuperationInformation-Back.php";
require_once "../Back-End/pdo.php";
?>

<link rel="stylesheet" href="cssAdmin/pageListeClient.css">

<h1>Tous les clients</h1>

<section class="clients-section">
    <?php
    $clients = getInfosClient($connexion);
    foreach ($clients as $client): 
        $infosAnimal = getInfosAnimalParProp($connexion, $client['id_utilisateur']);
    ?>
        <section class="carte-client">
            <h2><?= htmlspecialchars($client['nom']) ?> <?= htmlspecialchars($client['prenom']) ?></h2>
            
            <?php if(!empty($infosAnimal)): ?>
                <h4>Animaux</h4>
                <div class="liste-animaux">
                    <?php foreach($infosAnimal as $animal): 
                        $vetInfos = getInfosVeterinaireParID($connexion, $animal['id_veterinaire']);
                    ?>
                        <div class="animal-card">
                            <p><?= htmlspecialchars($animal['espece']) ?>
                             <?php if (isset($animal['race'])) {
                                    echo $animal['race'];
                                } else {
                                    echo "Race non spécifié ";
                                }
                            ?> 
                             <?= htmlspecialchars($animal['nom']) ?></p>
                            <p class="vet">Suivi par Dr <?= htmlspecialchars($vetInfos['nom']) ?> <?= htmlspecialchars($vetInfos['prenom']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Aucun animal enregistré</p>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</section>

<?php 
include "footerAdmin.php";
?>
