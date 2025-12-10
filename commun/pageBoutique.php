<?php require_once "../header.php";
require_once "../Back-End/RecuperationInformation-Back.php";
require_once "../Back-End/pdo.php";
?>

<link rel="stylesheet" href="cssCommun/pageBoutique.css">

<section class="titre-boutique">
    <h1>Bienvenue dans la boutique de notre clinique !</h1>
    <a class="btn-panier" href="pagePanier.php">Voir le panier</a>
</section>

<section class="page-boutique">
    <aside class="categories">
        <h3>Catégories</h3>
        <?php
            $categories = ['Alimentation', 'Hygiène', 'Santé', 'Accessoires', 'Litière'];
            $categorie_active = isset($_GET['categorie']) ? $_GET['categorie'] : 'Alimentation';
            
            foreach($categories as $cat) {
                $active = ($cat === $categorie_active) ? 'active' : '';
                echo '<a href="?categorie=' . urlencode($cat) . '" class="cat-card ' . $active . '">' . htmlspecialchars($cat) . '</a>';
            }
        ?>
    </aside>

    <section class="bloc-produit">
        <div class="top-bar">
            <form method="GET" style="width: 100%; display: flex; justify-content: center;">
                <input class="input-recherche" type="text" name="search" placeholder="Rechercher un produit..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <input type="hidden" name="categorie" value="<?php echo htmlspecialchars($categorie_active); ?>">
            </form>
        </div>

        <div class="tri-group">
            <?php
                $tri_active = isset($_GET['tri']) ? $_GET['tri'] : 'AZ';
                $tris = [
                    'AZ' => 'Trier A-Z',
                    'ZA' => 'Trier Z-A',
                    'prix_croissant' => 'Prix ↑',
                    'prix_decroissant' => 'Prix ↓'
                ];
                
                foreach($tris as $key => $label) {
                    $active = ($key === $tri_active) ? 'active' : '';
                    $search_param = isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                    echo '<a href="?categorie=' . urlencode($categorie_active) . '&tri=' . $key . $search_param . '" class="btn-tri ' . $active . '">' . $label . '</a>';
                }
            ?>
        </div>

        <section class="produits-grid">
            <?php
                // Récupérer tous les produits
                $produits = getAllProduits($connexion);
                
                if(empty($produits)) {
                    echo '<p style="grid-column: 1/-1; text-align: center; padding: 20px;">Aucun produit disponible.</p>';
                } else {

                    
                    // Afficher les produits
                    if(count($produits) === 0) {
                        echo '<p style="grid-column: 1/-1; text-align: center; padding: 20px;">Aucun produit trouvé.</p>';
                    } else {
                        foreach($produits as $produit) {
                            echo '
                            <div class="produit-card">
                                <div class="img-produit"></div>
                                <p class="nom-produit">' . htmlspecialchars($produit['nom']) . '</p>
                                <p class="type-produit">' . htmlspecialchars($produit['categorie']) . '</p>
                                <p class="prix-produit">' . number_format(floatval($produit['prix']), 2, ',', ' ') . '€</p>
                                <p class="stock-produit">Stock : ' . intval($produit['stock']) . '</p>
                            </div>
                            ';
                        }
                    }
                }
            ?>
        </section>
    </section>
</section>

<?php include "../footer.php" ?>