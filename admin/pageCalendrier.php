<?php
require_once "headerAdmin.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$filtre_type = $_GET['type'] ?? 'futurs';
$filtre_animal = isset($_GET['animal']) ? (int)$_GET['animal'] : 0;
$filtre_client = isset($_GET['client']) ? (int)$_GET['client'] : 0;
$filtre_date = $_GET['date'] ?? '';
$filtre_veterinaire = isset($_GET['veterinaire']) ? (int)$_GET['veterinaire'] : 0;

$annee_actuelle = (int)date('Y');
$annee_min = $annee_actuelle - 2;
$annee_max = $annee_actuelle + 2;

$current_year = isset($_GET['year']) ? (int)$_GET['year'] : $annee_actuelle;
$current_month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');

if ($current_year < $annee_min) $current_year = $annee_min;
if ($current_year > $annee_max) $current_year = $annee_max;
if ($current_month < 1) $current_month = 1;
if ($current_month > 12) $current_month = 12;

/* RDV sélectionné */
$selected_key = $_GET['sel'] ?? '';

$mois_fr_select = [
    1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
    5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
    9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
];

$rdvs = getInfosRDV($connexion);

/* Filtre */
if ($filtre_date !== '') {
    $rdvs = array_filter($rdvs, fn($r) => $r['date_rdv'] === $filtre_date);
} else {
    if ($filtre_type === 'passes') {
        $rdvs = array_filter($rdvs, fn($r) =>
            $r['statut'] === 'terminé' || $r['statut'] === 'annulé' ||
            $r['date_rdv'] < date('Y-m-d') ||
            ($r['date_rdv'] === date('Y-m-d') && $r['heure_rdv'] < date('H:i:s'))
        );
    } else {
        $rdvs = array_filter($rdvs, fn($r) =>
            $r['statut'] === 'prévu' &&
            ($r['date_rdv'] > date('Y-m-d') ||
             ($r['date_rdv'] === date('Y-m-d') && $r['heure_rdv'] >= date('H:i:s')))
        );
    }
}

if ($filtre_veterinaire > 0) $rdvs = array_filter($rdvs, fn($r) => (int)$r['id_veterinaire'] === (int)$filtre_veterinaire);
if ($filtre_animal > 0)      $rdvs = array_filter($rdvs, fn($r) => (int)$r['id_animal'] === (int)$filtre_animal);
if ($filtre_client > 0)      $rdvs = array_filter($rdvs, fn($r) => (int)$r['id_proprietaire'] === (int)$filtre_client);


$clients_liste = getInfosClient($connexion);
$veterinaires_liste = getAllVeterinaires($connexion);

$rdvs_all = getInfosRDV($connexion);
$jours_avec_rdv = [];

foreach ($rdvs_all as $r) {
    if (($r['statut'] ?? '') !== 'annulé') {
        $rdv_year = (int)date('Y', strtotime($r['date_rdv']));
        $rdv_month = (int)date('m', strtotime($r['date_rdv']));
        if ($rdv_year === $current_year && $rdv_month === $current_month) {
            $jour = (int)date('d', strtotime($r['date_rdv']));
            $jours_avec_rdv[$jour] = ($jours_avec_rdv[$jour] ?? 0) + 1;
        }
    }
}

$params_url = "&type=$filtre_type&veterinaire=$filtre_veterinaire&client=$filtre_client&animal=$filtre_animal";


$agenda_data = [];
$px_per_min = 1;
$start_day_min = 7 * 60;
$end_day_min   = 20 * 60;

