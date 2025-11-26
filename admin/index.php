<?php 
require_once "headerAdmin.php";
require_once "../Back-End/RecuperationInformation-Back.php";
?>
<link rel="stylesheet" href="cssAdmin/index.css">

<h1>Bienvenue administrateur</h1>

<?php
$id_vet = !empty($_POST['vet']) ? (int)$_POST['vet'] : null;

$rdvPrevu = getInfosRDV($connexion, $id_vet, 'prévu');


$rdvTermine = getInfosRDV($connexion, $id_vet, 'terminé');


$veterinaires = getInfosVeterinaire($connexion);
?>


<form method="POST" action="" class="filter-form">
    <label for="vet">Filtrer par vétérinaire :</label>
    <select name="vet" id="vet">
        <option value="">-- Tous --</option>
        <?php foreach ($veterinaires as $vet): ?>
            <option value="<?php echo $vet['id_utilisateur'] ?>" <?php echo ($id_vet == $vet['id_utilisateur']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($vet['nom'].' '.$vet['prenom']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filtrer</button>
</form>

<section class="bloc">

    <!-- PROCHAINS RDV -->
    <section class="rdv">
        <h2>Les prochains rendez-vous</h2>
        <section class="info">
            <?php foreach ($rdvPrevu as $rdv):
                $vetInfos = ['nom'=>$rdv['vet_nom'], 'prenom'=>$rdv['vet_prenom']];
                $specialisations = getSpecialisation($connexion, $rdv['id_veterinaire']);
                $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";
                $animalInfos = ['nom'=>$rdv['animal_nom'], 'id_proprietaire'=>$rdv['id_proprietaire']];
                $proprietaireInfos = getInfosUtilisateurID($connexion, $animalInfos['id_proprietaire']);
            ?>
                <section class="rdv-info">
                    <p>Docteur <?= htmlspecialchars($vetInfos['nom'].' '.$vetInfos['prenom']) ?></p>
                    <p>Spécialisation : <?= htmlspecialchars($nomSpec) ?></p>
                    <p>Motif : <?= htmlspecialchars($rdv['motif']) ?></p>
                    <p>Commentaire : <?= ($rdv['commentaire']) ?></p>
                    <p>Animal : <?= htmlspecialchars($animalInfos['nom']) ?></p>
                    <p>Propriétaire : <?= htmlspecialchars($proprietaireInfos['nom'].' '.$proprietaireInfos['prenom']) ?></p>
                </section>
            <?php endforeach; ?>
        </section>
    </section>

    <!-- DERNIERS RDV -->
    <section class="rdv">
        <h2>Les derniers rendez-vous</h2>
        <section class="info">
            <?php foreach ($rdvTermine as $rdv):
                $vetInfos = ['nom'=>$rdv['vet_nom'], 'prenom'=>$rdv['vet_prenom']];
                $specialisations = getSpecialisation($connexion, $rdv['id_veterinaire']);
                $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";
                $animalInfos = ['nom'=>$rdv['animal_nom'], 'id_proprietaire'=>$rdv['id_proprietaire']];
                $proprietaireInfos = getInfosUtilisateurID($connexion, $animalInfos['id_proprietaire']);
            ?>
                <section class="rdv-info">
                    <p>Docteur <?= htmlspecialchars($vetInfos['nom'].' '.$vetInfos['prenom']) ?></p>
                    <p>Spécialisation : <?= htmlspecialchars($nomSpec) ?></p>
                    <p>Motif : <?= htmlspecialchars($rdv['motif']) ?></p>
                    <p>Commentaire : <?= htmlspecialchars($rdv['commentaire']) ?></p>
                    <p>Animal : <?= htmlspecialchars($animalInfos['nom']) ?></p>
                    <p>Propriétaire : <?= htmlspecialchars($proprietaireInfos['nom'].' '.$proprietaireInfos['prenom']) ?></p>
                </section>
            <?php endforeach; ?>
        </section>
    </section>

</section>

<?php include "footerAdmin.php"; ?>