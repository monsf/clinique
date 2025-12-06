<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";

$filtre_espece = isset($_GET['espece']) ? $_GET['espece'] : '';
$filtre_maladie = isset($_GET['maladie']) ? (int)$_GET['maladie'] : 0;

if ($filtre_espece != '' && $filtre_espece != 'tous') {
    $animaux = getAnimauxByEspece($connexion, $filtre_espece);
} elseif ($filtre_maladie > 0) {
    $animaux = getAnimauxByMaladie($connexion, $filtre_maladie);
} else {
    $animaux = getAllAnimaux($connexion);
}

$especes = getAllEspeces($connexion);
$maladies = getAllMaladies($connexion);
?>

<link rel="stylesheet" href="cssVeterinaire/pagelisteanimeau.css">

<h1>Liste des animaux</h1>

<section class="filtres">
    <form method="GET" action="">
        <fieldset>
            <legend>Espèce</legend>
            <select name="espece" onchange="this.form.submit()">
                <option value="tous">Toutes</option>
                <?php foreach ($especes as $espece) { ?>
                    <option value="<?php echo htmlspecialchars($espece['espece']); ?>" 
                            <?php echo ($filtre_espece == $espece['espece']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($espece['espece']); ?>
                    </option>
                <?php } ?>
            </select>
        </fieldset>

        <fieldset>
            <legend>Maladie</legend>
            <select name="maladie" onchange="this.form.submit()">
                <option value="0">Toutes</option>
                <?php foreach ($maladies as $maladie) { ?>
                    <option value="<?php echo $maladie['id_maladie']; ?>" 
                            <?php echo ($filtre_maladie == $maladie['id_maladie']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($maladie['nom_maladie']); ?>
                    </option>
                <?php } ?>
            </select>
        </fieldset>

        <a href="pagelisteanimeau.php" class="btn-reset">Réinitialiser</a>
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
                <p><strong>Naissance:</strong> <?php echo $animal['date_naissance'] ? date('d/m/Y', strtotime($animal['date_naissance'])) : 'Non spécifié'; ?></p>
                
                <section class="info-proprietaire">
                    <h4>👤 Propriétaire</h4>
                    <p><?php echo htmlspecialchars($animal['proprietaire_nom'] . ' ' . $animal['proprietaire_prenom']); ?></p>
                    <p>📧 <?php echo htmlspecialchars($animal['email']); ?></p>
                    <p>📞 <?php echo htmlspecialchars($animal['telephone'] ?? '-'); ?></p>
                </section>

                <?php if (count($maladies_animal) > 0) { ?>
                    <section class="maladies">
                        <h4>⚠️ Maladies</h4>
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
        <p class="aucun-resultat">Aucun animal trouvé.</p>
    <?php } ?>
</section>

<?php include "footerVeterinaire.php"; ?>
