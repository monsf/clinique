<?php 
require_once "headerAdmin.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

// Récupération des filtres
$filtre_type = $_GET['type'] ?? 'futurs';
$filtre_animal = isset($_GET['animal']) ? (int)$_GET['animal'] : 0;
$filtre_client = isset($_GET['client']) ? (int)$_GET['client'] : 0;
$filtre_date = $_GET['date'] ?? '';
$filtre_veterinaire = isset($_GET['veterinaire']) ? (int)$_GET['veterinaire'] : 0;

// RDV filtrés
$rdvs = getInfosRDV($connexion);

if ($filtre_date !== '') {
    $rdvs = array_filter($rdvs, fn($r) => $r['date_rdv'] === $filtre_date);
} elseif ($filtre_animal > 0) {
    $rdvs = array_filter($rdvs, fn($r) => $r['id_animal'] == $filtre_animal);
} elseif ($filtre_client > 0) {
    $rdvs = array_filter($rdvs, fn($r) => $r['id_proprietaire'] == $filtre_client);
} elseif ($filtre_type === 'passes') {
    $rdvs = array_filter($rdvs, fn($r) => $r['statut'] === 'terminé');
} 
if ($filtre_veterinaire > 0) {
    $rdvs = array_filter($rdvs, fn($r) => $r['id_veterinaire'] == $filtre_veterinaire);
} else {
    $rdvs = array_filter($rdvs, fn($r) => $r['statut'] === 'prévu');
}

// Listes pour filtres
$animaux_liste = getAllAnimaux($connexion);
$clients_liste = getInfosClient($connexion);
$veterinaires_liste = getAllVeterinaires($connexion);

// Calendrier
$current_year = $_GET['year'] ?? (int)date('Y');
$current_month = $_GET['month'] ?? (int)date('m');

// Calcul jours avec RDV pour le mois affiché
$rdvs_mois = getInfosRDV($connexion); 
$jours_avec_rdv = [];
foreach ($rdvs_mois as $r) {
    $rdv_year = (int)date('Y', strtotime($r['date_rdv']));
    $rdv_month = (int)date('m', strtotime($r['date_rdv']));
    if ($rdv_year === (int)$current_year && $rdv_month === (int)$current_month) {
        $jour = (int)date('d', strtotime($r['date_rdv']));
        $jours_avec_rdv[$jour] = ($jours_avec_rdv[$jour] ?? 0) + 1;
    }
}

$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>

<link rel="stylesheet" href="cssAdmin/pageCalendrier.css">

<h1>Agenda</h1>

