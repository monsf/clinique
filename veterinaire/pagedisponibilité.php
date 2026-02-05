<?php
require_once __DIR__ . '/../config.php';
require_once "headerVeterinaire.php";
require_once __DIR__ . "/../Back-End/Back-Veterinaire.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

/* ==========================
   ACTIONS
   ========================== */
if (isset($_POST['action_ajouter'])) {
    $granularite = isset($_POST['granularite']) ? (int)$_POST['granularite'] : 30;
    ajouterDisponibilite($connexion, $id_veterinaire, $_POST['date'], $_POST['heure_debut'], $_POST['heure_fin'], $granularite);
    header('Location: pagedisponibilité.php?msg=ajoute');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    supprimerDisponibilite($connexion, (int)$_GET['id']);
    header('Location: pagedisponibilité.php?msg=supprime');
    exit();
}

// Suppression multiple (ids[])
if (isset($_POST['action_supprimer_multiple']) && isset($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = $_POST['ids'];
    $count = 0;

    foreach ($ids as $id) {
        $id = (int)$id;

        // Sécurité : supprimer uniquement si libre (pas de RDV prévu dessus)
        $sql = "
            SELECT d.*,
                   CASE
                     WHEN EXISTS (
                       SELECT 1
                       FROM Rendez_Vous rv
                       WHERE rv.id_veterinaire = d.id_veterinaire
                         AND rv.date_rdv = d.date_dispo
                         AND rv.heure_rdv >= d.heure_debut
                         AND rv.heure_rdv <  d.heure_fin
                         AND rv.statut = 'prévu'
                     ) THEN 0
                     ELSE 1
                   END AS est_disponible_calc
            FROM Disponibilite_Veterinaire d
            WHERE d.id_disponibilite = :id
        ";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $dispo = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dispo && (int)$dispo['est_disponible_calc'] === 1) {
            supprimerDisponibilite($connexion, $id);
            $count++;
        }
    }

    header('Location: pagedisponibilité.php?msg=supprime_multiple&count=' . $count);
    exit();
}

/* ==========================
   SEMAINE
   ========================== */
$today = new DateTime();

if (isset($_GET['week_start'])) {
    $week_start = new DateTime($_GET['week_start']);
} else {
    $week_start = clone $today;
    $week_start->modify('monday this week');
}

$week_end = clone $week_start;
$week_end->modify('+6 days');

$prev_week = clone $week_start;
$prev_week->modify('-7 days');

$next_week = clone $week_start;
$next_week->modify('+7 days');

/* ==========================
   DONNÉES
   ========================== */
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);

$dispos_par_jour = [];
foreach ($disponibilites as $dispo) {
    $date = $dispo['date_dispo'];
    if ($date >= $week_start->format('Y-m-d') && $date <= $week_end->format('Y-m-d')) {
        if (!isset($dispos_par_jour[$date])) $dispos_par_jour[$date] = [];
        $dispos_par_jour[$date][] = $dispo;
    }
}

$jours_semaine = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>

<link rel="stylesheet" href="<?php echo CSS_VETERINAIRE_URL; ?>pagedisponibilité.css">

<h1>Gérer mes disponibilités</h1>

<?php if (isset($_GET['msg'])) { ?>
    <section class="message-success">
        <?php
        if ($_GET['msg'] === 'ajoute') echo "✅ Disponibilité ajoutée avec succès.";
        elseif ($_GET['msg'] === 'supprime') echo "✅ Disponibilité supprimée.";
        elseif ($_GET['msg'] === 'supprime_multiple') echo "✅ " . (int)($_GET['count'] ?? 0) . " disponibilité(s) supprimée(s).";
        ?>
    </section>
<?php } ?>

<!-- BARRE SELECTION = VRAI FORM -->
<form method="POST" id="formSuppMultiple" class="barre-selection" style="display:none;">
    <input type="hidden" name="action_supprimer_multiple" value="1">
    <span id="compteurSelection">0 disponibilité(s) sélectionnée(s)</span>

    <button type="button" onclick="deselectAll()" class="btn-deselect">Tout désélectionner</button>
    <button type="submit" class="btn-supprimer-selection">🗑️ Supprimer la sélection</button>

    <div id="idsContainer"></div>
