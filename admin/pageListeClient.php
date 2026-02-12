<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../Back-End/pdo.php";

// 1. RÉCUPÉRATION DES FILTRES
$recherche = isset($_GET['q']) ? trim($_GET['q']) : '';
$filtre_espece = $_GET['espece'] ?? 'tous';
$tri = $_GET['tri'] ?? 'nom_asc';

// 2. FONCTIONS DE DONNÉES
function getEspeces(PDO $connexion) {
    $sql = "SELECT DISTINCT espece FROM Animal WHERE espece IS NOT NULL AND espece <> '' ORDER BY espece ASC";
    $st = $connexion->prepare($sql);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

function rechercherClientsAvecAnimaux(PDO $connexion, string $recherche, string $espece, string $tri) {
    $sql = "
        SELECT 
            u.id_utilisateur, u.nom, u.prenom, u.email, u.telephone,
            COUNT(a.id_animal) AS nb_animaux,
            GROUP_CONCAT(
                DISTINCT CONCAT(a.nom, ' (', COALESCE(NULLIF(a.espece,''),'?'), ')')
                ORDER BY a.nom ASC SEPARATOR ' • '
            ) AS animaux_affichage
        FROM Utilisateur u
        LEFT JOIN Animal a ON a.id_proprietaire = u.id_utilisateur
        WHERE u.role = 'client'
    ";

    $params = [];
    if ($espece !== 'tous') {
        $sql .= " AND u.id_utilisateur IN (SELECT id_proprietaire FROM Animal WHERE espece = :espece)";
        $params[':espece'] = $espece;
    }

    if ($recherche !== '') {
        $sql .= " AND (u.nom LIKE :rech OR u.prenom LIKE :rech OR u.email LIKE :rech OR a.nom LIKE :rech)";
        $params[':rech'] = '%'.$recherche.'%';
    }

    $sql .= " GROUP BY u.id_utilisateur ";

    switch ($tri) {
        case 'nb_animaux_desc': $sql .= " ORDER BY nb_animaux DESC, u.nom ASC"; break;
        case 'nom_desc': $sql .= " ORDER BY u.nom DESC"; break;
        default: $sql .= " ORDER BY u.nom ASC"; break;
    }

    $st = $connexion->prepare($sql);
    $st->execute($params);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

$especes = getEspeces($connexion);
$clients = rechercherClientsAvecAnimaux($connexion, $recherche, $filtre_espece, $tri);

// Inclusion du header (qui contient <html>, <head>, <body> et le début du <main>)
require_once "headerAdmin.php";

function h($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
?>

<!-- Lien vers le CSS externe -->
<link rel="stylesheet" href="<?php echo CSS_ADMIN_URL; ?>pageListeClient.css">

<div class="page-clients">
    <h1>Gestion des clients</h1>

    <!-- SECTION FILTRES -->
    <section class="filtre-bar">
        <form method="GET" class="filtre-form">
            <div class="filtre-ligne">
                <div class="filtre-champ">
                    <label>Recherche rapide</label>
                    <div class="champ-icone">
                        <span>🔍</span>
                        <input type="text" name="q" placeholder="Nom, email, animal..." value="<?php echo h($recherche); ?>">
                    </div>
                </div>

                <div class="filtre-champ">
                    <label>Espèce</label>
                    <select name="espece">
                        <option value="tous" <?php if($filtre_espece==='tous') echo 'selected'; ?>>Toutes les espèces</option>
                        <?php foreach ($especes as $e): ?>
                            <option value="<?php echo h($e['espece']); ?>" <?php if($filtre_espece===$e['espece']) echo 'selected'; ?>>
                                <?php echo h($e['espece']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filtre-champ">
                    <label>Trier par</label>
                    <select name="tri">
                        <option value="nom_asc" <?php if($tri==='nom_asc') echo 'selected'; ?>>Nom A → Z</option>
                        <option value="nom_desc" <?php if($tri==='nom_desc') echo 'selected'; ?>>Nom Z → A</option>
                        <option value="nb_animaux_desc" <?php if($tri==='nb_animaux_desc') echo 'selected'; ?>>Nombre d'animaux</option>
                    </select>
                </div>
            </div>

            <div class="filtre-actions">
                <button class="btn-principal" type="submit">Appliquer les filtres</button>
                <a class="btn-secondaire" href="pageListeClient.php">Réinitialiser</a>
            </div>
        </form>
    </section>

    <!-- GRILLE DES CARTES -->
    <section class="liste">
        <?php if (count($clients) === 0): ?>
            <div class="empty">🚫 Aucun client trouvé dans la base de données.</div>
        <?php else: foreach ($clients as $c): ?>
            <article class="carte">
                <header>
                    <div class="header-info">
                        <h2><?php echo h($c['nom'].' '.$c['prenom']); ?></h2>
                        <p class="sub"><?php echo h($c['email']); ?></p>
                    </div>
                    <span class="badge">#<?php echo (int)$c['id_utilisateur']; ?></span>
                </header>

                <div class="body">
                    <div class="info-row">
                        <strong>📞 Téléphone :</strong> 
                        <span><?php echo h($c['telephone'] ?? '—'); ?></span>
                    </div>
                    
                    <div class="animaux-section">
                        <div class="titre-animaux">
                            <span>🐾 Animaux</span>
                            <span class="nb-pill"><?php echo (int)$c['nb_animaux']; ?></span>
                        </div>
                        <div class="animaux-liste <?php echo $c['nb_animaux'] > 0 ? '' : 'muted'; ?>">
                            <?php echo $c['nb_animaux'] > 0 ? h($c['animaux_affichage']) : 'Aucun animal enregistré'; ?>
                        </div>
                    </div>
                </div>

                <footer class="foot">
                    <a href="ficheClient.php?id=<?php echo (int)$c['id_utilisateur']; ?>" class="mini-btn">
                        Ouvrir la fiche détaillée
                    </a>
                </footer>
            </article>
        <?php endforeach; endif; ?>
    </section>
</div>

<?php 
// Inclusion du footer (qui ferme le <main>, <body> et <html>)
include "footerAdmin.php"; 
?>
