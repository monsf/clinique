<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Récupération des filtres
$filtre_type = isset($_GET['type']) ? $_GET['type'] : 'futurs';
$filtre_animal = isset($_GET['animal']) ? (int)$_GET['animal'] : 0;
$filtre_client = isset($_GET['client']) ? (int)$_GET['client'] : 0;
$filtre_date = isset($_GET['date']) ? $_GET['date'] : '';

// Récupération des RDV selon les filtres
if (!empty($filtre_date)) {
    $rdvs = getRDVByDate($connexion, $id_veterinaire, $filtre_date);
} elseif ($filtre_animal > 0) {
    $rdvs = getRDVByAnimal($connexion, $id_veterinaire, $filtre_animal);
} elseif ($filtre_client > 0) {
    $rdvs = getRDVByProprietaire($connexion, $id_veterinaire, $filtre_client);
} elseif ($filtre_type == 'passes') {
    $rdvs = getRDVPasses($connexion, $id_veterinaire);
} else {
    $rdvs = getRDVFuturs($connexion, $id_veterinaire);
}

// Listes pour les filtres
$animaux_liste = getAnimauxVeterinaire($connexion, $id_veterinaire);
$clients_liste = getProprietairesVeterinaire($connexion, $id_veterinaire);

// Calendrier
$current_year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');
$current_month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
$jours_avec_rdv = getJoursMoisAvecRDV($connexion, $id_veterinaire, $current_year, $current_month);

$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];

// Actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id_rdv = (int)$_GET['id'];
    if ($_GET['action'] == 'annuler') {
        annulerRDV($connexion, $id_rdv);
        header('Location: pageprochainrdv.php?msg=annule');
        exit();
    } elseif ($_GET['action'] == 'terminer') {
        terminerRDV($connexion, $id_rdv);
        header('Location: pageprochainrdv.php?msg=termine');
        exit();
    }
}
?>

<link rel="stylesheet" href="cssVeterinaire/pageprochainrdv.css">

<h1>Mon Agenda</h1>

<?php if (isset($_GET['msg'])) { ?>
    <section class="message-success">
        <?php 
        if ($_GET['msg'] == 'annule') echo "Rendez-vous annulé avec succès.";
        elseif ($_GET['msg'] == 'termine') echo "Rendez-vous marqué comme terminé.";
        ?>
    </section>
<?php } ?>

