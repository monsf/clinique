<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";

// Récupération des filtres
$filtre_espece = isset($_GET['espece']) ? $_GET['espece'] : '';
$filtre_maladie = isset($_GET['maladie']) ? (int)$_GET['maladie'] : 0;

// Récupération des animaux selon les filtres
if ($filtre_espece != '' && $filtre_espece != 'tous') {
    $animaux = getAnimauxByEspece($connexion, $filtre_espece);
} elseif ($filtre_maladie > 0) {
    $animaux = getAnimauxByMaladie($connexion, $filtre_maladie);
} else {
    $animaux = getAllAnimaux($connexion);
}

// Récupération des listes pour les filtres
$especes = getAllEspeces($connexion);
$maladies = getAllMaladies($connexion);

?>
<link rel="stylesheet" href="cssVeterinaire/pagelisteanimeau.css">

<h1>Liste des animaux</h1>

<section class="filtres">
    <form method="GET" action="">
        <fieldset>
            <legend>Filtrer par espèce</legend>
            <select name="espece" onchange="this.form.submit()">
                <option value="tous" <?php echo ($filtre_espece == 'tous' || $filtre_espece == '') ? 'selected' : ''; ?>>Toutes les espèces</option>
                <?php foreach ($especes as $espece) { ?>
                    <option value="<?php echo htmlspecialchars($espece['espece']); ?>" 
                            <?php echo ($filtre_espece == $espece['espece']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($espece['espece']); ?>
                    </option>
                <?php } ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>Filtrer par maladie</legend>
            <select name="maladie" onchange="this.form.submit()">
                <option value="0" <?php echo ($filtre_maladie == 0) ? 'selected' : ''; ?>>Toutes les maladies</option>
                <?php foreach ($maladies as $maladie) { ?>
                    <option value="<?php echo $maladie['id_maladie']; ?>" 
                            <?php echo ($filtre_maladie == $maladie['id_maladie']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($maladie['nom_maladie']); ?>
                    </option>
                <?php } ?>
            </select>
        </fieldset>

        <a href="pagelisteanimeau.php" class="btn btn-reset">Réinitialiser les filtres</a>
    </form>
</section>

<section class="liste-animaux">
    <?php if (count($animaux) > 0) { ?>
        <?php foreach ($animaux as $animal) { 
            $maladies_animal = getMaladiesAnimal($connexion, $animal['id_animal']);
        ?>
            <section class="carte-animal">
                <h3><?php echo htmlspecialchars($animal['nom']); ?></h3>
                <p><strong>Espèce:</strong> <?php echo htmlspecialchars($animal['espece'] ?? 'Non spécifié'); ?></p>
                <p><strong>Race:</strong> <?php echo htmlspecialchars($animal['race'] ?? 'Non spécifié'); ?></p>
                <p><strong>Date de naissance:</strong> <?php echo htmlspecialchars($animal['date_naissance'] ?? 'Non spécifié'); ?></p>
                
                <section class="info-proprietaire">
                    <h4>Propriétaire</h4>
                    <p><?php echo htmlspecialchars($animal['proprietaire_nom'] . ' ' . $animal['proprietaire_prenom']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($animal['email']); ?></p>
                    <p><strong>Téléphone:</strong> <?php echo htmlspecialchars($animal['telephone'] ?? 'Non renseigné'); ?></p>
                </section>

                <?php if (count($maladies_animal) > 0) { ?>
                    <section class="maladies">
                        <h4>Maladies</h4>
                        <ul>
                            <?php foreach ($maladies_animal as $maladie) { ?>
                                <li><?php echo htmlspecialchars($maladie['nom_maladie']); ?></li>
                            <?php } ?>
                        </ul>
                    </section>
                <?php } ?>
            </section>
        <?php } ?>
    <?php } else { ?>
        <p class="aucun-resultat">Aucun animal trouvé avec ces critères.</p>
    <?php } ?>
</section>

<?php include "footerVeterinaire.php"; ?>
