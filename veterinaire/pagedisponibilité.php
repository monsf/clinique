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

if (isset($_POST['action_modifier'])) {
    $granularite = isset($_POST['granularite']) ? (int)$_POST['granularite'] : 30;
    modifierDisponibilite($connexion, (int)$_POST['id_dispo'], $_POST['date'], $_POST['heure_debut'], $_POST['heure_fin'], $granularite);
    header('Location: pagedisponibilité.php?msg=modifie');
    exit();
}

// Récupération des disponibilités
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);

// Si modification demandée
$dispo_a_modifier = null;
if (isset($_GET['modifier']) && isset($_GET['id'])) {
    $dispo_a_modifier = getDisponibiliteByID($connexion, (int)$_GET['id']);
}
?>

<link rel="stylesheet" href="cssVeterinaire/pagedisponibilité.css">

<h1>Gérer mes disponibilités</h1>

<?php if (isset($_GET['msg'])) { ?>
    <section class="message-success">
        <?php 
        if ($_GET['msg'] == 'ajoute') echo "Disponibilité ajoutée avec succès.";
        elseif ($_GET['msg'] == 'supprime') echo "Disponibilité supprimée.";
        elseif ($_GET['msg'] == 'modifie') echo "Disponibilité modifiée.";
        ?>
    </section>
<?php } ?>

<section class="gestion-dispo">
    
    <!-- FORMULAIRE -->
    <section class="formulaire-dispo">
        <h2><?php echo $dispo_a_modifier ? '✏️ Modifier' : '➕ Ajouter une disponibilité'; ?></h2>
        <form method="POST" action="">
            <?php if ($dispo_a_modifier) { ?>
                <input type="hidden" name="id_dispo" value="<?php echo $dispo_a_modifier['id_disponibilite']; ?>">
            <?php } ?>
            
            <section class="form-row">
                <section class="form-group">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" required 
                           value="<?php echo $dispo_a_modifier ? $dispo_a_modifier['date_dispo'] : ''; ?>"
                           min="<?php echo date('Y-m-d'); ?>">
                </section>
                
                <section class="form-group">
                    <label for="heure_debut">Heure de début</label>
                    <input type="time" name="heure_debut" id="heure_debut" required
                           value="<?php echo $dispo_a_modifier ? substr($dispo_a_modifier['heure_debut'], 0, 5) : '08:00'; ?>">
                </section>
                
                <section class="form-group">
                    <label for="heure_fin">Heure de fin</label>
                    <input type="time" name="heure_fin" id="heure_fin" required
                           value="<?php echo $dispo_a_modifier ? substr($dispo_a_modifier['heure_fin'], 0, 5) : '18:00'; ?>">
                </section>
                
                <section class="form-group">
                    <label for="granularite">Durée des créneaux</label>
                    <select name="granularite" id="granularite">
                        <?php 
                        $gran_actuelle = $dispo_a_modifier && isset($dispo_a_modifier['granularite']) ? $dispo_a_modifier['granularite'] : 30;
                        $options = [15 => '15 minutes', 30 => '30 minutes', 45 => '45 minutes', 60 => '1 heure'];
                        foreach ($options as $val => $label) {
                            $selected = ($gran_actuelle == $val) ? 'selected' : '';
                            echo "<option value=\"$val\" $selected>$label</option>";
                        }
                        ?>
                    </select>
                </section>
            </section>
            
            <section class="form-actions">
                <?php if ($dispo_a_modifier) { ?>
                    <button type="submit" name="action_modifier" class="btn btn-modifier">Modifier</button>
                    <a href="pagedisponibilité.php" class="btn btn-annuler">Annuler</a>
                <?php } else { ?>
                    <button type="submit" name="action_ajouter" class="btn btn-ajouter">Ajouter</button>
                <?php } ?>
            </section>
        </form>
    </section>
    
    <!-- LISTE DES DISPONIBILITÉS -->
    <section class="liste-disponibilites">
        <h2>📅 Mes disponibilités à venir</h2>
        
        <?php if (count($disponibilites) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Horaires</th>
                        <th>Créneaux</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disponibilites as $dispo) { 
                        $date = new DateTime($dispo['date_dispo']);
                        $date_formatted = $date->format('d/m/Y');
                        $jour = $date->format('l');
                        $jours_fr = ['Monday'=>'Lundi','Tuesday'=>'Mardi','Wednesday'=>'Mercredi','Thursday'=>'Jeudi','Friday'=>'Vendredi','Saturday'=>'Samedi','Sunday'=>'Dimanche'];
                        $jour_fr = $jours_fr[$jour];
                        
                        $granularite = isset($dispo['granularite']) ? $dispo['granularite'] : 30;
                        $statut = $dispo['est_disponible'] ? 'Disponible' : 'Réservé';
                        $class_statut = $dispo['est_disponible'] ? 'disponible' : 'reserve';
                    ?>
                        <tr>
                            <td>
                                <strong><?php echo $jour_fr; ?></strong><br>
                                <?php echo $date_formatted; ?>
                            </td>
                            <td><?php echo substr($dispo['heure_debut'], 0, 5) . ' - ' . substr($dispo['heure_fin'], 0, 5); ?></td>
                            <td><?php echo $granularite; ?> min</td>
                            <td><span class="badge <?php echo $class_statut; ?>"><?php echo $statut; ?></span></td>
                            <td class="actions">
                                <?php if ($dispo['est_disponible']) { ?>
                                    <a href="?modifier=1&id=<?php echo $dispo['id_disponibilite']; ?>" class="btn-petit btn-edit">✏️</a>
                                    <a href="?action=supprimer&id=<?php echo $dispo['id_disponibilite']; ?>" class="btn-petit btn-delete" onclick="return confirm('Supprimer cette disponibilité ?')">🗑️</a>
                                <?php } else { ?>
                                    <span class="non-modifiable">-</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="aucun-resultat">Aucune disponibilité enregistrée.</p>
        <?php } ?>
    </section>
</section>

<?php include "footerVeterinaire.php"; ?>
