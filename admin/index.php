<?php
require_once "headerAdmin.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

// ===== Statistiques =====

// Nombre de vétérinaires
$veterinaires = getInfosVeterinaire($connexion);
$total_veterinaires = count($veterinaires);

// Nombre de clients
$clients = getAllClients($connexion);
$total_clients = count($clients);

$date_aujourdhui = date('Y-m-d');

// RDV du jour pour tous les vétérinaires
$rdvs_aujourdhui = [];
foreach ($veterinaires as $vet) {
    $rdvs_aujourdhui = array_merge($rdvs_aujourdhui, getRDVByDate($connexion, $vet['id_utilisateur'], $date_aujourdhui));
}
$total_rdv_aujourdhui = count($rdvs_aujourdhui);

// RDV futurs pour tous les vétérinaires
$rdvs_futurs = [];
foreach ($veterinaires as $vet) {
    $rdvs_futurs = array_merge($rdvs_futurs, getRDVFuturs($connexion, $vet['id_utilisateur']));
}
$total_rdv_futurs = count($rdvs_futurs);

// ===== Calendrier =====
$annee_courante = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$mois_courant = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');

// Jours du mois avec RDV pour tous les vétérinaires
$jours_avec_rdv = [];
foreach ($veterinaires as $vet) {
    $jours = getJoursMoisAvecRDV($connexion, $vet['id_utilisateur'], $annee_courante, $mois_courant);
    foreach ($jours as $jour => $nb) {
        $jours_avec_rdv[$jour] = ($jours_avec_rdv[$jour] ?? 0) + $nb;
    }
}

$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>

<link rel="stylesheet" href="cssAdmin/index.css">

<h1>Bienvenue administrateur</h1>

<!-- STATISTIQUES -->
<section class="statistiques">
    <section class="carte-stat">
        <h3>Vétérinaires</h3>
        <p class="nombre"><?= $total_veterinaires ?></p>
        <a href="pageGererEquipe.php" class="btn-stat">Gérer</a>
    </section>

    <section class="carte-stat">
        <h3>Clients</h3>
        <p class="nombre"><?= $total_clients ?></p>
        <a href="pageListeClient.php" class="btn-stat">Voir</a>
    </section>

    <section class="carte-stat">
        <h3>RDV du jour</h3>
        <p class="nombre"><?= $total_rdv_aujourdhui ?></p>
        <a href="pageCalendrier.php?date=<?= $date_aujourdhui ?>" class="btn-stat">Voir</a>
    </section>

    <section class="carte-stat">
        <h3>RDV à venir</h3>
        <p class="nombre"><?= $total_rdv_futurs ?></p>
        <a href="pageCalendrier.php" class="btn-stat">Consulter</a>
    </section>
</section>

<!-- CALENDRIER -->
<section class="calendrier-section">
    <h2>Calendrier - <?= $mois_fr[$mois_courant] . ' ' . $annee_courante ?></h2>

    <section class="nav-calendrier">
        <?php
        $mois_precedent = $mois_courant - 1; 
        $annee_precedente = $annee_courante;
        if ($mois_precedent < 1) { $mois_precedent = 12; $annee_precedente--; }

        $mois_suivant = $mois_courant + 1; 
        $annee_suivante = $annee_courante;
        if ($mois_suivant > 12) { $mois_suivant = 1; $annee_suivante++; }
        ?>
        <a href="?year=<?= $annee_precedente ?>&month=<?= $mois_precedent ?>" class="btn-nav">← Précédent</a>
        <a href="?year=<?= date('Y') ?>&month=<?= date('m') ?>" class="btn-nav">Aujourd'hui</a>
        <a href="?year=<?= $annee_suivante ?>&month=<?= $mois_suivant ?>" class="btn-nav">Suivant →</a>
    </section>

    <section class="calendrier">
        <section class="jour-header">Lun</section>
        <section class="jour-header">Mar</section>
        <section class="jour-header">Mer</section>
        <section class="jour-header">Jeu</section>
        <section class="jour-header">Ven</section>
        <section class="jour-header">Sam</section>
        <section class="jour-header">Dim</section>

        <?php
        $premier_jour_du_mois = date('N', mktime(0, 0, 0, $mois_courant, 1, $annee_courante));
        $nombre_jours_mois = date('t', mktime(0, 0, 0, $mois_courant, 1, $annee_courante));

        // Cases vides avant le premier jour
        for ($i = 1; $i < $premier_jour_du_mois; $i++) echo '<section class="jour vide"></section>';

        // Jours du mois
        for ($jour = 1; $jour <= $nombre_jours_mois; $jour++) {
            $date_str = sprintf('%04d-%02d-%02d', $annee_courante, $mois_courant, $jour);
            $est_aujourdhui = ($date_str == date('Y-m-d'));
            $nb_rdv = $jours_avec_rdv[$jour] ?? 0;

            $classes = 'jour';
            if ($est_aujourdhui) $classes .= ' aujourdhui';
            if ($nb_rdv > 0) $classes .= ' avec-rdv';

            echo '<a href="pageCalendrier.php?date='.$date_str.'" class="'.$classes.'">';
            echo '<span class="numero">'.$jour.'</span>';
            if ($nb_rdv > 0) echo '<span class="badge-rdv">'.$nb_rdv.'</span>';
            echo '</a>';
        }
        ?>
    </section>
</section>

<!-- RDV DU JOUR -->
<section class="rdv-aujourdhui">
    <h2>Rendez-vous du jour (<?= date('d/m/Y') ?>)</h2>
    <?php if (!empty($rdvs_aujourdhui)) : ?>
        <section class="liste-rdv-mini">
            <?php foreach ($rdvs_aujourdhui as $rdv) : ?>
                <section class="rdv-mini">
                    <span class="heure"><?= substr($rdv['heure_rdv'], 0, 5) ?></span>
                    <span class="animal"><?= htmlspecialchars($rdv['animal_nom']) ?></span>
                    <span class="client"><?= htmlspecialchars($rdv['proprietaire_nom'].' '.$rdv['proprietaire_prenom']) ?></span>
                    <span class="motif"><?= htmlspecialchars($rdv['motif']) ?></span>
                    <span class="vet">Dr. <?= htmlspecialchars($rdv['vet_nom'].' '.$rdv['vet_prenom']) ?></span>
                </section>
            <?php endforeach; ?>
        </section>
    <?php else : ?>
        <p class="aucun-rdv">Aucun rendez-vous prévu aujourd'hui.</p>
    <?php endif; ?>
</section>

<?php include "footerAdmin.php"; ?>
