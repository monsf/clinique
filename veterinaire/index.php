<?php 
require_once __DIR__ . '/../config.php';
require_once "headerVeterinaire.php";
require_once __DIR__ . "/../Back-End/Back-Veterinaire.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";
$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Calcul de la semaine
$today = new DateTime();
if (isset($_GET['week_start'])) {
    $week_start = new DateTime($_GET['week_start']);
} else {
    $week_start = clone $today;
    $week_start->modify('monday this week');
}
$week_end = clone $week_start;
$week_end->modify('+6 days');

// Navigation semaine
$prev_week = clone $week_start;
$prev_week->modify('-7 days');
$next_week = clone $week_start;
$next_week->modify('+7 days');

// RDV de la semaine (ANNULÉS EXCLUS)
function getRDVSemaine(PDO $connexion, int $id_vet, string $date_debut, string $date_fin) {
    $sql = "SELECT rv.*, a.nom AS animal_nom, a.espece,
            u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom
            FROM Rendez_Vous rv
            INNER JOIN Animal a ON rv.id_animal = a.id_animal
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE rv.id_veterinaire = :id_vet
              AND rv.statut != 'annulé'
              AND rv.date_rdv BETWEEN :date_debut AND :date_fin
            ORDER BY rv.date_rdv, rv.heure_rdv";
    $stmt = $connexion->prepare($sql);
    $stmt->bindValue(':id_vet', $id_vet, PDO::PARAM_INT);
    $stmt->bindValue(':date_debut', $date_debut, PDO::PARAM_STR);
    $stmt->bindValue(':date_fin', $date_fin, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$rdvs_semaine = getRDVSemaine(
    $connexion,
    $id_veterinaire,
    $week_start->format('Y-m-d'),
    $week_end->format('Y-m-d')
);

// Organiser les RDV par jour
$rdv_par_jour = [];
foreach ($rdvs_semaine as $rdv) {
    $jour = $rdv['date_rdv'];
    if (!isset($rdv_par_jour[$jour])) {
        $rdv_par_jour[$jour] = [];
    }
    $rdv_par_jour[$jour][] = $rdv;
}

// Stats
$rdvs_aujourdhui = getRDVByDate($connexion, $id_veterinaire, date('Y-m-d'));
$rdvs_futurs = getRDVFuturs($connexion, $id_veterinaire);
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);

$jours_semaine = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>

<link rel="stylesheet" href="cssVeterinaire/index.css">

<h1>Bonjour, Docteur <?php echo htmlspecialchars($_SESSION['User_Name'] ?? ''); ?> !</h1>

<!-- STATISTIQUES -->
<section class="statistiques">
    <div class="carte-stat">
        <h3>RDV Aujourd'hui</h3>
        <p class="nombre"><?php echo count($rdvs_aujourdhui); ?></p>
        <a href="pageprochainrdv.php?date=<?php echo date('Y-m-d'); ?>" class="btn-stat">Voir</a>
    </div>

    <div class="carte-stat">
        <h3>RDV à venir</h3>
        <p class="nombre"><?php echo count($rdvs_futurs); ?></p>
        <a href="pageprochainrdv.php" class="btn-stat">Voir l'agenda</a>
    </div>

    <div class="carte-stat">
        <h3>Disponibilités</h3>
        <p class="nombre"><?php echo count($disponibilites); ?></p>
        <a href="pagedisponibilité.php" class="btn-stat">Gérer</a>
    </div>

    <div class="carte-stat carte-action">
        <h3>Nouveau RDV</h3>
        <p class="icone">📅</p>
        <a href="pagePrendreRDV.php" class="btn-stat btn-action">Prendre RDV</a>
    </div>
</section>

<!-- CALENDRIER SEMAINE -->
<section class="calendrier-semaine">
    <div class="cal-header">
        <a href="?week_start=<?php echo $prev_week->format('Y-m-d'); ?>" class="btn-nav">← Semaine précédente</a>
        <h2>
            <?php
            echo $week_start->format('d') . ' - ' . $week_end->format('d') . ' ' .
                 $mois_fr[(int)$week_end->format('m')] . ' ' . $week_end->format('Y');
            ?>
        </h2>
        <a href="?week_start=<?php echo $next_week->format('Y-m-d'); ?>" class="btn-nav">Semaine suivante →</a>
    </div>

    <div class="cal-grille">
        <?php
        $current_day = clone $week_start;
        for ($i = 0; $i < 7; $i++) {
            $date_str = $current_day->format('Y-m-d');
            $est_aujourdhui = ($date_str == $today->format('Y-m-d'));
            $classe_jour = $est_aujourdhui ? 'jour-colonne aujourdhui' : 'jour-colonne';
        ?>
            <div class="<?php echo $classe_jour; ?>">
                <div class="jour-header <?php echo $est_aujourdhui ? 'header-aujourdhui' : ''; ?>">
                    <span class="jour-nom"><?php echo $jours_semaine[$i]; ?></span>
                    <span class="jour-num"><?php echo $current_day->format('d'); ?></span>
                </div>

                <div class="jour-contenu">
                    <?php
                    if (isset($rdv_par_jour[$date_str])) {
                        foreach ($rdv_par_jour[$date_str] as $rdv) {
                            $classe_statut = 'rdv-' . str_replace(['é', 'û'], ['e', 'u'], $rdv['statut']);
                    ?>
                            <div class="rdv-bloc <?php echo $classe_statut; ?>"
                                 onclick='afficherDetails(<?php echo json_encode($rdv, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'>
                                <span class="rdv-heure"><?php echo substr($rdv['heure_rdv'], 0, 5); ?></span>
                                <span class="rdv-animal"><?php echo htmlspecialchars($rdv['animal_nom']); ?></span>
                            </div>
                    <?php
                        }
                    } else {
                    ?>
                        <div class="aucun-rdv-jour">-</div>
                    <?php } ?>
                </div>
            </div>
        <?php $current_day->modify('+1 day'); } ?>
    </div>
</section>

<div id="modalRDV" class="modal" style="display:none;">
    <div class="modal-content">
        <span class="close-modal" onclick="fermerModal()">&times;</span>
        <h3>Détails du rendez-vous</h3>
        <div id="modalBody"></div>
    </div>
</div>



<script>
function afficherDetails(rdv) {
    const modal = document.getElementById('modalRDV');
    const body = document.getElementById('modalBody');

    const dateObj = new Date(rdv.date_rdv);
    const dateStr = dateObj.toLocaleDateString('fr-FR');

    const statutClass =
        rdv.statut === 'prévu' ? 'badge-prevu' :
        (rdv.statut === 'terminé' ? 'badge-termine' : 'badge-annule');

    body.innerHTML = `
        <p><strong>Date :</strong> ${dateStr}</p>
        <p><strong>Heure :</strong> ${String(rdv.heure_rdv).substring(0,5)}</p>
        <p><strong>Animal :</strong> ${rdv.animal_nom} (${rdv.espece || 'Non spécifié'})</p>
        <p><strong>Propriétaire :</strong> ${rdv.proprietaire_nom} ${rdv.proprietaire_prenom}</p>
        <p><strong>Motif :</strong> ${rdv.motif || 'Non spécifié'}</p>
        <p><strong>Statut :</strong> <span class="badge ${statutClass}">${rdv.statut}</span></p>
        <div class="modal-actions">
            <a href="pageprochainrdv.php?date=${rdv.date_rdv}" class="btn-modal">Voir dans l'agenda</a>
        </div>
    `;
    modal.style.display = 'flex';
}

function fermerModal() {
    document.getElementById('modalRDV').style.display = 'none';
}

window.onclick = function(e) {
    if (e.target.className === 'modal') fermerModal();
}
</script>




<style>/* STATISTIQUES */
.statistiques {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}
.carte-stat {
    background: white;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    border-top: 4px solid #2a7da6;
    transition: transform 0.3s;
}
.carte-stat:hover { transform: translateY(-5px); }
.carte-stat h3 { color: #666; font-size: 0.9em; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
.carte-stat .nombre { font-size: 3em; font-weight: bold; color: #2a7da6; margin: 10px 0; }
.carte-stat .icone { font-size: 3em; margin: 10px 0; }
.carte-action { border-top-color: #27ae60; }

.btn-stat {
    display: inline-block;
    padding: 10px 25px;
    background: linear-gradient(135deg, #2a7da6, #1f5d7a);
    color: white;
    text-decoration: none;
    border-radius: 25px;
    font-size: 0.85em;
    font-weight: 600;
    transition: all 0.3s;
}
.btn-stat:hover { transform: scale(1.05); box-shadow: 0 5px 15px rgba(42,125,166,0.3); }
.btn-action { background: linear-gradient(135deg, #27ae60, #2ecc71) !important; }

/* CALENDRIER SEMAINE */
.calendrier-semaine {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
}
.cal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 25px;
    background: linear-gradient(135deg, #2a7da6, #1f5d7a);
    color: white;
}
.cal-header h2 { margin: 0; font-size: 1.3em; }

.btn-nav {
    padding: 8px 15px;
    background: rgba(255,255,255,0.2);
    color: white;
    text-decoration: none;
    border-radius: 20px;
    font-size: 0.85em;
    transition: all 0.3s;
}
.btn-nav:hover { background: rgba(255,255,255,0.3); }

.cal-grille {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    min-height: 400px;
}
.jour-colonne {
    border-right: 1px solid #eee;
    display: flex;
    flex-direction: column;
}
.jour-colonne:last-child { border-right: none; }
.jour-colonne.aujourdhui { background: #f0f8ff; }

.jour-header {
    padding: 15px 10px;
    text-align: center;
    background: #f8f9fa;
    border-bottom: 2px solid #eee;
}
.jour-header.header-aujourdhui {
    background: #2a7da6;
    color: white;
}
.jour-nom { display: block; font-size: 0.8em; text-transform: uppercase; letter-spacing: 1px; opacity: 0.7; }
.jour-num { display: block; font-size: 1.5em; font-weight: bold; margin-top: 5px; }

.jour-contenu {
    flex: 1;
    padding: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.rdv-bloc {
    padding: 8px 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    border-left: 4px solid;
}
.rdv-bloc:hover { transform: scale(1.02); box-shadow: 0 3px 10px rgba(0,0,0,0.15); }
.rdv-prevu { background: #e8f5e9; border-color: #27ae60; }
.rdv-termine { background: #eceff1; border-color: #78909c; }
.rdv-annule { background: #ffebee; border-color: #e74c3c; }

.rdv-heure { display: block; font-weight: bold; font-size: 0.85em; color: #333; }
.rdv-animal { display: block; font-size: 0.8em; color: #666; margin-top: 2px; }

.aucun-rdv-jour { text-align: center; color: #ccc; padding: 20px; }

/* MODAL */
.modal {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.modal-content {
    background: white;
    padding: 30px;
    border-radius: 15px;
    max-width: 450px;
    width: 90%;
    position: relative;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}
.close-modal {
    position: absolute;
    top: 15px; right: 20px;
    font-size: 1.8em;
    cursor: pointer;
    color: #999;
    transition: color 0.3s;
}
.close-modal:hover { color: #333; }
.modal-content h3 { margin: 0 0 20px; color: #2a7da6; }
.modal-content p { margin: 10px 0; color: #555; }
.badge { padding: 4px 12px; border-radius: 15px; font-size: 0.85em; font-weight: bold; }
.badge-prevu { background: #d4edda; color: #155724; }
.badge-termine { background: #e2e3e5; color: #383d41; }
.badge-annule { background: #f8d7da; color: #721c24; }
.modal-actions { margin-top: 20px; text-align: center; }
.btn-modal {
    display: inline-block;
    padding: 10px 25px;
    background: #2a7da6;
    color: white;
    text-decoration: none;
    border-radius: 25px;
}

@media (max-width: 900px) {
    .statistiques { grid-template-columns: repeat(2, 1fr); }
    .cal-grille { grid-template-columns: 1fr; }
    .jour-colonne { border-right: none; border-bottom: 1px solid #eee; }
}
</style>
<?php include "footerVeterinaire.php"; ?>