if ($filtre_date !== '' && !empty($rdvs)) {

    $events = [];
    foreach ($rdvs as $rdv) {
        $ts = strtotime($rdv['heure_rdv']);
        $start = ((int)date('H', $ts) * 60) + (int)date('i', $ts);

        $duree = !empty($rdv['granularite']) ? (int)$rdv['granularite'] : 30;
        $end = $start + $duree;

        $events[] = [
            'rdv' => $rdv,
            'start' => $start,
            'end' => $end,
            'duree' => $duree,
        ];
    }

    usort($events, function($a, $b) {
        if ($a['start'] === $b['start']) return $a['end'] <=> $b['end'];
        return $a['start'] <=> $b['start'];
    });

    $active = [];
    $freeCols = [];
    $groupId = -1;
    $groupMaxCols = [];
    $assigned = [];

    foreach ($events as $e) {
        $start = $e['start'];

        foreach ($active as $k => $a) {
            if ($a['end'] <= $start) {
                $freeCols[] = $a['col'];
                unset($active[$k]);
            }
        }
        $active = array_values($active);

        if (count($active) === 0) {
            $groupId++;
            $freeCols = [];
            $groupMaxCols[$groupId] = 0;
        }

        if (!empty($freeCols)) {
            sort($freeCols);
            $col = array_shift($freeCols);
        } else {
            $used = array_map(fn($x) => $x['col'], $active);
            $col = empty($used) ? 0 : (max($used) + 1);
        }

        $active[] = ['end' => $e['end'], 'col' => $col];
        $groupMaxCols[$groupId] = max($groupMaxCols[$groupId], count($active));

        $assigned[] = $e + ['groupId' => $groupId, 'col' => $col];
    }

    foreach ($assigned as $e) {
        $start = $e['start'];
        $end = $e['end'];

        $displayStart = max($start, $start_day_min);
        $displayEnd   = min($end, $end_day_min);
        if ($displayEnd <= $start_day_min || $displayStart >= $end_day_min) continue;

        $top_px = ($displayStart - $start_day_min) * $px_per_min;
        $height_px = max(40, ($displayEnd - $displayStart) * $px_per_min);

        $colsInGroup = max(1, (int)$groupMaxCols[$e['groupId']]);
        $width_percent = 96 / $colsInGroup;
        $left_percent  = 2 + ($e['col'] * $width_percent);

        $agenda_data[] = [
            'rdv' => $e['rdv'],
            'top_px' => $top_px,
            'height_px' => $height_px,
            'left_percent' => $left_percent,
            'width_percent' => $width_percent,
        ];
    }
}
?>

<link rel="stylesheet" href="cssAdmin/pageCalendrier.css">

<h1>Agenda de la Clinique</h1>

<section class="contenu-agenda">

    <!-- COLONNE GAUCHE -->
    <section class="colonne-calendrier">

        <section class="mini-calendrier">

            <div class="cal-header-pickers">
                <form method="GET" class="cal-pickers-form">
                    <input type="hidden" name="type" value="<?php echo htmlspecialchars($filtre_type); ?>">
                    <input type="hidden" name="veterinaire" value="<?php echo (int)$filtre_veterinaire; ?>">
                    <input type="hidden" name="client" value="<?php echo (int)$filtre_client; ?>">
                    <input type="hidden" name="animal" value="<?php echo (int)$filtre_animal; ?>">

                    <select name="month" class="cal-select">
                        <?php foreach ($mois_fr_select as $m => $label): ?>
                            <option value="<?php echo $m; ?>" <?php if ((int)$current_month === (int)$m) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="year" class="cal-select">
                        <?php for ($y = $annee_min; $y <= $annee_max; $y++): ?>
                            <option value="<?php echo $y; ?>" <?php if ((int)$current_year === (int)$y) echo 'selected'; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php endfor; ?>
                    </select>

                    <button type="submit" class="cal-apply">Valider</button>
                </form>
            </div>
                            
            <div class="cal-picked-info">
 <strong><?php echo htmlspecialchars($mois_fr_select[(int)$current_month]); ?></strong>
 <strong><?php echo (int)$current_year; ?></strong>
