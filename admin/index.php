<?php
require_once __DIR__ . '/../config.php';
require_once "headerAdmin.php";
require_once __DIR__ . "/../Back-End/Back-Veterinaire.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";

// 1. STATISTIQUES GLOBALES
$veterinaires = getInfosVeterinaire($connexion);
$total_veterinaires = count($veterinaires);
$clients = getAllClients($connexion);
$total_clients = count($clients);
$date_aujourdhui = date('Y-m-d');

$rdvs_aujourdhui = [];
foreach ($veterinaires as $vet) {
    $rdvs_aujourdhui = array_merge($rdvs_aujourdhui, getRDVByDate($connexion, $vet['id_utilisateur'], $date_aujourdhui));
}
$total_rdv_aujourdhui = count($rdvs_aujourdhui);

$rdvs_futurs = [];
foreach ($veterinaires as $vet) {
    $rdvs_futurs = array_merge($rdvs_futurs, getRDVFuturs($connexion, $vet['id_utilisateur']));
}
$total_rdv_futurs = count($rdvs_futurs);

// 2. LOGIQUE CALENDRIER SEMAINE
$today = new DateTime();
if (isset($_GET['week_start'])) {
    $week_start = new DateTime($_GET['week_start']);
} else {
    $week_start = clone $today;
    $week_start->modify('monday this week');
}
$week_end = clone $week_start; $week_end->modify('+6 days');

$prev_week = clone $week_start; $prev_week->modify('-7 days');
$next_week = clone $week_start; $next_week->modify('+7 days');

