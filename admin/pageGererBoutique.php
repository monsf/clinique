<?php require_once "headerAdmin.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";


// Tableau avec TOUTES les catégories
$categories = [
    'Alimentation',
    'Hygiène',
    'Santé',
    'Accessoires',
    'Litière'
];

// Gestion des actions 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'ajouter') {
            ajouterProduit(
                $connexion,
                $_POST['nom'],
                $_POST['description'],
                $_POST['prix'],
                $_POST['stock'],     
                $_POST['categorie']   
            );
        } elseif ($_POST['action'] === 'modifier') {
            modifierProduit(
                $connexion,
                $_POST['id_produit'],
                $_POST['nom'],
                $_POST['description'],
                $_POST['prix'],
                $_POST['categorie'],
                $_POST['stock']
            );
        } elseif ($_POST['action'] === 'supprimer') {
            supprimerProduit($connexion, $_POST['id_produit']);
        }
    }
}


// Récupérer tous les produits
$produits = getAllProduits($connexion);


// Filtrage par catégorie
if (isset($_GET['categorie']) && $_GET['categorie'] !== '') {
    $produits = array_filter($produits, fn($p) => $p['categorie'] === $_GET['categorie']);
}


// Filtrage par stock
if (isset($_GET['stock'])) {
    if ($_GET['stock'] === '0') {
        $produits = array_filter($produits, fn($p) => $p['stock'] == 0);
    } elseif ($_GET['stock'] === '1') {
        $produits = array_filter($produits, fn($p) => $p['stock'] > 0);
    }
}
?>

<link rel="stylesheet" href="cssAdmin/pageGererBoutique.css">

<h1>Gérer la Boutique</h1>

<a href="#ajouter-produit" class="btn-ajouter-produit">Ajouter un produit</a>

<!-- FILTRES -->
<section class="filtres-produits">
    <form method="GET">
        <label>Catégorie :</label>
        <select name="categorie" onchange="this.form.submit()">
            <option value="">Toutes</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>" <?php if(isset($_GET['categorie']) && $_GET['categorie']==$cat) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Stock :</label>
        <select name="stock" onchange="this.form.submit()">
            <option value="">Tous</option>
            <option value="1" <?php if(isset($_GET['stock']) && $_GET['stock']=='1') echo 'selected'; ?>>En stock</option>
            <option value="0" <?php if(isset($_GET['stock']) && $_GET['stock']=='0') echo 'selected'; ?>>Rupture</option>
        </select>
    </form>
</section>

<!-- Liste des produits -->
<section class="liste-produits">
    <h2>Produits existants</h2>
    <?php if (!empty($produits)): ?>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix (€)</th>
                    <th>Catégorie</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                    <tr>
                        <form method="POST">
                            <td><input type="text" name="nom" value="<?php echo htmlspecialchars($p['nom']); ?>"></td>
                            <td><input type="text" name="description" value="<?php echo htmlspecialchars($p['description']); ?>"></td>
                            <td><input type="number" step="0.01" name="prix" value="<?php echo $p['prix']; ?>"></td>
                            <td>
                                <select name="categorie" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php if($p['categorie'] == $cat) echo 'selected'; ?>>
                                            <?php echo htmlspecialchars($cat); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td><input type="number" name="stock" value="<?php echo $p['stock']; ?>"></td>
                            <td>
                                <input type="hidden" name="id_produit" value="<?php echo $p['id_produit']; ?>">
                                <button type="submit" name="action" value="modifier" class="btn-modifier">Modifier</button>
                                <button type="submit" name="action" value="supprimer" class="btn-supprimer">Supprimer</button>
                            </td>
                        </form>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun produit disponible.</p>
    <?php endif; ?>
</section>

<!-- Ajouter un produit -->
<section class="ajouter-produit" id="ajouter-produit">
    <h2>Ajouter un nouveau produit</h2>
    <form method="POST">
        <input type="hidden" name="action" value="ajouter">

        <label>Nom</label>
        <input type="text" name="nom" required>

        <label>Description</label>
        <input type="text" name="description" required>

        <label>Prix (€)</label>
        <input type="number" step="0.01" name="prix" required>

        <label>Catégorie</label>
        <select name="categorie" required>
            <option value="">-- Sélectionner une catégorie --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>">
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Stock</label>
        <input type="number" name="stock" min="0" required>

        <button type="submit">Ajouter</button>
    </form>
</section>

<?php include "footerAdmin.php"; ?>