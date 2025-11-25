<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

// Récupération de l'ID du vétérinaire connecté
$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Traitement des actions
if (isset($_POST['action_ajouter'])) {
    ajouterDisponibilite($connexion, $id_veterinaire, $_POST['date'], $_POST['heure_debut'], $_POST['heure_fin']);
    header('Location: pagedisponibilité.php');
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id'])) {
    supprimerDisponibilite($connexion, (int)$_GET['id']);
    header('Location: pagedisponibilité.php');
    exit();
}

if (isset($_POST['action_modifier'])) {
    modifierDisponibilite($connexion, (int)$_POST['id_dispo'], $_POST['date'], $_POST['heure_debut'], $_POST['heure_fin']);
    header('Location: pagedisponibilité.php');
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

<section class="gestion-dispo">
    
    <!-- Formulaire d'ajout ou modification -->
    <section class="formulaire-dispo">
        <h2><?php echo $dispo_a_modifier ? 'Modifier une disponibilité' : 'Ajouter une disponibilité'; ?></h2>
        <form method="POST" action="">
            <?php if ($dispo_a_modifier) { ?>
                <input type="hidden" name="id_dispo" value="<?php echo $dispo_a_modifier['id_disponibilite']; ?>">
            <?php } ?>
            
            <label for="date">Date</label>
            <input type="date" name="date" id="date" required 
                   value="<?php echo $dispo_a_modifier ? $dispo_a_modifier['date_dispo'] : ''; ?>"
                   min="<?php echo date('Y-m-d'); ?>">

            <label for="heure_debut">Heure de début</label>
            <input type="time" name="heure_debut" id="heure_debut" required
                   value="<?php echo $dispo_a_modifier ? $dispo_a_modifier['heure_debut'] : ''; ?>">

            <label for="heure_fin">Heure de fin</label>
            <input type="time" name="heure_fin" id="heure_fin" required
                   value="<?php echo $dispo_a_modifier ? $dispo_a_modifier['heure_fin'] : ''; ?>">

            <?php if ($dispo_a_modifier) { ?>
                <button type="submit" name="action_modifier" class="btn btn-modifier">Modifier</button>
                <a href="pagedisponibilité.php" class="btn btn-annuler">Annuler</a>
            <?php } else { ?>
                <button type="submit" name="action_ajouter" class="btn btn-ajouter">Ajouter</button>
            <?php } ?>
        </form>
    </section>

    <!-- Liste des disponibilités -->
    <section class="liste-disponibilites">
        <h2>Mes disponibilités</h2>
        <?php if (count($disponibilites) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Heure de début</th>
                        <th>Heure de fin</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($disponibilites as $dispo) { 
                        $date = new DateTime($dispo['date_dispo']);
                        $date_formatted = $date->format('d/m/Y');
                        $statut = $dispo['est_disponible'] ? 'Disponible' : 'Réservé';
                        $class_statut = $dispo['est_disponible'] ? 'disponible' : 'reserve';
                    ?>
                        <tr class="<?php echo $class_statut; ?>">
                            <td><?php echo $date_formatted; ?></td>
                            <td><?php echo htmlspecialchars($dispo['heure_debut']); ?></td>
                            <td><?php echo htmlspecialchars($dispo['heure_fin']); ?></td>
                            <td><span class="badge-statut <?php echo $class_statut; ?>"><?php echo $statut; ?></span></td>
                            <td class="actions">
                                <?php if ($dispo['est_disponible']) { ?>
                                    <a href="pagedisponibilité.php?modifier=1&id=<?php echo $dispo['id_disponibilite']; ?>" 
                                       class="btn btn-petit btn-modifier">Modifier</a>
                                    <a href="pagedisponibilité.php?action=supprimer&id=<?php echo $dispo['id_disponibilite']; ?>" 
                                       class="btn btn-petit btn-supprimer" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette disponibilité ?')">Supprimer</a>
                                <?php } else { ?>
                                    <span class="non-modifiable">Non modifiable (réservé)</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p class="aucun-resultat">Vous n'avez aucune disponibilité enregistrée.</p>
        <?php } ?>
    </section>

</section>

<?php include "footerVeterinaire.php"; ?>
