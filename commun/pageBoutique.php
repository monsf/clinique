<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";
require_once __DIR__ . "/../Back-End/pdo.php";


$UPLOAD_URL = UPLOADS_URL . "produits/";


$search = trim($_GET['search'] ?? '');
$tri_active = $_GET['tri'] ?? 'AZ';
$categorie_active = $_GET['categorie'] ?? 'all';
$stock_active = $_GET['stock'] ?? 'all';

//sécurité 
if ($categorie_active === '') $categorie_active = 'all';
if (!in_array($stock_active, ['all', 'dispo', 'indispo'], true)) $stock_active = 'all';
if (!in_array($tri_active, ['AZ', 'ZA', 'prix_croissant', 'prix_decroissant'], true)) $tri_active = 'AZ';


$categories_db = getAllCategories($connexion);

$produits = getAllProduits($connexion);

//filtres 
if ($categorie_active !== 'all') {
    $produits = array_filter($produits, function($p) use ($categorie_active) {
        return ($p['categorie'] ?? '') === $categorie_active;
    });
}

if ($stock_active === 'dispo') {
    $produits = array_filter($produits, fn($p) => (int)($p['stock'] ?? 0) > 0);
} elseif ($stock_active === 'indispo') {
    $produits = array_filter($produits, fn($p) => (int)($p['stock'] ?? 0) === 0);
}

if ($search !== '') {
    $search_lower = mb_strtolower($search);
    $produits = array_filter($produits, function($p) use ($search_lower) {
        $nom = mb_strtolower($p['nom'] ?? '');
        return mb_strpos($nom, $search_lower) !== false;
    });
}

//tri
$produits = array_values($produits);

if ($tri_active === 'ZA') {
    usort($produits, fn($a, $b) => strcasecmp($b['nom'] ?? '', $a['nom'] ?? ''));
} elseif ($tri_active === 'prix_croissant') {
    usort($produits, fn($a, $b) => (float)($a['prix'] ?? 0) <=> (float)($b['prix'] ?? 0));
} elseif ($tri_active === 'prix_decroissant') {
    usort($produits, fn($a, $b) => (float)($b['prix'] ?? 0) <=> (float)($a['prix'] ?? 0));
} else {
    usort($produits, fn($a, $b) => strcasecmp($a['nom'] ?? '', $b['nom'] ?? ''));
}


$search_param = ($search !== '') ? '&search=' . urlencode($search) : '';
$tri_param = ($tri_active !== '') ? '&tri=' . urlencode($tri_active) : '';
$stock_param = ($stock_active !== '') ? '&stock=' . urlencode($stock_active) : '';
?>

<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageBoutique.css">

<section class="titre-boutique">
    <h1>Bienvenue dans la boutique de notre clinique !</h1>
    <p> Ici vous pouvez consulter le catalogue des produits vendues par notre clinique. </p>
</section>

<section class="page-boutique">

    <aside class="categories">
        <h3>Catégories</h3>

        <?php
        $active_all = ($categorie_active === 'all') ? 'active' : '';
        echo '<a href="?categorie=all' . $tri_param . $stock_param . $search_param . '" class="cat-card ' . $active_all . '">Toutes</a>';

        foreach ($categories_db as $cat) {
            $nomCat = $cat['nom'] ?? '';
            if ($nomCat === '') continue;

            $active = ($nomCat === $categorie_active) ? 'active' : '';
            echo '<a href="?categorie=' . urlencode($nomCat) . $tri_param . $stock_param . $search_param . '" class="cat-card ' . $active . '">'
                . htmlspecialchars($nomCat)
                . '</a>';
        }
        ?>
    </aside>

    <section class="bloc-produit">

        <div class="top-bar">
            <form method="GET" style="width: 100%; display: flex; justify-content: center;">
                <input
                    class="input-recherche"
                    type="search"
                    name="search"
                    placeholder="Rechercher un produit..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
                <input type="hidden" name="categorie" value="<?php echo htmlspecialchars($categorie_active); ?>">
                <input type="hidden" name="tri" value="<?php echo htmlspecialchars($tri_active); ?>">
                <input type="hidden" name="stock" value="<?php echo htmlspecialchars($stock_active); ?>">
            </form>
        </div>

        <div class="tri-group">
            <?php
            $tris = [
                'AZ' => 'Trier A-Z',
                'ZA' => 'Trier Z-A',
                'prix_croissant' => 'Prix ↑',
                'prix_decroissant' => 'Prix ↓'
            ];

            foreach ($tris as $key => $label) {
                $active = ($key === $tri_active) ? 'active' : '';
                echo '<a href="?categorie=' . urlencode($categorie_active)
                    . '&tri=' . urlencode($key)
                    . $stock_param
                    . $search_param
                    . '" class="btn-tri ' . $active . '">'
                    . htmlspecialchars($label)
                    . '</a>';
            }
            ?>
        </div>

        <div class="stock-group">
            <?php
            $stocks = [
                'all' => 'Stock : Tous',
                'dispo' => 'Disponible',
                'indispo' => 'Indisponible'
            ];

            foreach ($stocks as $key => $label) {
                $active = ($key === $stock_active) ? 'active' : '';
                echo '<a href="?categorie=' . urlencode($categorie_active)
                    . $tri_param
                    . '&stock=' . urlencode($key)
                    . $search_param
                    . '" class="btn-stock ' . $active . '">'
                    . htmlspecialchars($label)
                    . '</a>';
            }
            ?>
        </div>

        <section class="produits-grid">
            <?php
            if (empty($produits)) {
                echo '<p style="grid-column: 1/-1; text-align: center; padding: 20px;">Aucun produit trouvé.</p>';
            } else {
                foreach ($produits as $produit) {

                   
                    $imgHtml = '<div class="img-produit"></div>';

                    if (!empty($produit['image'])) {
                        // on récupère juste le nom de fichier stocké en BD
                        $file = basename($produit['image']);              
                        $src  = $UPLOAD_URL . rawurlencode($file);         
                        $imgHtml = '<div class="img-produit"><img src="' . htmlspecialchars($src) . '" alt="image produit"></div>';
                    }

                    echo '
                    <div class="produit-card">
                        ' . $imgHtml . '
                        <p class="nom-produit">' . htmlspecialchars($produit['nom'] ?? '') . '</p>
                        <p class="type-produit">' . htmlspecialchars($produit['categorie'] ?? '') . '</p>
                        <p class="desc-produit">' . htmlspecialchars($produit['description'] ?? '') . '</p>
                        <p class="prix-produit">' . number_format((float)($produit['prix'] ?? 0), 2, ',', ' ') . '€</p>
                        <p class="stock-produit">Stock : ' . (int)($produit['stock'] ?? 0) . '</p>
                    </div>
                    ';
                }
            }
            ?>
        </section>

    </section>
</section>

<?php include "../footer.php"; ?>
