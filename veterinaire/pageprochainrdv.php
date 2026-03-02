<?php 
require_once __DIR__ . '/../config.php';
require_once "headerVeterinaire.php";
require_once __DIR__ . "/../Back-End/Back-Veterinaire.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";
$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];


// Filtres
$filtre_type = isset($_GET['type']) ? $_GET['type'] : 'futurs';
$filtre_animal = isset($_GET['animal']) ? (int)$_GET['animal'] : 0;
$filtre_client = isset($_GET['client']) ? (int)$_GET['client'] : 0;
$filtre_date = isset($_GET['date']) ? $_GET['date'] : '';

// Récupération des RDV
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

// Listes pour filtres
$animaux_liste = getAnimauxVeterinaire($connexion, $id_veterinaire);
$clients_liste = getProprietairesVeterinaire($connexion, $id_veterinaire);

// Calendrier mois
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
<link rel="stylesheet" href="<?php echo CSS_VETERINAIRE_URL; ?>pageprochainrdv.css">

<h1>Mon Agenda</h1>

<?php if (isset($_GET['msg'])) { ?>
<div class="message-success">
    <?php 
    if ($_GET['msg'] == 'annule') echo "✅ Rendez-vous annulé avec succès.";
    elseif ($_GET['msg'] == 'termine') echo "✅ Rendez-vous marqué comme terminé.";
    ?>
</div>
<?php } ?>

