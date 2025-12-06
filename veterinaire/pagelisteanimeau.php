<?php 
require_once "headerVeterinaire.php";
require_once "../Back-End/Back-Veterinaire.php";
require_once "../Back-End/pdo.php";

$recherche = isset($_GET['q']) ? trim($_GET['q']) : '';
$filtre_espece = $_GET['espece'] ?? 'tous';
$filtre_maladie = isset($_GET['maladie']) ? (int)$_GET['maladie'] : 0;
$filtre_tri = $_GET['tri'] ?? 'nom_asc';

function rechercherAnimauxAvance(PDO $connexion, string $recherche, string $espece, int $id_maladie, string $tri) {
    $sql = "SELECT a.*, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.email, u.telephone
            FROM Animal a
            INNER JOIN Utilisateur u ON a.id_proprietaire = u.id_utilisateur
            WHERE 1=1";
    $params = [];

    if ($recherche !== '') {
        $sql .= " AND (a.nom LIKE :rech OR u.nom LIKE :rech OR u.prenom LIKE :rech OR CONCAT(u.nom,' ',u.prenom) LIKE :rech)";
        $params[':rech'] = '%'.$recherche.'%';
    }
    if ($espece !== 'tous') {
        $sql .= " AND a.espece = :espece";
        $params[':espece'] = $espece;
    }
    if ($id_maladie > 0) {
        $sql .= " AND EXISTS (
                    SELECT 1 FROM Animal_Maladie am
                    WHERE am.id_animal = a.id_animal AND am.id_maladie = :id_maladie
                 )";
        $params[':id_maladie'] = $id_maladie;
    }

    switch ($tri) {
        case 'age_desc': $sql .= " ORDER BY a.date_naissance ASC"; break;   // plus vieux d’abord
        case 'age_asc':  $sql .= " ORDER BY a.date_naissance DESC"; break;  // plus jeune d’abord
        case 'prop_nom': $sql .= " ORDER BY proprietaire_nom ASC, proprietaire_prenom ASC"; break;
        default:         $sql .= " ORDER BY a.nom ASC"; break;
    }

    $stmt = $connexion->prepare($sql);
    foreach ($params as $k => $v) {
        $stmt->bindValue($k, $v);
    }
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$animaux = rechercherAnimauxAvance($connexion, $recherche, $filtre_espece, $filtre_maladie, $filtre_tri);
$especes = getAllEspeces($connexion);
$maladies = getAllMaladies($connexion);
?>
<link rel="stylesheet" href="cssVeterinaire/pagelisteanimeau.css">

<h1>Liste des animaux</h1>