</form>

<!-- FORMULAIRE AJOUT -->
<section class="formulaire-dispo">
    <h2>➕ Ajouter une disponibilité</h2>
    <form method="POST" action="">
        <section class="form-row">
            <section class="form-group">
                <label for="date">Date</label>
                <input type="date" name="date" id="date" required
                       value="<?php echo $week_start->format('Y-m-d'); ?>"
                       min="<?php echo date('Y-m-d'); ?>">
            </section>

            <section class="form-group">
                <label for="heure_debut">Heure de début</label>
                <input type="time" name="heure_debut" id="heure_debut" required value="08:00">
            </section>

            <section class="form-group">
                <label for="heure_fin">Heure de fin</label>
                <input type="time" name="heure_fin" id="heure_fin" required value="18:00">
            </section>

            <section class="form-group">
                <label for="granularite">Durée des créneaux</label>
                <select name="granularite" id="granularite">
                    <option value="15">15 minutes</option>
                    <option value="30" selected>30 minutes</option>
                    <option value="45">45 minutes</option>
                    <option value="60">1 heure</option>
                </select>
            </section>
        </section>

        <button type="submit" name="action_ajouter" class="btn btn-ajouter">Ajouter</button>
    </form>
</section>

<!-- AGENDA -->
<section class="calendrier-disponibilites">
    <div class="cal-header">
        <a href="?week_start=<?php echo $prev_week->format('Y-m-d'); ?>" class="btn-nav">← Semaine précédente</a>
        <h2><?php echo $week_start->format('d') . ' - ' . $week_end->format('d') . ' ' . $mois_fr[(int)$week_end->format('m')] . ' ' . $week_end->format('Y'); ?></h2>
        <a href="?week_start=<?php echo $next_week->format('Y-m-d'); ?>" class="btn-nav">Semaine suivante →</a>
    </div>

    <div class="agenda-container">
        <div class="agenda-grid">
            <!-- Heures -->
            <div class="heures-colonne">
                <div class="header-vide"></div>
                <?php for ($h = 8; $h <= 22; $h++) { ?>
                    <div class="heure-label"><?php echo sprintf('%02d:00', $h); ?></div>
                <?php } ?>
            </div>

            <!-- Jours -->
            <?php
            $current_day = clone $week_start;
            for ($i = 0; $i < 7; $i++) {
                $date_str = $current_day->format('Y-m-d');
                $est_aujourdhui = ($date_str === $today->format('Y-m-d'));
            ?>
                <div class="jour-colonne <?php echo $est_aujourdhui ? 'aujourdhui' : ''; ?>">
                    <div class="jour-header <?php echo $est_aujourdhui ? 'header-aujourdhui' : ''; ?>">
                        <span class="jour-nom"><?php echo $jours_semaine[$i]; ?></span>
                        <span class="jour-num"><?php echo $current_day->format('d'); ?></span>
                    </div>

                    <div class="jour-horaire">
                        <?php for ($h = 8; $h <= 22; $h++) echo '<div class="cellule-heure"></div>'; ?>

                        <?php
                        if (isset($dispos_par_jour[$date_str])) {
                            foreach ($dispos_par_jour[$date_str] as $dispo) {

                                $heure_debut = (int)substr($dispo['heure_debut'], 0, 2);
                                $minute_debut = (int)substr($dispo['heure_debut'], 3, 2);

                                $heure_fin = (int)substr($dispo['heure_fin'], 0, 2);
                                $minute_fin = (int)substr($dispo['heure_fin'], 3, 2);

                                $debut_minutes = ($heure_debut - 8) * 60 + $minute_debut;
                                $fin_minutes   = ($heure_fin - 8) * 60 + $minute_fin;
                                $duree_minutes = $fin_minutes - $debut_minutes;

                                $top = ($debut_minutes / 60) * 60;
                                $height = ($duree_minutes / 60) * 60;

                                $est_libre = ((int)$dispo['est_disponible'] === 1);
                                $classe_statut = $est_libre ? 'dispo-libre' : 'dispo-reservee';
                                $selectionnable = $est_libre ? 'true' : 'false';
                                $statut_text = $est_libre ? '✓ Libre' : '✗ Réservée';
                        ?>
                            <div class="dispo-bloc <?php echo $classe_statut; ?>"
                                 data-id="<?php echo (int)$dispo['id_disponibilite']; ?>"
                                 data-selectionnable="<?php echo $selectionnable; ?>"
                                 style="top: <?php echo (int)$top; ?>px; height: <?php echo (int)$height; ?>px;"
                                 onclick="toggleSelection(this, event)"
                                 onmouseenter="survolSelection(this)"
                                 title="<?php echo $statut_text; ?>">
                                <span class="dispo-heure"><?php echo substr($dispo['heure_debut'], 0, 5); ?></span>
                                <span class="dispo-statut-mini"><?php echo $statut_text; ?></span>
                                <span class="dispo-heure"><?php echo substr($dispo['heure_fin'], 0, 5); ?></span>
                            </div>
                        <?php
                            }
                        }
                        ?>
                    </div>
                </div>
            <?php
                $current_day->modify('+1 day');
            }
            ?>
        </div>
    </div>
