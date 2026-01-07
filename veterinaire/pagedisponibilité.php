<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Traitement des actions
if (isset($_POST['action_ajouter'])) {
    $granularite = isset($_POST['granularite']) ? (int)$_POST['granularite'] : 30;
    ajouterDisponibilite($connexion, $id_veterinaire, $_POST['date'], $_POST['heure_debut'], $_POST['heure_fin'], $granularite);
    header('Location: pagedisponibilité.php?msg=ajoute');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id'])) {
    supprimerDisponibilite($connexion, (int)$_GET['id']);
    header('Location: pagedisponibilité.php?msg=supprime');
    exit();
}

// Suppression multiple
if (isset($_POST['action_supprimer_multiple']) && isset($_POST['ids'])) {
    $ids = $_POST['ids'];
    $count = 0;
    foreach ($ids as $id) {
        // Vérifier que la dispo est libre avant suppression
        $sql = "SELECT d.*, 
                CASE 
                    WHEN EXISTS (
                        SELECT 1 FROM Rendez_Vous rv 
                        WHERE rv.id_veterinaire = d.id_veterinaire 
                        AND rv.date_rdv = d.date_dispo 
                        AND rv.heure_rdv >= d.heure_debut 
                        AND rv.heure_rdv < d.heure_fin
                        AND rv.statut = 'prévu'
                    ) THEN 0
                    ELSE 1
                END AS est_disponible
                FROM Disponibilite d
                WHERE d.id_disponibilite = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        $dispo = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($dispo && $dispo['est_disponible'] == 1) {
            supprimerDisponibilite($connexion, (int)$id);
            $count++;
        }
    }
    header('Location: pagedisponibilité.php?msg=supprime_multiple&count=' . $count);
    exit();
}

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

// Récupération des disponibilités avec statut réservé
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);

// Organiser les disponibilités par jour
$dispos_par_jour = [];
foreach ($disponibilites as $dispo) {
    $date = $dispo['date_dispo'];
    if ($date >= $week_start->format('Y-m-d') && $date <= $week_end->format('Y-m-d')) {
        if (!isset($dispos_par_jour[$date])) {
            $dispos_par_jour[$date] = [];
        }
        $dispos_par_jour[$date][] = $dispo;
    }
}

$jours_semaine = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$mois_fr = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
?>

<link rel="stylesheet" href="cssVeterinaire/pagedisponibilité.css">

<h1>Gérer mes disponibilités</h1>

<?php if (isset($_GET['msg'])) { ?>
    <section class="message-success">
        <?php 
        if ($_GET['msg'] == 'ajoute') echo "✅ Disponibilité ajoutée avec succès.";
        elseif ($_GET['msg'] == 'supprime') echo "✅ Disponibilité supprimée.";
        elseif ($_GET['msg'] == 'supprime_multiple') echo "✅ " . $_GET['count'] . " disponibilité(s) supprimée(s).";
        ?>
    </section>
<?php } ?>

<!-- Barre d'actions pour sélection multiple -->
<div id="barreSelection" class="barre-selection" style="display:none;">
    <span id="compteurSelection">0 disponibilité(s) sélectionnée(s)</span>
    <button onclick="deselectAll()" class="btn-deselect">Tout désélectionner</button>
    <button onclick="supprimerSelection()" class="btn-supprimer-selection">🗑️ Supprimer la sélection</button>
</div>

<!-- FORMULAIRE D'AJOUT -->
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