<div class="layout-agenda">
    <!-- SIDEBAR GAUCHE -->
    <aside class="sidebar">
        <!-- Mini calendrier -->
        <div class="mini-cal">
            <div class="mini-cal-header">
                <span><?php echo $mois_fr[$current_month] . ' ' . $current_year; ?></span>
                <div class="mini-cal-nav">
                    <?php
                    $prev_month = $current_month - 1; $prev_year = $current_year;
                    if ($prev_month < 1) { $prev_month = 12; $prev_year--; }
                    $next_month = $current_month + 1; $next_year = $current_year;
                    if ($next_month > 12) { $next_month = 1; $next_year++; }
                    ?>
                    <a href="?year=<?php echo $prev_year; ?>&month=<?php echo $prev_month; ?>&type=<?php echo $filtre_type; ?>">‹</a>
                    <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>&type=<?php echo $filtre_type; ?>">•</a>
                    <a href="?year=<?php echo $next_year; ?>&month=<?php echo $next_month; ?>&type=<?php echo $filtre_type; ?>">›</a>
                </div>
            </div>
            <div class="mini-cal-grid">
                <span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span>
                <?php
                $premier_jour = date('N', mktime(0, 0, 0, $current_month, 1, $current_year));
                $nb_jours = date('t', mktime(0, 0, 0, $current_month, 1, $current_year));
                for ($i = 1; $i < $premier_jour; $i++) echo '<span></span>';
                for ($jour = 1; $jour <= $nb_jours; $jour++) {
                    $date_str = sprintf('%04d-%02d-%02d', $current_year, $current_month, $jour);
                    $classes = [];
                    if ($date_str == date('Y-m-d')) $classes[] = 'today';
                    if ($date_str == $filtre_date) $classes[] = 'selected';
                    if (isset($jours_avec_rdv[$jour])) $classes[] = 'has-rdv';
                    $class_str = implode(' ', $classes);
                    echo '<a href="?date=' . $date_str . '&year=' . $current_year . '&month=' . $current_month . '" class="' . $class_str . '">' . $jour . '</a>';
                }
                ?>
            </div>
        </div>
        
        <!-- Filtres -->
        <div class="filtres-box">
            <h3>Filtres</h3>
            <form method="GET">
                <input type="hidden" name="year" value="<?php echo $current_year; ?>">
                <input type="hidden" name="month" value="<?php echo $current_month; ?>">
                
                <div class="filtre-group">
                    <label class="radio-label">
                        <input type="radio" name="type" value="futurs" <?php echo ($filtre_type == 'futurs' && empty($filtre_date)) ? 'checked' : ''; ?> onchange="this.form.submit()">
                        <span>RDV à venir</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="type" value="passes" <?php echo ($filtre_type == 'passes') ? 'checked' : ''; ?> onchange="this.form.submit()">
                        <span>RDV passés</span>
                    </label>
                </div>
                
                <div class="filtre-group">
                    <label>Animal</label>
                    <select name="animal" onchange="this.form.submit()">
                        <option value="0">Tous</option>
                        <?php foreach ($animaux_liste as $a) { ?>
                        <option value="<?php echo $a['id_animal']; ?>" <?php echo ($filtre_animal == $a['id_animal']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['nom']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <div class="filtre-group">
                    <label>Client</label>
                    <select name="client" onchange="this.form.submit()">
                        <option value="0">Tous</option>
                        <?php foreach ($clients_liste as $c) { ?>
                        <option value="<?php echo $c['id_utilisateur']; ?>" <?php echo ($filtre_client == $c['id_utilisateur']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['nom'] . ' ' . $c['prenom']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                
                <a href="pageprochainrdv.php" class="btn-reset">Réinitialiser</a>
            </form>
        </div>
    </aside>
    
    <!-- CONTENU PRINCIPAL -->
    <main class="main-agenda">
        <h2>
            <?php 
            if (!empty($filtre_date)) echo 'RDV du ' . date('d/m/Y', strtotime($filtre_date));
            elseif ($filtre_type == 'passes') echo 'Rendez-vous passés';
            else echo 'Rendez-vous à venir';
            ?>
        </h2>
        
        <?php if (count($rdvs) > 0) { ?>
        <div class="liste-rdv">
            <?php foreach ($rdvs as $rdv) { 
                $date = new DateTime($rdv['date_rdv']);
            ?>
            <div class="carte-rdv statut-<?php echo $rdv['statut']; ?>">
                <div class="rdv-time">
                    <span class="date"><?php echo $date->format('d/m/Y'); ?></span>
                    <span class="heure"><?php echo substr($rdv['heure_rdv'], 0, 5); ?></span>
                </div>
                <div class="rdv-info">
                    <h4><?php echo htmlspecialchars($rdv['animal_nom']); ?></h4>
                    <p class="espece"><?php echo htmlspecialchars(($rdv['espece'] ?? '') . ' ' . ($rdv['race'] ?? '')); ?></p>
                    <p class="client">👤 <?php echo htmlspecialchars($rdv['proprietaire_nom'] . ' ' . $rdv['proprietaire_prenom']); ?></p>
                    <?php if (!empty($rdv['motif'])) { ?>
                    <p class="motif">📋 <?php echo htmlspecialchars($rdv['motif']); ?></p>
                    <?php } ?>
                </div>
                <div class="rdv-status">
                    <span class="badge badge-<?php echo $rdv['statut']; ?>"><?php echo ucfirst($rdv['statut']); ?></span>
                </div>
                <?php if ($rdv['statut'] == 'prévu') { ?>
                <div class="rdv-actions">
                    <a href="?action=terminer&id=<?php echo $rdv['id_rendezvous']; ?>" class="btn-terminer" onclick="return confirm('Marquer comme terminé ?')">✓</a>
                    <a href="?action=annuler&id=<?php echo $rdv['id_rendezvous']; ?>" class="btn-annuler" onclick="return confirm('Annuler ce RDV ?')">✗</a>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
            


<style>/* TITRE */
h1 {
    text-align: center;
    color: #14557e;
    margin: 15px 0 20px;
    font-size: 1.8rem;
    font-weight: 700;
}
h2 {
    margin-bottom: 18px;
    font-size: 1.3rem;
    color: #222;
}

/* BANNIÈRE MESSAGE */
.message-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    padding: 12px 18px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-size: 0.95rem;
}

/* LAYOUT 2 COLONNES */
.layout-agenda {
    display: grid;
    grid-template-columns: 290px minmax(0, 1fr);
    gap: 22px;
}

/* SIDEBAR GAUCHE */
.sidebar {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* — MINI CALENDRIER — */
.mini-cal {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    overflow: hidden;
}
.mini-cal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 14px;
    background: linear-gradient(135deg, #167aa8, #14557e);
    color: #fff;
    font-size: 0.95rem;
    font-weight: 600;
}
.mini-cal-nav {
    display: flex;
    gap: 6px;
}
.mini-cal-nav a {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    text-decoration: none;
    font-size: 0.8rem;
    line-height: 0;
    transition: background 0.2s, transform 0.1s;
}
.mini-cal-nav a:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-1px);
}

/* grille Jours + numéros */
.mini-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 3px;
    padding: 8px 8px 10px;
    font-size: 0.8rem;
}
.mini-cal-grid > span {
    text-align: center;
    padding: 4px 0;
    color: #99a3b0;
    font-weight: 600;
}
.mini-cal-grid > a {
    text-decoration: none;
    text-align: center;
    padding: 6px 0;
    border-radius: 8px;
    color: #333;
    background: transparent;
    transition: background 0.2s, color 0.2s, box-shadow 0.2s;
}
.mini-cal-grid > a.today {
    background: #167aa8;
    color: #fff;
    font-weight: 700;
}
.mini-cal-grid > a.selected {
    background: #27ae60;
    color: #fff;
    font-weight: 700;
}
.mini-cal-grid > a.has-rdv {
    box-shadow: inset 0 -3px 0 #f39c12;
    font-weight: 600;
}
.mini-cal-grid > a:hover {
    background: #e3f2fd;
}

/* — BLOC FILTRES — */
.filtres-box {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    padding: 16px 18px 18px;
}
.filtres-box h3 {
    margin-bottom: 12px;
    font-size: 1rem;
    color: #14557e;
}
.filtre-group { margin-bottom: 12px; }
.filtre-group label {
    display: block;
    font-size: 0.85rem;
    margin-bottom: 4px;
    color: #666;
}
.radio-label {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 8px 9px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.2s;
}
.radio-label:hover { background: #f3f8ff; }
.radio-label input { accent-color: #167aa8; }
.filtre-group select {
    width: 100%;
    padding: 8px 10px;
    border-radius: 8px;
    border: 1px solid #d0d7e2;
    font-size: 0.9rem;
}
.btn-reset {
    display: block;
    width: 100%;
    padding: 9px;
    margin-top: 6px;
    border-radius: 999px;
    border: 1px solid #167aa8;
    background: #f5f9ff;
    color: #167aa8;
    text-align: center;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    transition: background 0.2s, color 0.2s;
}
.btn-reset:hover {
    background: #167aa8;
    color: #fff;
}

/* — COLONNE DROITE : LISTE RDV — */
.main-agenda {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    padding: 20px 22px 22px;
}
.liste-rdv { display: flex; flex-direction: column; gap: 14px; }

.carte-rdv {
    display: grid;
    grid-template-columns: 110px minmax(0,1fr) auto auto;
    gap: 18px;
    padding: 16px 18px;
    border-radius: 12px;
    background: #f7f9fc;
    border-left: 4px solid #167aa8;
    align-items: center;
    transition: box-shadow 0.2s, transform 0.1s;
}
.carte-rdv:hover {
    box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    transform: translateX(2px);
}
.carte-rdv.statut-terminé { border-left-color: #95a5a6; opacity: 0.8; }
.carte-rdv.statut-annulé { border-left-color: #e74c3c; opacity: 0.7; }

.rdv-time { text-align: center; }
.rdv-time .date { display: block; font-size: 0.8rem; color: #777; }
.rdv-time .heure { display: block; font-weight: 700; color: #167aa8; font-size: 1.1rem; }

.rdv-info h4 { margin-bottom: 4px; font-size: 1.05rem; }
.rdv-info p { margin: 2px 0; font-size: 0.88rem; color: #555; }
.rdv-info .espece { color: #999; }

.rdv-status {
    text-align: center;
}
.badge {
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
}
.badge-prévu { background: #d4edda; color: #155724; }
.badge-terminé { background: #e2e3e5; color: #383d41; }
.badge-annulé { background: #f8d7da; color: #721c24; }

.rdv-actions {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.rdv-actions a {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #fff;
    font-size: 1rem;
}
.btn-terminer { background: #27ae60; }
.btn-annuler { background: #e74c3c; }
.btn-terminer:hover, .btn-annuler:hover { filter: brightness(0.95); }

.aucun-rdv {
    padding: 40px 10px;
    text-align: center;
    color: #777;
    font-size: 0.95rem;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .layout-agenda { grid-template-columns: 1fr; }
    .carte-rdv { grid-template-columns: 1fr; }
    .rdv-actions { flex-direction: row; justify-content: flex-end; }
}
</style>




        </div>
        <?php } else { ?>
        <div class="aucun-rdv">
            <p>🗓️ Aucun rendez-vous trouvé</p>
        </div>
        <?php } ?>
    </main>
</div>

<?php include "footerVeterinaire.php"; ?>