</div>


            <section class="nav-cal">
                <?php
                $prev_m = $current_month - 1; $prev_y = $current_year;
                if ($prev_m < 1) { $prev_m = 12; $prev_y--; }
                $next_m = $current_month + 1; $next_y = $current_year;
                if ($next_m > 12) { $next_m = 1; $next_y++; }


                if ($prev_y < $annee_min) { $prev_y = $annee_min; $prev_m = 1; }
                if ($next_y > $annee_max) { $next_y = $annee_max; $next_m = 12; }
                ?>
                <a href="?year=<?php echo $prev_y; ?>&month=<?php echo $prev_m . $params_url; ?>">←</a>
                <a href="?year=<?php echo $annee_actuelle; ?>&month=<?php echo (int)date('m') . $params_url; ?>">Auj.</a>
                <a href="?year=<?php echo $next_y; ?>&month=<?php echo $next_m . $params_url; ?>">→</a>
            </section>

            <section class="grille-cal">
                <span>L</span><span>M</span><span>M</span><span>J</span><span>V</span><span>S</span><span>D</span>
                <?php
                $premier_jour = (int)date('N', mktime(0, 0, 0, $current_month, 1, $current_year));
                $nb_jours = (int)date('t', mktime(0, 0, 0, $current_month, 1, $current_year));

                for ($i = 1; $i < $premier_jour; $i++) echo '<span class="vide"></span>';

                for ($jour = 1; $jour <= $nb_jours; $jour++) {
                    $date_str = sprintf('%04d-%02d-%02d', $current_year, $current_month, $jour);
                    $est_sel = ($date_str === $filtre_date);
                    $est_auj = ($date_str === date('Y-m-d'));
                    $nb = $jours_avec_rdv[$jour] ?? 0;

                    $cls = [];
                    if ($est_auj) $cls[] = 'aujourdhui';
                    if ($est_sel) $cls[] = 'selectionne';

                    echo '<a href="?date=' . $date_str . '&year=' . $current_year . '&month=' . $current_month . $params_url . '#colonne-rdv" class="' . implode(' ', $cls) . '">';
                    echo $jour;
                    if ($nb > 0) echo '<span class="point"></span>';
                    echo '</a>';
                }
                ?>
            </section>
        </section>

        <section class="filtres">
            <h3>Filtres</h3>
            <form method="GET">
                <input type="hidden" name="year" value="<?php echo (int)$current_year; ?>">
                <input type="hidden" name="month" value="<?php echo (int)$current_month; ?>">
                <?php if($filtre_date): ?>
                    <input type="hidden" name="date" value="<?php echo htmlspecialchars($filtre_date); ?>">
                <?php endif; ?>

                <label>Statut</label>
                <select name="type" onchange="this.form.submit()">
                    <option value="futurs" <?php if($filtre_type === 'futurs') echo 'selected'; ?>>À venir</option>
                    <option value="passes" <?php if($filtre_type === 'passes') echo 'selected'; ?>>Historique</option>
                </select>

                <label>Vétérinaire</label>
                <select name="veterinaire" onchange="this.form.submit()">
                    <option value="0">Tous</option>
                    <?php foreach ($veterinaires_liste as $v): ?>
                        <option value="<?php echo (int)$v['id_utilisateur']; ?>" <?php if($filtre_veterinaire == $v['id_utilisateur']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($v['nom'] . ' ' . $v['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Client</label>
                <select name="client" onchange="this.form.submit()">
                    <option value="0">Tous</option>
                    <?php foreach ($clients_liste as $c): ?>
                        <option value="<?php echo (int)$c['id_utilisateur']; ?>" <?php if($filtre_client == $c['id_utilisateur']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($c['nom'] . ' ' . $c['prenom']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <a href="?year=<?php echo (int)$current_year; ?>&month=<?php echo (int)$current_month; ?>" class="btn-reset">Tout Afficher</a>
            </form>
        </section>
    </section>

    <!-- COLONNE DROITE -->
    <section class="colonne-rdv" id="colonne-rdv">
        <h2>
            <?php
            if ($filtre_date) echo 'Emploi du temps du ' . date('d/m/Y', strtotime($filtre_date));
            elseif ($filtre_type === 'passes') echo 'Historique';
            else echo 'Prochains rendez-vous';
            ?>
        </h2>

        <!-- EDT -->
        <?php if ($filtre_date !== ''): ?>

            <div class="edt-container">
                <div class="edt-heures">
                    <?php for($h=7; $h<20; $h++): ?>
                        <div class="edt-heure-label"><?php echo sprintf('%02d:00', $h); ?></div>
                    <?php endfor; ?>
                </div>

                <div class="edt-contenu">
                    <?php if (empty($agenda_data)): ?>
                        <p class="aucun-rdv-jour">Aucun rendez-vous ce jour-là.</p>
                    <?php else: ?>
                        <?php foreach ($agenda_data as $it):
                            $rdv = $it['rdv'];

                            $heure_debut = substr($rdv['heure_rdv'], 0, 5);
                            $duree = !empty($rdv['granularite']) ? (int)$rdv['granularite'] : 30;
                            $heure_fin = date('H:i', strtotime($rdv['heure_rdv']) + ($duree * 60));

                            $animal_nom = $rdv['animal_nom'] ?? '';
                            $animal_race = $rdv['animal_race'] ?? '';
                            $animal_type = $rdv['animal_type'] ?? ($rdv['animal_espece'] ?? ($rdv['espece'] ?? ''));

                            $animal_ligne = $animal_nom;
                            if (!empty($animal_race)) $animal_ligne .= ' (' . $animal_race . ')';

                            $prop_ligne = trim(($rdv['prop_nom'] ?? '') . ' ' . ($rdv['prop_prenom'] ?? ''));
                            $vet_ligne  = trim(($rdv['vet_nom'] ?? '') . ' ' . ($rdv['vet_prenom'] ?? ''));

                            $rdv_key = md5(($rdv['date_rdv'] ?? '') . '|' . ($rdv['heure_rdv'] ?? '') . '|' . ($rdv['id_animal'] ?? '') . '|' . ($rdv['id_veterinaire'] ?? ''));
                            $is_selected = ($selected_key !== '' && hash_equals($selected_key, $rdv_key));

                            $edt_height_px = 780;
                            $hc_estimated_h = 180;
                            $hc_pos_class = 'hc-above';
                            if ($it['top_px'] < 130) $hc_pos_class = 'hc-below';
                            if (($it['top_px'] + $it['height_px']) > ($edt_height_px - $hc_estimated_h)) $hc_pos_class = 'hc-above';
                        ?>
                            <div class="rdv-bloc-absolu <?php echo htmlspecialchars($rdv['statut']); ?> <?php echo $is_selected ? 'is-selected' : ''; ?> <?php echo $hc_pos_class; ?>"
                                 style="top: <?php echo (int)$it['top_px']; ?>px;
                                        height: <?php echo (int)$it['height_px']; ?>px;
                                        left: <?php echo $it['left_percent']; ?>%;
                                        width: <?php echo $it['width_percent']; ?>%;">

                                <div class="rdv-hovercard">
                                    <div class="hc-title"><?php echo htmlspecialchars($heure_debut . ' - ' . $heure_fin); ?></div>
                                    <div class="hc-line"><span class="hc-k">Véto :</span> <span class="hc-v"><?php echo htmlspecialchars($vet_ligne); ?></span></div>
                                    <div class="hc-line"><span class="hc-k">Animal :</span> <span class="hc-v"><?php echo htmlspecialchars($animal_nom); ?></span></div>
                                    <?php if (!empty($animal_type)): ?>
                                        <div class="hc-line"><span class="hc-k">Type :</span> <span class="hc-v"><?php echo htmlspecialchars($animal_type); ?></span></div>
                                    <?php endif; ?>
                                    <?php if (!empty($animal_race)): ?>
                                        <div class="hc-line"><span class="hc-k">Race :</span> <span class="hc-v"><?php echo htmlspecialchars($animal_race); ?></span></div>
                                    <?php endif; ?>
                                    <div class="hc-line"><span class="hc-k">Proprio :</span> <span class="hc-v"><?php echo htmlspecialchars($prop_ligne); ?></span></div>
                                    <?php if (!empty($rdv['motif'])): ?>
                                        <div class="hc-line"><span class="hc-k">Motif :</span> <span class="hc-v"><?php echo htmlspecialchars($rdv['motif']); ?></span></div>
                                    <?php endif; ?>
                                </div>

                                <div class="rdv-bloc-body">
                                    <div class="rdv-bloc-header">
                                        <strong class="rdv-time"><?php echo $heure_debut; ?> - <?php echo $heure_fin; ?></strong>
                                        <span class="rdv-statut-mini"><?php echo htmlspecialchars($rdv['statut']); ?></span>
                                    </div>

                                    <div class="rdv-compact">
                                        <span class="rdv-compact-line">Dr. <?php echo htmlspecialchars($vet_ligne); ?></span>
                                        <span class="rdv-compact-line"><?php echo htmlspecialchars($animal_ligne); ?></span>
                                        <span class="rdv-compact-line"><?php echo htmlspecialchars($prop_ligne); ?></span>
                                    </div>

                                    <?php if (!empty($rdv['motif'])): ?>
                                        <div class="rdv-motif"><?php echo htmlspecialchars($rdv['motif']); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        <!-- LISTE -->
        <?php else: ?>

            <?php if (!empty($rdvs)): ?>
                <?php foreach ($rdvs as $rdv):

                    $date_fmt = date('d/m/Y', strtotime($rdv['date_rdv']));
                    $heure_debut = substr($rdv['heure_rdv'], 0, 5);
                    $duree = !empty($rdv['granularite']) ? (int)$rdv['granularite'] : 30;
                    $heure_fin = date('H:i', strtotime($rdv['heure_rdv']) + ($duree * 60));

                    $animal_nom = $rdv['animal_nom'] ?? '';
                    $animal_race = $rdv['animal_race'] ?? '';
                    $animal_type = $rdv['animal_type'] ?? ($rdv['animal_espece'] ?? ($rdv['espece'] ?? ''));

                    $animal_ligne = $animal_nom;
                    if (!empty($animal_race)) $animal_ligne .= ' (' . $animal_race . ')';

                    $prop_ligne = trim(($rdv['prop_nom'] ?? '') . ' ' . ($rdv['prop_prenom'] ?? ''));
                    $vet_ligne  = trim(($rdv['vet_nom'] ?? '') . ' ' . ($rdv['vet_prenom'] ?? ''));

                    $target_date = $rdv['date_rdv'];
                    $target_year = date('Y', strtotime($target_date));
                    $target_month = date('m', strtotime($target_date));

                    $rdv_key = md5(($rdv['date_rdv'] ?? '') . '|' . ($rdv['heure_rdv'] ?? '') . '|' . ($rdv['id_animal'] ?? '') . '|' . ($rdv['id_veterinaire'] ?? ''));

                    $href = '?' . http_build_query([
                        'date' => $target_date,
                        'year' => $target_year,
                        'month' => $target_month,
                        'type' => $filtre_type,
                        'veterinaire' => $filtre_veterinaire,
                        'client' => $filtre_client,
                        'animal' => $filtre_animal,
                        'sel' => $rdv_key,
                    ]) . '#colonne-rdv';
                ?>

                    <a class="carte-rdv-link" href="<?php echo htmlspecialchars($href); ?>">
                        <section class="carte-rdv statut-<?php echo htmlspecialchars($rdv['statut']); ?>">
                            <section class="rdv-date-heure">
                                <span class="date"><?php echo $date_fmt; ?></span>
                                <span class="heure"><?php echo $heure_debut; ?> - <?php echo $heure_fin; ?></span>
                            </section>

                            <section class="rdv-details">
                                <h4>Dr. <?php echo htmlspecialchars($vet_ligne); ?></h4>
                                <p><strong>Animal :</strong> <?php echo htmlspecialchars($animal_ligne); ?></p>
                                <?php if (!empty($animal_type)): ?>
                                    <p><strong>Type :</strong> <?php echo htmlspecialchars($animal_type); ?></p>
                                <?php endif; ?>
                                <p><strong>Propriétaire :</strong> <?php echo htmlspecialchars($prop_ligne); ?></p>

                                <?php if (!empty($rdv['motif'])): ?>
                                    <p class="motif"><strong>Motif :</strong> <?php echo htmlspecialchars($rdv['motif']); ?></p>
                                <?php endif; ?>
                            </section>

                            <section class="rdv-statut">
                                <span class="badge-statut <?php echo htmlspecialchars($rdv['statut']); ?>">
                                    <?php echo ucfirst($rdv['statut']); ?>
                                </span>
                            </section>
                        </section>
                    </a>

                <?php endforeach; ?>
            <?php else: ?>
                <section class="aucun-resultat">
                    <p>Aucun rendez-vous trouvé.</p>
                </section>
            <?php endif; ?>

        <?php endif; ?>
    </section>
</section>

<?php include "footerAdmin.php"; ?>
