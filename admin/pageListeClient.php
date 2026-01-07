<?php 
require_once "headerAdmin.php";
require_once "../Back-End/RecuperationInformation-Back.php";
require_once "../Back-End/pdo.php";


$recherche = isset($_GET['q']) ? trim($_GET['q']) : '';
$filtre_tri = $_GET['tri'] ?? 'nom_asc';


// Récupération des données filtrées
$clients = rechercherClientsAvance($connexion, $recherche, $filtre_tri);
?>

<!-- Lien vers le fichier CSS externe -->
<link rel="stylesheet" href="cssAdmin/pageListeClient.css">

<h1>Liste des clients</h1>

<!-- BARRE DE RECHERCHE ET FILTRES -->
<section class="filtre-bar">
    <form method="GET" class="filtre-form">
        <div class="filtre-ligne">
            <!-- Champ Recherche -->
            <div class="filtre-champ recherche">
                <label>Recherche</label>
                <div class="champ-icone">
                    <span>🔍</span>
                    <input type="text" name="q" placeholder="Nom, prénom, email..." value="<?php echo htmlspecialchars($recherche); ?>">
                </div>
            </div>

            <!-- Champ Tri -->
            <div class="filtre-champ">
                <label>Trier par</label>
                <select name="tri">
                    <option value="nom_asc"    <?php if ($filtre_tri==='nom_asc') echo 'selected'; ?>>Nom (A → Z)</option>
                    <option value="nom_desc"   <?php if ($filtre_tri==='nom_desc') echo 'selected'; ?>>Nom (Z → A)</option>
                    <option value="prenom_asc" <?php if ($filtre_tri==='prenom_asc') echo 'selected'; ?>>Prénom (A → Z)</option>
                    <option value="id_desc"    <?php if ($filtre_tri==='id_desc') echo 'selected'; ?>>Plus récents</option>
                </select>
            </div>
        </div>

        <div class="filtre-actions">
            <button type="submit" class="btn-principal">Appliquer</button>
            <a href="pageListeClient.php" class="btn-secondaire">Réinitialiser</a>
        </div>
    </form>
</section>

<!-- RÉSULTAT DU FILTRE -->
<?php if ($recherche !== '') { ?>
<p class="resume-filtre">
    <?php echo count($clients); ?> client(s) trouvé(s).
</p>
<?php } ?>

<!-- LISTE DES CLIENTS (GRILLE) -->
<section class="liste-clients">
<?php if (count($clients) === 0) { ?>
    <div class="aucun-resultat">
        <p>🚫 Aucun client trouvé avec ces critères.</p>
    </div>
<?php } else { 
    foreach ($clients as $client) {
        // Récupération des animaux de ce client
        $infosAnimal = getInfosAnimalParProp($connexion, $client['id_utilisateur']);
?>
    <article class="carte-client">
        <!-- HEADER : Infos principales du client -->
        <header class="carte-client-header">
            <div>
                <h2><?php echo htmlspecialchars($client['nom'] ?? 'Nom inconnu'); ?> <?php echo htmlspecialchars($client['prenom'] ?? ''); ?></h2>
                <p class="contact-info">📧 <?php echo htmlspecialchars($client['email'] ?? 'Non renseigné'); ?></p>
            </div>
            <span class="badge-id">#<?php echo $client['id_utilisateur']; ?></span>
        </header>

        <!-- BODY : Informations détaillées -->
        <div class="carte-client-body">
            <p><strong>📞 Téléphone :</strong> <?php echo htmlspecialchars($client['telephone'] ?? 'Non renseigné'); ?></p>
            <p><strong>🏠 Adresse :</strong> <?php echo htmlspecialchars($client['adresse'] ?? 'Non renseignée'); ?></p>
        </div>

        <!-- SECTION ANIMAUX -->
        <section class="carte-client-animaux">
            <h3>🐾 Animaux</h3>
            <?php if (!empty($infosAnimal)): ?>
                <div class="liste-animaux-client">
                    <?php foreach($infosAnimal as $animal): 
                        // Récupération du vétérinaire pour cet animal
                        $vetInfos = getInfosVeterinaireParID($connexion, $animal['id_veterinaire']);
                    ?>
                        <div class="animal-item">
                            <div class="animal-info">
                                <strong><?php echo htmlspecialchars($animal['nom']); ?></strong>
                                <span class="espece">(<?php echo htmlspecialchars($animal['espece']); ?>)</span>
                            </div>
                            <p class="race-info"><?php echo htmlspecialchars($animal['race'] ?? 'Race non spécifiée'); ?></p>
                            
                            <!-- Affichage sécurisé du vétérinaire -->
                            <p class="vet-info">
                                👨‍⚕️ 
                                <?php 
                                if (empty($vetInfos)) {
                                    echo "Aucun vétérinaire assigné";
                                } else {
                                    $nomVet = !empty($vetInfos['nom']) ? $vetInfos['nom'] : "Non renseigné";
                                    $prenomVet = !empty($vetInfos['prenom']) ? $vetInfos['prenom'] : "";
                                    echo "Dr. " . htmlspecialchars($nomVet . ' ' . $prenomVet);
                                }
                                ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="no-animal">Aucun animal enregistré.</p>
            <?php endif; ?>
        </section>
    </article>
<?php } } ?>
</section>

<?php 
include "footerAdmin.php";
?>