<section class="filtre-bar">
    <form method="GET" class="filtre-form">
        <div class="filtre-ligne">
            <div class="filtre-champ recherche">
                <label>Recherche</label>
                <div class="champ-icone">
                    <span>🔍</span>
                    <input type="text" name="q" placeholder="Nom d'animal ou propriétaire" value="<?php echo htmlspecialchars($recherche); ?>">
                </div>
            </div>

            <div class="filtre-champ">
                <label>Espèce</label>
                <select name="espece">
                    <option value="tous">Toutes</option>
                    <?php foreach ($especes as $e) { ?>
                        <option value="<?php echo htmlspecialchars($e['espece']); ?>" <?php if ($filtre_espece === $e['espece']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($e['espece']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="filtre-champ">
                <label>Maladie</label>
                <select name="maladie">
                    <option value="0">Toutes</option>
                    <?php foreach ($maladies as $m) { ?>
                        <option value="<?php echo $m['id_maladie']; ?>" <?php if ($filtre_maladie == $m['id_maladie']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($m['nom_maladie']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="filtre-champ">
                <label>Trier par</label>
                <select name="tri">
                    <option value="nom_asc"  <?php if ($filtre_tri==='nom_asc')  echo 'selected'; ?>>Nom animal (A → Z)</option>
                    <option value="age_asc"  <?php if ($filtre_tri==='age_asc')  echo 'selected'; ?>>Âge (plus jeune → plus vieux)</option>
                    <option value="age_desc" <?php if ($filtre_tri==='age_desc') echo 'selected'; ?>>Âge (plus vieux → plus jeune)</option>
                    <option value="prop_nom" <?php if ($filtre_tri==='prop_nom') echo 'selected'; ?>>Nom propriétaire</option>
                </select>
            </div>
        </div>

        <div class="filtre-actions">
            <button type="submit" class="btn-principal">Appliquer</button>
            <a href="pagelisteanimeau.php" class="btn-secondaire">Réinitialiser</a>
        </div>
    </form>
</section>

<?php if ($recherche !== '' || $filtre_espece!=='tous' || $filtre_maladie>0) { ?>
<p class="resume-filtre">
    <?php echo count($animaux); ?> résultat(s) trouvés.
</p>
<?php } ?>

<section class="liste-animaux">
<?php if (count($animaux) === 0) { ?>
    <div class="aucun-resultat">
        <p>🐾 Aucun animal trouvé avec ces critères.</p>
    </div>
<?php } else { 
    foreach ($animaux as $animal) {
        $maladies_animal = getMaladiesAnimal($connexion, $animal['id_animal']);
?>
    <article class="carte-animal">
        <header class="carte-animal-header">
            <div>
                <h2><?php echo htmlspecialchars($animal['nom']); ?></h2>
                <p class="espece"><?php echo htmlspecialchars($animal['espece'] ?? 'Espèce inconnue'); ?></p>
            </div>
            <span class="badge-id">#<?php echo $animal['id_animal']; ?></span>
        </header>

        <div class="carte-animal-body">
            <p><strong>Race :</strong> <?php echo htmlspecialchars($animal['race'] ?? 'Non renseignée'); ?></p>
            <p><strong>Date de naissance :</strong> 
                <?php echo $animal['date_naissance'] ? date('d/m/Y', strtotime($animal['date_naissance'])) : '–'; ?>
            </p>
        </div>

        <section class="carte-animal-owner">
            <h3>👤 Propriétaire</h3>
            <p class="owner-name"><?php echo htmlspecialchars($animal['proprietaire_nom'].' '.$animal['proprietaire_prenom']); ?></p>
            <p>📧 <?php echo htmlspecialchars($animal['email']); ?></p>
            <p>📞 <?php echo htmlspecialchars($animal['telephone'] ?? 'Non renseigné'); ?></p>
        </section>

        <?php if (count($maladies_animal) > 0) { ?>
        <section class="carte-animal-maladies">
            <h3>⚠️ Problèmes de santé</h3>
            <div class="tags">
                <?php foreach ($maladies_animal as $m) { ?>
                    <span><?php echo htmlspecialchars($m['nom_maladie']); ?></span>
                <?php } ?>
            </div>
        </section>
        <?php } ?>
    </article>
<?php } } ?>
<style>h1 {
    text-align: center;
    color: #14557e;
    margin: 15px 0 20px;
    font-size: 1.8rem;
    font-weight: 700;
}

/* BARRE DE FILTRES */
.filtre-bar {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    padding: 18px 20px 14px;
    margin-bottom: 18px;
}
.filtre-form { display: flex; flex-direction: column; gap: 12px; }

.filtre-ligne {
    display: grid;
    grid-template-columns: minmax(0, 2fr) repeat(3, minmax(0, 1fr));
    gap: 12px;
}
.filtre-champ label {
    display: block;
    font-size: 0.8rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 4px;
}
.champ-icone {
    position: relative;
}
.champ-icone span {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
}
.champ-icone input {
    width: 100%;
    padding: 8px 10px 8px 32px;
}
.filtre-champ input,
.filtre-champ select {
    width: 100%;
    padding: 8px 10px;
    border-radius: 8px;
    border: 1px solid #d0d7e2;
    font-size: 0.9rem;
}

.filtre-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.btn-principal, .btn-secondaire {
    border-radius: 999px;
    padding: 8px 18px;
    font-size: 0.9rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
.btn-principal {
    background: #167aa8;
    color: white;
}
.btn-secondaire {
    background: #f1f4fb;
    color: #555;
}

.resume-filtre {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 10px;
}

/* CARTES ANIMAUX */
.liste-animaux {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 18px;
}
.carte-animal {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.07);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}
.carte-animal-header {
    padding: 14px 16px;
    background: linear-gradient(135deg, #167aa8, #14557e);
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.carte-animal-header h2 {
    font-size: 1.2rem;
    margin-bottom: 3px;
}
.carte-animal-header .espece {
    font-size: 0.9rem;
    opacity: 0.85;
}
.badge-id {
    padding: 3px 8px;
    border-radius: 999px;
    border: 1px solid rgba(255,255,255,0.8);
    font-size: 0.75rem;
}

.carte-animal-body,
.carte-animal-owner,
.carte-animal-maladies {
    padding: 10px 16px;
    font-size: 0.9rem;
}
.carte-animal-owner {
    background: #f5f7fb;
}
.carte-animal-owner h3,
.carte-animal-maladies h3 {
    font-size: 0.9rem;
    margin-bottom: 4px;
}
.owner-name {
    font-weight: 600;
    color: #14557e;
    margin-bottom: 4px;
}
.tags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 4px; }
.tags span {
    padding: 3px 8px;
    border-radius: 999px;
    background: #ffecec;
    color: #c0392b;
    font-size: 0.8rem;
}

.aucun-resultat {
    grid-column: 1 / -1;
    text-align: center;
    padding: 40px 10px;
    color: #777;
    background: #ffffff;
    border-radius: 14px;
}

@media (max-width: 900px) {
    .filtre-ligne { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .filtre-ligne { grid-template-columns: 1fr; }
}
</style>
</section>

<?php include "footerVeterinaire.php"; ?>