<section class="contenu-agenda">
    <!-- COLONNE GAUCHE : CALENDRIER -->
    <section class="colonne-calendrier">
        <section class="mini-calendrier">
            <h3><?php echo $mois_fr[$current_month] . ' ' . $current_year; ?></h3>
            
            <section class="nav-cal">
                <?php
                $prev_month = $current_month - 1;
                $prev_year = $current_year;
                if ($prev_month < 1) { $prev_month = 12; $prev_year--; }
                
                $next_month = $current_month + 1;
                $next_year = $current_year;
                if ($next_month > 12) { $next_month = 1; $next_year++; }
                ?>
                <a href="?year=<?php echo $prev_year; ?>&month=<?php echo $prev_month; ?>&type=<?php echo $filtre_type; ?>">←</a>
                <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>&type=<?php echo $filtre_type; ?>">Auj.</a>
                <a href="?year=<?php echo $next_year; ?>&month=<?php echo $next_month; ?>&type=<?php echo $filtre_type; ?>">→</a>
            </section>
            
            <section class="grille-cal">
                <span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span>
                
                <?php
                $premier_jour = date('N', mktime(0, 0, 0, $current_month, 1, $current_year));
                $nb_jours = date('t', mktime(0, 0, 0, $current_month, 1, $current_year));
                
                for ($i = 1; $i < $premier_jour; $i++) {
                    echo '<span class="vide"></span>';
                }
                
                for ($jour = 1; $jour <= $nb_jours; $jour++) {
                    $date_str = sprintf('%04d-%02d-%02d', $current_year, $current_month, $jour);
                    $est_aujourdhui = ($date_str == date('Y-m-d'));
                    $est_selectionne = ($date_str == $filtre_date);
                    $nb_rdv = isset($jours_avec_rdv[$jour]) ? $jours_avec_rdv[$jour] : 0;
                    
                    $classes = '';
                    if ($est_aujourdhui) $classes .= ' aujourdhui';
                    if ($est_selectionne) $classes .= ' selectionne';
                    if ($nb_rdv > 0) $classes .= ' avec-rdv';
                    
                    echo '<a href="?date=' . $date_str . '&year=' . $current_year . '&month=' . $current_month . '" class="' . $classes . '">' . $jour;
                    if ($nb_rdv > 0) echo '<span class="point"></span>';
                    echo '</a>';
                }
                ?>
            </section>
        </section>
        
        <!-- FILTRES -->
        <section class="filtres">
            <h3>Filtres</h3>
            <form method="GET" action="">
                <input type="hidden" name="year" value="<?php echo $current_year; ?>">
                <input type="hidden" name="month" value="<?php echo $current_month; ?>">
                
                <label class="filtre-radio">
                    <input type="radio" name="type" value="futurs" <?php echo ($filtre_type == 'futurs' && empty($filtre_date)) ? 'checked' : ''; ?> onchange="this.form.submit()">
                    RDV à venir
                </label>
                
                <label class="filtre-radio">
                    <input type="radio" name="type" value="passes" <?php echo ($filtre_type == 'passes') ? 'checked' : ''; ?> onchange="this.form.submit()">
                    RDV passés
                </label>
                
                <label for="animal">Animal</label>
                <select name="animal" id="animal" onchange="this.form.submit()">
                    <option value="0">Tous les animaux</option>
                    <?php foreach ($animaux_liste as $animal) { ?>
                        <option value="<?php echo $animal['id_animal']; ?>" <?php echo ($filtre_animal == $animal['id_animal']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($animal['nom']); ?>
                        </option>
                    <?php } ?>
                </select>
                
                <label for="client">Client</label>
                <select name="client" id="client" onchange="this.form.submit()">
                    <option value="0">Tous les clients</option>
                    <?php foreach ($clients_liste as $client) { ?>
                        <option value="<?php echo $client['id_utilisateur']; ?>" <?php echo ($filtre_client == $client['id_utilisateur']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($client['nom'] . ' ' . $client['prenom']); ?>
                        </option>
                    <?php } ?>
                </select>
                
                <a href="pageprochainrdv.php" class="btn-reset">Réinitialiser</a>
            </form>
        </section>
    </section>
    
    <!-- COLONNE DROITE : LISTE RDV -->
    <section class="colonne-rdv">
        <?php if (!empty($filtre_date)) { ?>
            <h2>Rendez-vous du <?php echo date('d/m/Y', strtotime($filtre_date)); ?></h2>
        <?php } elseif ($filtre_type == 'passes') { ?>
            <h2>Rendez-vous passés</h2>
        <?php } else { ?>
            <h2>Rendez-vous à venir</h2>
        <?php } ?>
        
        <?php if (count($rdvs) > 0) { ?>
            <section class="liste-rdv">
                <?php foreach ($rdvs as $rdv) { 
                    $date = new DateTime($rdv['date_rdv']);
                    $date_formatted = $date->format('d/m/Y');
                    $heure = substr($rdv['heure_rdv'], 0, 5);
                ?>
                    <section class="carte-rdv statut-<?php echo $rdv['statut']; ?>">
                        <section class="rdv-date-heure">
                            <span class="date"><?php echo $date_formatted; ?></span>
                            <span class="heure"><?php echo $heure; ?></span>
                        </section>
                        
                        <section class="rdv-details">
                            <h4><?php echo htmlspecialchars($rdv['animal_nom']); ?></h4>
                            <p class="espece"><?php echo htmlspecialchars($rdv['espece'] ?? ''); ?> <?php echo htmlspecialchars($rdv['race'] ?? ''); ?></p>
                            <p class="client">👤 <?php echo htmlspecialchars($rdv['proprietaire_nom'] . ' ' . $rdv['proprietaire_prenom']); ?></p>
                            <?php if ($rdv['motif']) { ?>
                                <p class="motif">📋 <?php echo htmlspecialchars($rdv['motif']); ?></p>
                            <?php } ?>
                        </section>
                        
                        <section class="rdv-statut">
                            <span class="badge-statut <?php echo $rdv['statut']; ?>"><?php echo ucfirst($rdv['statut']); ?></span>
                        </section>
                        
                        <?php if ($rdv['statut'] == 'prévu') { ?>
                            <section class="rdv-actions">
                                <a href="?action=terminer&id=<?php echo $rdv['id_rendezvous']; ?>" class="btn-action btn-terminer" onclick="return confirm('Marquer comme terminé ?')">✓ Terminer</a>
                                <a href="?action=annuler&id=<?php echo $rdv['id_rendezvous']; ?>" class="btn-action btn-annuler" onclick="return confirm('Annuler ce RDV ?')">✗ Annuler</a>
                            </section>
                        <?php } ?>
                    </section>
                <?php } ?>
            </section>
        <?php } else { ?>
            <p class="aucun-resultat">Aucun rendez-vous trouvé.</p>
        <?php } ?>
    </section>
</section>

<?php include "footerVeterinaire.php"; ?>
