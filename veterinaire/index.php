<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

// Récupération de l'ID du vétérinaire connecté
$id_veterinaire = getInfosUtilisateurMail($connexion, $_SESSION['User_Mail'])['id_utilisateur'];

// Récupération des prochains rendez-vous (les 5 prochains)
$rdvs_futurs = getRDVFuturs($connexion, $id_veterinaire);
$rdvs_futurs_limite = array_slice($rdvs_futurs, 0, 5);

// Récupération des statistiques
$total_rdv_futurs = count($rdvs_futurs);

// Récupération des animaux suivis
$animaux_liste = getAnimauxVeterinaire($connexion, $id_veterinaire);
$total_animaux = count($animaux_liste);

// Récupération des disponibilités
$disponibilites = getDisponibilitesVeterinaire($connexion, $id_veterinaire);
$total_disponibilites = count($disponibilites);

?>
<link rel="stylesheet" href="cssVeterinaire/index.css">

<h1>Bienvenue, Docteur !</h1>

<!-- Section statistiques -->
<section class="statistiques">
    <section class="carte-stat">
        <h3>Rendez-vous à venir</h3>
        <p class="nombre"><?php echo $total_rdv_futurs; ?></p>
        <a href="pageprochainrdv.php" class="btn-stat">Voir l'agenda</a>
    </section>

    <section class="carte-stat">
        <h3>Animaux suivis</h3>
        <p class="nombre"><?php echo $total_animaux; ?></p>
        <a href="pagelisteanimeau.php" class="btn-stat">Voir la liste</a>
    </section>

    <section class="carte-stat">
        <h3>Disponibilités</h3>
        <p class="nombre"><?php echo $total_disponibilites; ?></p>
        <a href="pagedisponibilité.php" class="btn-stat">Gérer</a>
    </section>
</section>

<!-- Section prochains rendez-vous -->
<section class="prochains-rdv">
    <h2>Vos prochains rendez-vous</h2>
    
    <?php if (count($rdvs_futurs_limite) > 0) { ?>
        <?php foreach ($rdvs_futurs_limite as $rdv) { 
            $date = new DateTime($rdv['date_rdv']);
            $date_formatted = $date->format('d/m/Y');
        ?>
            <section class="carte-rdv-mini">
                <section class="rdv-date">
                    <span class="jour"><?php echo $date->format('d'); ?></span>
                    <span class="mois"><?php echo $date->format('M'); ?></span>
                </section>
                <section class="rdv-info">
                    <h3><?php echo htmlspecialchars($rdv['animal_nom']); ?></h3>
                    <p><strong>Heure:</strong> <?php echo htmlspecialchars($rdv['heure_rdv']); ?></p>
                    <p><strong>Propriétaire:</strong> <?php echo htmlspecialchars($rdv['proprietaire_nom'] . ' ' . $rdv['proprietaire_prenom']); ?></p>
                    <?php if ($rdv['motif']) { ?>
                        <p><strong>Motif:</strong> <?php echo htmlspecialchars($rdv['motif']); ?></p>
                    <?php } ?>
                </section>
            </section>
        <?php } ?>
        
        <?php if ($total_rdv_futurs > 5) { ?>
            <p class="voir-plus"><a href="pageprochainrdv.php">Voir tous les rendez-vous (<?php echo $total_rdv_futurs; ?>)</a></p>
        <?php } ?>
    <?php } else { ?>
        <p class="aucun-resultat">Aucun rendez-vous à venir.</p>
    <?php } ?>
</section>

<?php include "footerVeterinaire.php"; ?>
