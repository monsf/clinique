<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

// Récupération de l'ID du vétérinaire connecté
$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Récupération des filtres
$filtre_type = isset($_GET['type']) ? $_GET['type'] : 'futurs';
$filtre_animal = isset($_GET['animal']) ? (int)$_GET['animal'] : 0;

// Récupération des RDV selon les filtres
if ($filtre_animal > 0) {
    $rdvs = getRDVByAnimal($connexion, $id_veterinaire, $filtre_animal);
} elseif ($filtre_type == 'passes') {
    $rdvs = getRDVPasses($connexion, $id_veterinaire);
} else {
    $rdvs = getRDVFuturs($connexion, $id_veterinaire);
}

// Récupération de la liste des animaux pour le filtre
$animaux_liste = getAnimauxVeterinaire($connexion, $id_veterinaire);

?>
<link rel="stylesheet" href="cssVeterinaire/pageprochainrdv.css">

<h1>Mon agenda</h1>

<section class="filtres">
    <form method="GET" action="">
        <fieldset>
            <legend>Type de rendez-vous</legend>
            <label><input type="radio" name="type" value="futurs" <?php echo ($filtre_type == 'futurs') ? 'checked' : ''; ?> onchange="this.form.submit()"> Rendez-vous à venir</label>
            <label><input type="radio" name="type" value="passes" <?php echo ($filtre_type == 'passes') ? 'checked' : ''; ?> onchange="this.form.submit()"> Rendez-vous passés</label>
        </fieldset>

        <fieldset>
            <legend>Filtrer par animal</legend>
            <select name="animal" onchange="this.form.submit()">
                <option value="0" <?php echo ($filtre_animal == 0) ? 'selected' : ''; ?>>Tous les animaux</option>
                <?php foreach ($animaux_liste as $animal) { ?>
                    <option value="<?php echo $animal['id_animal']; ?>" 
                            <?php echo ($filtre_animal == $animal['id_animal']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($animal['nom']); ?>
                    </option>
                <?php } ?>
            </select>
        </fieldset>

        <a href="pageprochainrdv.php" class="btn btn-reset">Réinitialiser les filtres</a>
    </form>
</section>

<section class="liste-rdv">
    <?php if (count($rdvs) > 0) { ?>
        <?php foreach ($rdvs as $rdv) { 
            $date = new DateTime($rdv['date_rdv']);
            $date_formatted = $date->format('d/m/Y');
        ?>
            <section class="carte-rdv <?php echo $rdv['statut']; ?>">
                <section class="rdv-header">
                    <h3><?php echo htmlspecialchars($rdv['animal_nom']); ?></h3>
                    <span class="statut-badge <?php echo $rdv['statut']; ?>"><?php echo htmlspecialchars($rdv['statut']); ?></span>
                </section>
                
                <section class="rdv-info">
                    <p><strong>Date:</strong> <?php echo $date_formatted; ?></p>
                    <p><strong>Heure:</strong> <?php echo htmlspecialchars($rdv['heure_rdv']); ?></p>
                    <p><strong>Motif:</strong> <?php echo htmlspecialchars($rdv['motif'] ?? 'Non spécifié'); ?></p>
                    
                    <?php if ($rdv['commentaire']) { ?>
                        <p><strong>Commentaire:</strong> <?php echo htmlspecialchars($rdv['commentaire']); ?></p>
                    <?php } ?>
                </section>

                <section class="info-animal">
                    <h4>Informations animal</h4>
                    <p><strong>Espèce:</strong> <?php echo htmlspecialchars($rdv['espece'] ?? 'Non spécifié'); ?></p>
                    <p><strong>Race:</strong> <?php echo htmlspecialchars($rdv['race'] ?? 'Non spécifié'); ?></p>
                </section>

                <section class="info-proprietaire">
                    <h4>Propriétaire</h4>
                    <p><?php echo htmlspecialchars($rdv['proprietaire_nom'] . ' ' . $rdv['proprietaire_prenom']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($rdv['email']); ?></p>
                    <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($rdv['telephone'] ?? 'Non renseigné'); ?></p>
                </section>
            </section>
        <?php } ?>
    <?php } else { ?>
        <p class="aucun-resultat">Aucun rendez-vous trouvé avec ces critères.</p>
    <?php } ?>
</section>

<?php include "footerVeterinaire.php"; ?>