function getRDVSemaineAdmin(PDO $connexion, string $debut, string $fin) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom,
            v.nom AS vet_nom, v.prenom AS vet_prenom
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            INNER JOIN Utilisateur v ON rv.id_veterinaire = v.id_utilisateur
            WHERE rv.date_rdv BETWEEN :debut AND :fin
            AND rv.statut != 'annulé'
            ORDER BY rv.date_rdv, rv.heure_rdv";
    $st = $connexion->prepare($sql);
    $st->execute([':debut' => $debut, ':fin' => $fin]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

$rdvs_semaine = getRDVSemaineAdmin($connexion, $week_start->format('Y-m-d'), $week_end->format('Y-m-d'));

// CONFIGURATION ÉCHELLE (MATCH CSS)
$start_h = 7; 
$end_h = 19;
$px_h = 60; 
$px_m = $px_h / 60;

$rdv_positionnes = [];
foreach ($rdvs_semaine as $rdv) {
    $ts = strtotime($rdv['heure_rdv']);
    $m_total = (int)date('H', $ts) * 60 + (int)date('i', $ts);
    $top = ($m_total - ($start_h * 60)) * $px_m;
    
    $rdv['top_px'] = $top;
    $rdv['height_px'] = 30 * $px_m; 
    
    $cle = $rdv['date_rdv'] . '_' . $rdv['heure_rdv'];
    static $offsets = [];
    $offsets[$cle] = isset($offsets[$cle]) ? $offsets[$cle] + 10 : 0;
    $rdv['left_offset'] = $offsets[$cle];
    
    $rdv_positionnes[$rdv['date_rdv']][] = $rdv;
}

$jours_sem = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
?>

<link rel="stylesheet" href="<?php echo CSS_ADMIN_URL; ?>index.css">

<div class="main-wrapper">
    <h1>Bienvenue administrateur</h1>

    <section class="statistiques">
        <div class="carte-stat">
            <h3>Vétérinaires</h3>
            <p class="nombre"><?= $total_veterinaires ?></p>
            <a href="pageGererEquipe.php" class="btn-stat">Gérer</a>
        </div>
        <div class="carte-stat">
            <h3>Clients</h3>
            <p class="nombre"><?= $total_clients ?></p>
            <a href="pageListeClient.php" class="btn-stat">Voir</a>
        </div>
        <div class="carte-stat">
            <h3>RDV du jour</h3>
            <p class="nombre"><?= $total_rdv_aujourdhui ?></p>
            <a href="#planning" class="btn-stat">Voir</a>
        </div>
        <div class="carte-stat">
            <h3>RDV à venir</h3>
            <p class="nombre"><?= $total_rdv_futurs ?></p>
            <a href="pageCalendrier.php" class="btn-stat">Consulter</a>
        </div>
    </section>

    <section class="calendrier-section" id="planning">
        <div class="cal-header-top">
            <h2>Semaine du <?= $week_start->format('d/m') ?> au <?= $week_end->format('d/m/Y') ?></h2>
            <div class="nav-calendrier">
                <a href="?week_start=<?= $prev_week->format('Y-m-d') ?>" class="btn-nav">← Précédent</a>
                <a href="?week_start=<?= date('Y-m-d', strtotime('monday this week')) ?>" class="btn-nav">Auj.</a>
                <a href="?week_start=<?= $next_week->format('Y-m-d') ?>" class="btn-nav">Suivant →</a>
            </div>
        </div>

        <div class="cal-scroll-container">
            <div class="cal-semaine-wrapper">
                <div class="echelle-temps">
                    <div class="echelle-header-v"></div>
                    <?php for($h=$start_h; $h<=$end_h; $h++): ?>
                        <div class="heure-slot"><?= sprintf('%02d:00', $h) ?></div>
                    <?php endfor; ?>
                </div>

                <div class="cal-grille-semaine">
                    <?php
                    $curr = clone $week_start;
                    for ($i = 0; $i < 7; $i++):
                        $d_str = $curr->format('Y-m-d');
                        $is_auj = ($d_str == date('Y-m-d'));
                    ?>
                        <div class="colonne-jour <?= $is_auj ? 'auj' : '' ?>">
                            <!-- LIEN VERS LA PAGE CALENDRIER FILTRÉE AU CLIC SUR LE JOUR -->
                            <a href="pageCalendrier.php?date=<?= $d_str ?>" style="text-decoration: none; color: inherit;">
                                <div class="header-jour <?= $is_auj ? 'act' : '' ?>">
                                    <span class="n"><?= $jours_sem[$i] ?></span>
                                    <span class="d"><?= $curr->format('d') ?></span>
                                </div>
                            </a>
                            
                            <div class="corps-jour" style="height: <?= ($end_h - $start_h + 1) * $px_h ?>px;">
                                <?php if (isset($rdv_positionnes[$d_str])): ?>
                                    <?php foreach ($rdv_positionnes[$d_str] as $r): ?>
                                        <div class="rdv-item statut-<?= $r['statut'] ?>" 
                                             style="top: <?= $r['top_px'] ?>px; height: <?= $r['height_px'] ?>px; left: <?= $r['left_offset'] ?>px; width: calc(100% - <?= $r['left_offset'] + 4 ?>px);"
                                             onclick='afficherDetails(<?= json_encode($r) ?>)'>
                                            
                                            <span class="t"><?= substr($r['heure_rdv'], 0, 5) ?></span>
                                            
                                            <span class="a">
                                                <?= htmlspecialchars($r['animal_nom']) ?> 
                                                <small style="opacity: 0.8; font-weight: normal;">
                                                    avec Dr. <?= htmlspecialchars($r['vet_nom']) ?>
                                                </small>
                                            </span>
                                            
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php $curr->modify('+1 day'); endfor; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="rdv-aujourdhui">
        <h2>Rendez-vous du jour (<?= date('d/m/Y') ?>)</h2>
        <?php if (!empty($rdvs_aujourdhui)) : ?>
            <div class="liste-rdv-mini">
                <?php foreach ($rdvs_aujourdhui as $rdv) : ?>
                    <div class="rdv-mini">
                        <span class="heure"><?= substr($rdv['heure_rdv'], 0, 5) ?></span>
                        <span class="animal"><?= htmlspecialchars($rdv['animal_nom']) ?></span>
                        <span class="client"><?= htmlspecialchars($rdv['proprietaire_nom'].' '.$rdv['proprietaire_prenom']) ?></span>
                        <span class="vet">Dr. <?= htmlspecialchars($rdv['vet_nom']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="aucun-rdv">Aucun rendez-vous prévu aujourd'hui.</p>
        <?php endif; ?>
    </section>
</div>

<div id="modalRDV" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close-modal" onclick="fermerModal()">&times;</span>
        <h3>Détails du Rendez-vous</h3>
        <div id="modalBody"></div>
    </div>
</div>

<script>
function afficherDetails(rdv) {
    const m = document.getElementById('modalRDV');
    document.getElementById('modalBody').innerHTML = `
        <p><strong>Vétérinaire :</strong> Dr. ${rdv.vet_nom} ${rdv.vet_prenom}</p>
        <p><strong>Heure :</strong> ${rdv.heure_rdv.substring(0,5)}</p>
        <p><strong>Animal :</strong> ${rdv.animal_nom} (${rdv.espece})</p>
        <p><strong>Propriétaire :</strong> ${rdv.proprietaire_nom} ${rdv.proprietaire_prenom}</p>
        <p><strong>Motif :</strong> ${rdv.motif || 'Non spécifié'}</p>
        <p><strong>Statut :</strong> ${rdv.statut}</p>
    `;
    m.style.display = 'flex';
}
function fermerModal() { document.getElementById('modalRDV').style.display = 'none'; }
window.onclick = function(e) { if (e.target.className === 'modal') fermerModal(); }
</script>

<?php include "footerAdmin.php"; ?>
