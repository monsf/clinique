<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

$rdvs_aujourdhui = getRDVByDate($connexion, $id_veterinaire, date('Y-m-d'));
$rdvs_futurs = getRDVFuturs($connexion, $id_veterinaire);
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);

$total_rdv_aujourdhui = count($rdvs_aujourdhui);
$total_rdv_futurs = count($rdvs_futurs);
$total_disponibilites = count($disponibilites);

// Calendrier du mois actuel
$current_year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$current_month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');

$jours_avec_rdv = getJoursMoisAvecRDV($connexion, $id_veterinaire, $current_year, $current_month);

$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>

<link rel="stylesheet" href="cssVeterinaire/index.css">

<h1>Bonjour, Docteur <?php echo isset($_SESSION['User_Name']) ? htmlspecialchars($_SESSION['User_Name']) : ''; ?> !</h1>

<!-- STATISTIQUES -->
<section class="statistiques">
    <section class="carte-stat">
        <h3>RDV Aujourd'hui</h3>
        <p class="nombre"><?php echo $total_rdv_aujourdhui; ?></p>
        <a href="pageprochainrdv.php?date=<?php echo date('Y-m-d'); ?>" class="btn-stat">Voir</a>
    </section>
    
    <section class="carte-stat">
        <h3>RDV à venir</h3>
        <p class="nombre"><?php echo $total_rdv_futurs; ?></p>
        <a href="pageprochainrdv.php" class="btn-stat">Voir l'agenda</a>
    </section>
    
    <section class="carte-stat">
        <h3>Disponibilités</h3>
        <p class="nombre"><?php echo $total_disponibilites; ?></p>
        <a href="pagedisponibilité.php" class="btn-stat">Gérer</a>
    </section>
    
    <section class="carte-stat carte-action">
        <h3>Nouveau RDV</h3>
        <p class="icone">📅</p>
        <a href="pagePrendreRDV.php" class="btn-stat btn-action">Prendre RDV</a>
    </section>
</section>

<!-- CALENDRIER -->
<section class="calendrier-section">
    <h2>Calendrier - <?php echo $mois_fr[$current_month] . ' ' . $current_year; ?></h2>
    
    <section class="nav-calendrier">
        <?php
        $prev_month = $current_month - 1;
        $prev_year = $current_year;
        if ($prev_month < 1) { $prev_month = 12; $prev_year--; }
        
        $next_month = $current_month + 1;
        $next_year = $current_year;
        if ($next_month > 12) { $next_month = 1; $next_year++; }
        ?>
        <a href="?year=<?php echo $prev_year; ?>&month=<?php echo $prev_month; ?>" class="btn-nav">← Précédent</a>
        <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>" class="btn-nav">Aujourd'hui</a>
        <a href="?year=<?php echo $next_year; ?>&month=<?php echo $next_month; ?>" class="btn-nav">Suivant →</a>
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
        $premier_jour = date('N', mktime(0, 0, 0, $current_month, 1, $current_year));
        $nb_jours = date('t', mktime(0, 0, 0, $current_month, 1, $current_year));
        
        // Cases vides avant le premier jour
        for ($i = 1; $i < $premier_jour; $i++) {
            echo '<section class="jour vide"></section>';
        }
        
        // Jours du mois
        for ($jour = 1; $jour <= $nb_jours; $jour++) {
            $date_str = sprintf('%04d-%02d-%02d', $current_year, $current_month, $jour);
            $est_aujourdhui = ($date_str == date('Y-m-d'));
            $nb_rdv = isset($jours_avec_rdv[$jour]) ? $jours_avec_rdv[$jour] : 0;
            
            $classes = 'jour';
            if ($est_aujourdhui) $classes .= ' aujourdhui';
            if ($nb_rdv > 0) $classes .= ' avec-rdv';
            
            echo '<a href="pageprochainrdv.php?date=' . $date_str . '" class="' . $classes . '">';
            echo '<span class="numero">' . $jour . '</span>';
            if ($nb_rdv > 0) {
                echo '<span class="badge-rdv">' . $nb_rdv . '</span>';
            }
            echo '</a>';
        }
        ?>
    </section>
</section>

<!-- RDV DU JOUR -->
<section class="rdv-aujourdhui">
    <h2>Rendez-vous du jour (<?php echo date('d/m/Y'); ?>)</h2>
    
    <?php if (count($rdvs_aujourdhui) > 0) { ?>
        <section class="liste-rdv-mini">
            <?php foreach ($rdvs_aujourdhui as $rdv) { ?>
                <section class="rdv-mini">
                    <span class="heure"><?php echo substr($rdv['heure_rdv'], 0, 5); ?></span>
                    <span class="animal"><?php echo htmlspecialchars($rdv['animal_nom']); ?></span>
                    <span class="client"><?php echo htmlspecialchars($rdv['proprietaire_nom'] . ' ' . $rdv['proprietaire_prenom']); ?></span>
                    <span class="motif"><?php echo htmlspecialchars($rdv['motif'] ?? ''); ?></span>
                </section>
            <?php } ?>
        </section>
    <?php } else { ?>
        <p class="aucun-rdv">Aucun rendez-vous prévu aujourd'hui.</p>
    <?php } ?>
</section>

<?php include "footerVeterinaire.php"; ?>