<section class="contenu-agenda">
    <!-- COLONNE CALENDRIER -->
    <section class="colonne-calendrier">
        <section class="mini-calendrier">
            <h3><?php echo $mois_fr[$current_month] . ' ' . $current_year; ?></h3>

            <section class="nav-cal">
                <?php
                $prev_month = $current_month - 1; $prev_year = $current_year;
                if ($prev_month < 1) { $prev_month = 12; $prev_year--; }
                $next_month = $current_month + 1; $next_year = $current_year;
                if ($next_month > 12) { $next_month = 1; $next_year++; }
                ?>
                <a href="?year=<?php echo $prev_year; ?>&month=<?php echo $prev_month; ?>&type=<?php echo $filtre_type; ?>">←</a>
                <a href="?year=<?php echo date('Y'); ?>&month=<?php echo date('m'); ?>&type=<?php echo $filtre_type; ?>">Auj.</a>
                <a href="?year=<?php echo $next_year; ?>&month=<?php echo $next_month; ?>&type=<?php echo $filtre_type; ?>">→</a>
            </section>

            <section class="grille-cal">
                <span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span>

                <?php
                $premier_jour = date('N', mktime(0,0,0,$current_month,1,$current_year));
                $nb_jours = date('t', mktime(0,0,0,$current_month,1,$current_year));

                for ($i = 1; $i < $premier_jour; $i++) echo '<span class="vide"></span>';

                for ($jour = 1; $jour <= $nb_jours; $jour++) {
                    $date_str = sprintf('%04d-%02d-%02d', $current_year, $current_month, $jour);
                    $est_selectionne = ($date_str == $filtre_date);
                    $est_aujourdhui = ($date_str == date('Y-m-d') && empty($filtre_date)); 
                    $nb = $jours_avec_rdv[$jour] ?? 0;

                    $classes = '';
                    if ($est_aujourdhui) $classes .= ' aujourdhui';
                    if ($est_selectionne) $classes .= ' selectionne';
                    if ($nb > 0) $classes .= ' avec-rdv';

                    echo '<a href="?date='.$date_str.'&year='.$current_year.'&month='.$current_month.'" class="'.$classes.'">';
                    echo $jour;
                    if ($nb > 0) echo '<span class="point"></span>'; 
                    echo '</a>';
                }
                ?>
            </section>
        </section>

        <!-- FILTRES -->
        <section class="filtres">
            <h3>Filtres</h3>
            <form method="GET">
                <input type="hidden" name="year" value="<?php echo $current_year; ?>">
                <input type="hidden" name="month" value="<?php echo $current_month; ?>">

                <label for="veterinaire">Vétérinaire</label>
                    <select name="veterinaire" id="veterinaire" onchange="this.form.submit()">
                        <option value="0">Tous</option>
                            <?php foreach ($veterinaires_liste as $v): ?>
                            <option value="<?php echo $v['id_utilisateur']; ?>" <?php if($filtre_veterinaire==$v['id_utilisateur']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($v['nom'].' '.$v['prenom']); ?>
                        </option>
                <?php endforeach; ?>
</select>

                <label for="animal">Animal</label>
                <select name="animal" id="animal" onchange="this.form.submit()">
                    <option value="0">Tous</option>
                    <?php foreach ($animaux_liste as $a): ?>
                        <option value="<?php echo $a['id_animal']; ?>" <?php if($filtre_animal==$a['id_animal']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($a['nom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="client">Client</label>
                <select name="client" id="client" onchange="this.form.submit()">
                    <option value="0">Tous</option>
                    <?php foreach ($clients_liste as $c): ?>
                        <option value="<?php echo $c['id_utilisateur']; ?>" <?php if($filtre_client==$c['id_utilisateur']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($c['nom'].' '.$c['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <a href="pageCalendrier.php" class="btn-reset">Réinitialiser</a>
            </form>
        </section>
    </section>

    <!-- COLONNE DROITE : LISTE RDV -->
    <section class="colonne-rdv">
        <?php if (!empty($filtre_date)): ?>
            <h2>Rendez-vous du <?php echo date('d/m/Y', strtotime($filtre_date)); ?></h2>
        <?php elseif ($filtre_type === 'passes'): ?>
            <h2>Rendez-vous passés</h2>
        <?php else: ?>
            <h2>Rendez-vous à venir</h2>
        <?php endif; ?>

        <?php if (!empty($rdvs)): ?>
            <?php foreach ($rdvs as $rdv):
                $date = new DateTime($rdv['date_rdv']);
                $date_formatted = $date->format('d/m/Y');
                $heure = substr($rdv['heure_rdv'],0,5);
                ?>
                <section class="carte-rdv statut-<?php echo $rdv['statut']; ?>">
                    <section class="rdv-date-heure">
                        <span class="date"><?php echo $date_formatted; ?></span>
                        <span class="heure"><?php echo $heure; ?></span>
                    </section>

                    <section class="rdv-details">
                        <h4><?php echo htmlspecialchars($rdv['animal_nom']); ?></h4>
                        <p class="client"> <?php echo htmlspecialchars($rdv['vet_nom'].' '.$rdv['vet_prenom']); ?></p>
                        <p>Statut : <?php echo $rdv['statut']; ?></p>
                    </section>
                </section>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="aucun-resultat">Aucun rendez-vous trouvé.</p>
        <?php endif; ?>
    </section>
</section>

<?php include "footerAdmin.php"; ?>