</section>

<style>
/* (Tu peux garder ton CSS externe. Ici je laisse juste le minimum si besoin) */
</style>

<script>
let selectedIds = new Set();
let isMouseDown = false;

document.addEventListener('mousedown', () => { isMouseDown = true; });
document.addEventListener('mouseup', () => { isMouseDown = false; });

function toggleSelection(element, e) {
    if (e) e.preventDefault();

    const selectionnable = element.getAttribute('data-selectionnable') === 'true';
    if (!selectionnable) return;

    const id = element.getAttribute('data-id');

    if (element.classList.contains('selected')) {
        element.classList.remove('selected');
        selectedIds.delete(id);
    } else {
        element.classList.add('selected');
        selectedIds.add(id);
    }

    renderIdsInputs();
    updateBarreSelection();
}

function survolSelection(element) {
    if (!isMouseDown) return;

    const selectionnable = element.getAttribute('data-selectionnable') === 'true';
    if (!selectionnable) return;

    const id = element.getAttribute('data-id');
    if (!element.classList.contains('selected')) {
        element.classList.add('selected');
        selectedIds.add(id);
        renderIdsInputs();
        updateBarreSelection();
    }
}

function updateBarreSelection() {
    const barre = document.getElementById('formSuppMultiple');
    const compteur = document.getElementById('compteurSelection');

    if (selectedIds.size > 0) {
        barre.style.display = 'flex';
        compteur.textContent = `${selectedIds.size} disponibilité(s) sélectionnée(s)`;
    } else {
        barre.style.display = 'none';
        compteur.textContent = `0 disponibilité(s) sélectionnée(s)`;
    }
}

function renderIdsInputs() {
    const container = document.getElementById('idsContainer');
    container.innerHTML = '';

    selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        container.appendChild(input);
    });
}

function deselectAll() {
    document.querySelectorAll('.dispo-bloc.selected').forEach(el => el.classList.remove('selected'));
    selectedIds.clear();
    renderIdsInputs();
    updateBarreSelection();
}

document.addEventListener('DOMContentLoaded', () => {
    // Evite la sélection de texte/drag
    document.querySelectorAll('.dispo-bloc').forEach(el => {
        el.addEventListener('mousedown', (e) => e.preventDefault());
    });

    const form = document.getElementById('formSuppMultiple');
    form.addEventListener('submit', (e) => {
        if (selectedIds.size === 0) {
            e.preventDefault();
            return;
        }
        if (!confirm(`Voulez-vous vraiment supprimer ${selectedIds.size} disponibilité(s) ?`)) {
            e.preventDefault();
        }
    });
});
</script>

<?php include "footerVeterinaire.php"; ?>