<!-- AGENDA SEMAINE DES DISPONIBILITÉS -->
<section class="calendrier-disponibilites">
    <div class="cal-header">
        <a href="?week_start=<?php echo $prev_week->format('Y-m-d'); ?>" class="btn-nav">← Semaine précédente</a>
        <h2><?php echo $week_start->format('d') . ' - ' . $week_end->format('d') . ' ' . $mois_fr[(int)$week_end->format('m')] . ' ' . $week_end->format('Y'); ?></h2>
        <a href="?week_start=<?php echo $next_week->format('Y-m-d'); ?>" class="btn-nav">Semaine suivante →</a>
    </div>
    
    <div class="agenda-container">
        <div class="agenda-grid">
            <!-- Colonne des heures -->
            <div class="heures-colonne">
                <div class="header-vide"></div>
                <?php for ($h = 8; $h <= 22; $h++) { ?>
                    <div class="heure-label"><?php echo sprintf('%02d:00', $h); ?></div>
                <?php } ?>
            </div>
            
            <!-- Colonnes des jours -->
            <?php
            $current_day = clone $week_start;
            for ($i = 0; $i < 7; $i++) {
                $date_str = $current_day->format('Y-m-d');
                $est_aujourdhui = ($date_str == $today->format('Y-m-d'));
            ?>
                <div class="jour-colonne <?php echo $est_aujourdhui ? 'aujourdhui' : ''; ?>">
                    <div class="jour-header <?php echo $est_aujourdhui ? 'header-aujourdhui' : ''; ?>">
                        <span class="jour-nom"><?php echo $jours_semaine[$i]; ?></span>
                        <span class="jour-num"><?php echo $current_day->format('d'); ?></span>
                    </div>
                    
                    <div class="jour-horaire">
                        <?php 
                        for ($h = 8; $h <= 22; $h++) {
                            echo '<div class="cellule-heure"></div>';
                        }
                        ?>
                        
                        <!-- Disponibilités -->
                        <?php 
                        if (isset($dispos_par_jour[$date_str])) {
                            foreach ($dispos_par_jour[$date_str] as $dispo) {
                                $heure_debut = (int)substr($dispo['heure_debut'], 0, 2);
                                $minute_debut = (int)substr($dispo['heure_debut'], 3, 2);
                                $heure_fin = (int)substr($dispo['heure_fin'], 0, 2);
                                $minute_fin = (int)substr($dispo['heure_fin'], 3, 2);
                                
                                $debut_minutes = ($heure_debut - 8) * 60 + $minute_debut;
                                $fin_minutes = ($heure_fin - 8) * 60 + $minute_fin;
                                $duree_minutes = $fin_minutes - $debut_minutes;
                                
                                $top = ($debut_minutes / 60) * 60;
                                $height = ($duree_minutes / 60) * 60;
                                
                                // Utiliser est_disponible de la requête SQL
                                $est_libre = ($dispo['est_disponible'] == 1);
                                $classe_statut = $est_libre ? 'dispo-libre' : 'dispo-reservee';
                                $selectionnable = $est_libre ? 'true' : 'false';
                                $statut_text = $est_libre ? '✓ Libre' : '✗ Réservée';
                        ?>
                            <div class="dispo-bloc <?php echo $classe_statut; ?>" 
                                 data-id="<?php echo $dispo['id_disponibilite']; ?>"
                                 data-selectionnable="<?php echo $selectionnable; ?>"
                                 style="top: <?php echo $top; ?>px; height: <?php echo $height; ?>px;"
                                 onclick="toggleSelection(this)"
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

<!-- Formulaire caché pour suppression multiple -->
<form id="formSuppMultiple" method="POST" style="display:none;">
    <input type="hidden" name="action_supprimer_multiple" value="1">
    <div id="idsContainer"></div>
</form>

<style>
h1 {
    text-align: center;
    color: #14557e;
    margin: 15px 0 20px;
    font-size: 1.8rem;
    font-weight: 700;
}

.message-success {
    background: linear-gradient(135deg, #d4edda, #c3e6cb);
    color: #155724;
    padding: 12px 18px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-size: 0.95rem;
    text-align: center;
}

/* BARRE DE SÉLECTION */
.barre-selection {
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: white;
    padding: 15px 25px;
    border-radius: 12px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    animation: slideDown 0.3s ease;
}
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
#compteurSelection {
    font-weight: 600;
    font-size: 1.1rem;
}
.btn-deselect {
    padding: 8px 18px;
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 20px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.2s;
}
.btn-deselect:hover {
    background: rgba(255,255,255,0.3);
}
.btn-supprimer-selection {
    padding: 10px 25px;
    background: #e74c3c;
    color: white;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.2s;
}
.btn-supprimer-selection:hover {
    background: #c0392b;
    transform: scale(1.05);
}

/* FORMULAIRE */
.formulaire-dispo {
    background: white;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    padding: 20px 25px;
    margin-bottom: 25px;
}
.formulaire-dispo h2 {
    margin: 0 0 15px;
    font-size: 1.2rem;
    color: #14557e;
}
.form-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 15px;
}
.form-group label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
}
.form-group input,
.form-group select {
    width: 100%;
    padding: 8px 10px;
    border-radius: 8px;
    border: 1px solid #d0d7e2;
    font-size: 0.9rem;
}
.btn-ajouter {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
    padding: 10px 25px;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s;
}
.btn-ajouter:hover {
    transform: scale(1.05);
}

/* CALENDRIER */
.calendrier-disponibilites {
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
.cal-header h2 {
    margin: 0;
    font-size: 1.3em;
}
.btn-nav {
    padding: 8px 15px;
    background: rgba(255,255,255,0.2);
    color: white;
    text-decoration: none;
    border-radius: 20px;
    font-size: 0.85em;
    transition: all 0.3s;
}
.btn-nav:hover {
    background: rgba(255,255,255,0.3);
}

/* AGENDA */
.agenda-container {
    padding: 20px;
    overflow-x: auto;
}

.agenda-grid {
    display: grid;
    grid-template-columns: 60px repeat(7, 1fr);
    gap: 0;
    min-width: 900px;
}

.heures-colonne {
    display: flex;
    flex-direction: column;
}
.header-vide {
    height: 60px;
    border-bottom: 2px solid #ddd;
}
.heure-label {
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 600;
    color: #666;
    border-right: 2px solid #ddd;
    border-bottom: 1px solid #eee;
}

.jour-colonne {
    display: flex;
    flex-direction: column;
    border-right: 1px solid #ddd;
}
.jour-colonne:last-child {
    border-right: none;
}
.jour-colonne.aujourdhui {
    background: #f0f8ff;
}

.jour-header {
    height: 60px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-bottom: 2px solid #ddd;
}
.jour-header.header-aujourdhui {
    background: #2a7da6;
    color: white;
}
.jour-nom {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.8;
}
.jour-num {
    font-size: 1.3rem;
    font-weight: bold;
    margin-top: 2px;
}

.jour-horaire {
    position: relative;
    height: 900px;
}
.cellule-heure {
    height: 60px;
    border-bottom: 1px solid #eee;
}

/* Blocs de disponibilité */
.dispo-bloc {
    position: absolute;
    left: 2px;
    right: 2px;
    border-radius: 6px;
    padding: 6px 8px;
    cursor: pointer;
    transition: all 0.2s;
    border-left: 4px solid;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    font-size: 0.75rem;
    user-select: none;
}
.dispo-bloc:hover {
    transform: scale(1.03);
    box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    z-index: 10;
}
.dispo-libre {
    background: linear-gradient(135deg, #d4edda, #a8e6a1);
    border-color: #27ae60;
    color: #155724;
}
.dispo-reservee {
    background: linear-gradient(135deg, #ffe5e5, #ffb3b3);
    border-color: #e74c3c;
    color: #a71d2a;
    cursor: not-allowed;
}
.dispo-bloc.selected {
    background: linear-gradient(135deg, #3498db, #2980b9) !important;
    border-color: #2c3e50 !important;
    color: white !important;
    transform: scale(1.05);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.5);
    z-index: 20;
}
.dispo-heure {
    font-weight: bold;
    font-size: 0.7rem;
}
.dispo-statut-mini {
    font-size: 0.65rem;
    font-weight: 600;
    margin: 2px 0;
}

@media (max-width: 900px) {
    .form-row {
        grid-template-columns: 1fr 1fr;
    }
}
</style>

<script>
let selectedIds = new Set();
let isMouseDown = false;

document.addEventListener('mousedown', function() {
    isMouseDown = true;
});
document.addEventListener('mouseup', function() {
    isMouseDown = false;
});

function toggleSelection(element) {
    const selectionnable = element.getAttribute('data-selectionnable') === 'true';
    
    if (!selectionnable) {
        alert('Cette disponibilité est réservée et ne peut pas être supprimée.');
        return;
    }
    
    const id = element.getAttribute('data-id');
    
    if (element.classList.contains('selected')) {
        element.classList.remove('selected');
        selectedIds.delete(id);
    } else {
        element.classList.add('selected');
        selectedIds.add(id);
    }
    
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
        updateBarreSelection();
    }
}

function updateBarreSelection() {
    const barre = document.getElementById('barreSelection');
    const compteur = document.getElementById('compteurSelection');
    
    if (selectedIds.size > 0) {
        barre.style.display = 'flex';
        compteur.textContent = `${selectedIds.size} disponibilité(s) sélectionnée(s)`;
    } else {
        barre.style.display = 'none';
    }
}

function deselectAll() {
    document.querySelectorAll('.dispo-bloc.selected').forEach(el => {
        el.classList.remove('selected');
    });
    selectedIds.clear();
    updateBarreSelection();
}

function supprimerSelection() {
    if (selectedIds.size === 0) return;
    
    if (!confirm(`Voulez-vous vraiment supprimer ${selectedIds.size} disponibilité(s) ?`)) {
        return;
    }
    
    const form = document.getElementById('formSuppMultiple');
    const container = document.getElementById('idsContainer');
    container.innerHTML = '';
    
    selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        container.appendChild(input);
    });
    
    form.submit();
}
</script>

<?php include "footerVeterinaire.php"; ?>
