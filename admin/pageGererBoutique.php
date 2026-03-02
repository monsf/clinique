<?php
require_once __DIR__ . '/../config.php';
require_once "headerAdmin.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";

$UPLOAD_DIR = __DIR__ . "/../uploads/produits/";   // chemin disque
$UPLOAD_URL = UPLOADS_URL . "produits/";              // chemin pour afficher

if (!is_dir($UPLOAD_DIR)) {
    mkdir($UPLOAD_DIR, 0775, true);
}

/* Messages */
$message_success = "";
$message_error = "";

$search = trim($_GET['search'] ?? ''); // barre de recherche
$tri_active = $_GET['tri'] ?? 'AZ';    
$stock_active = $_GET['stock'] ?? 'all'; 
$categorie_active = $_GET['categorie'] ?? 'all'; 

if (!in_array($tri_active, ['AZ', 'ZA', 'prix_croissant', 'prix_decroissant'], true)) $tri_active = 'AZ';
if (!in_array($stock_active, ['all', 'dispo', 'indispo'], true)) $stock_active = 'all';
$categorie_active = ($categorie_active === '' ? 'all' : $categorie_active);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    $uploadImage = function(string $fieldName) use ($UPLOAD_DIR) : ?string {
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = $_FILES[$fieldName]['tmp_name'];
        $original = basename($_FILES[$fieldName]['name']);

        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        $newName = uniqid("p_", true) . "." . $ext;
        $dest = $UPLOAD_DIR . $newName;

        if (!move_uploaded_file($tmp, $dest)) {
            return null;
        }

        return $newName;
    };

    if ($_POST['action'] === 'ajouter') {
        $imageName = $uploadImage('image');

        $ok = ajouterProduit(
            $connexion,
            $_POST['nom'] ?? '',
            $_POST['description'] ?? '',
            $_POST['prix'] ?? 0,
            $_POST['stock'] ?? 0,
            (int)($_POST['id_categorie'] ?? 0),
            $imageName
        );

        if ($ok) $message_success = "Produit ajouté.";
        else $message_error = "Erreur lors de l'ajout du produit.";
    }

    elseif ($_POST['action'] === 'modifier') {
        $id_produit = (int)($_POST['id_produit'] ?? 0);

        $pOld = getProduitById($connexion, $id_produit);
        $oldImage = $pOld['image'] ?? null;

        $supprimer_image = isset($_POST['supprimer_image']) && $_POST['supprimer_image'] === '1';
        $newImageName = $uploadImage('image'); 

        $finalImage = $oldImage;
        if ($supprimer_image) $finalImage = null;
        if ($newImageName !== null) $finalImage = $newImageName;

        $ok = modifierProduit(
            $connexion,
            $id_produit,
            $_POST['nom'] ?? '',
            $_POST['description'] ?? '',
            $_POST['prix'] ?? 0,
            (int)($_POST['id_categorie'] ?? 0),
            (int)($_POST['stock'] ?? 0),
            $finalImage
        );

        if ($ok) {
            if (($supprimer_image || $newImageName !== null) && !empty($oldImage)) {
                $oldPath = $UPLOAD_DIR . $oldImage;
                if (is_file($oldPath)) @unlink($oldPath);
            }
            $message_success = "Produit modifié.";
        } else {
            if ($newImageName !== null) {
                $newPath = $UPLOAD_DIR . $newImageName;
                if (is_file($newPath)) @unlink($newPath);
            }
            $message_error = "Erreur lors de la modification du produit.";
        }
    }

    elseif ($_POST['action'] === 'supprimer') {
        $id = (int)($_POST['id_produit'] ?? 0);
        $pOld = getProduitById($connexion, $id);
        $oldImage = $pOld['image'] ?? null;

        $ok = supprimerProduit($connexion, $id);

        if ($ok) {
            if (!empty($oldImage)) {
                $oldPath = $UPLOAD_DIR . $oldImage;
                if (is_file($oldPath)) @unlink($oldPath);
            }
            $message_success = "Produit supprimé.";
        } else {
            $message_error = "Erreur lors de la suppression du produit.";
        }
    }

    elseif ($_POST['action'] === 'ajouter_categorie') {
        $nomCat = trim($_POST['nom_categorie'] ?? '');
        if ($nomCat === '') {
            $message_error = "Nom de catégorie vide.";
        } else {
            // VERIFICATION DOUBLON CATEGORIE
            if (categorieExiste($connexion, $nomCat)) {
                $message_error = "La catégorie '" . htmlspecialchars($nomCat) . "' existe déjà.";
            } else {
                $ok = ajouterCategorie($connexion, $nomCat);
                if ($ok) $message_success = "Catégorie ajoutée.";
                else $message_error = "Erreur lors de l'ajout de la catégorie.";
            }
        }
    }

    elseif ($_POST['action'] === 'supprimer_categorie') {
        $idCat = (int)($_POST['id_categorie'] ?? 0);
        if ($idCat <= 0) {
            $message_error = "Catégorie invalide.";
        } else {
            $ok = supprimerCategorie($connexion, $idCat);
            if ($ok) $message_success = "Catégorie supprimée.";
            else $message_error = "Impossible de supprimer (catégorie utilisée ou erreur).";
        }
    }
}

$categories_db = getAllCategories($connexion);
$produits = getAllProduits($connexion);

/* Filtres et tris (PHP) */
if ($categorie_active !== 'all') {
    $idCat = (int)$categorie_active;
    $produits = array_filter($produits, fn($p) => (int)($p['id_categorie'] ?? 0) === $idCat);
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
        $desc = mb_strtolower($p['description'] ?? '');
        return (mb_strpos($nom, $search_lower) !== false) || (mb_strpos($desc, $search_lower) !== false);
    });
}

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
?>

<link rel="stylesheet" href="<?php echo CSS_ADMIN_URL; ?>pageGererBoutique.css">

<h1>Gérer la Boutique</h1>

<div class="raccourcis-boutique">
  <a class="btn-raccourci" href="#bottom-grid">Ajouter/Supprimer un produit ou une catégorie</a>
</div>

<?php if (!empty($message_success)): ?>
  <div class="message-success"><?php echo htmlspecialchars($message_success); ?></div>
<?php endif; ?>

<?php if (!empty($message_error)): ?>
  <div class="message-error"><?php echo htmlspecialchars($message_error); ?></div>
<?php endif; ?>

<!-- BARRE FILTRES / RECHERCHE -->
<section class="filtres-produits">
  <h2>Filtres produits</h2>
  <form method="GET" class="filtres-form">
    <div class="filtres-row">
      <input class="input-recherche" type="search" name="search" placeholder="Rechercher (nom/description)..." value="<?php echo htmlspecialchars($search); ?>">
      <select name="categorie">
        <option value="all" <?php if ($categorie_active === 'all') echo 'selected'; ?>>Toutes catégories</option>
        <?php foreach ($categories_db as $cat): ?>
          <option value="<?php echo (int)$cat['id_categorie']; ?>" <?php if ((string)$categorie_active === (string)$cat['id_categorie']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($cat['nom']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <select name="tri">
        <option value="AZ" <?php if ($tri_active === 'AZ') echo 'selected'; ?>>A-Z</option>
        <option value="ZA" <?php if ($tri_active === 'ZA') echo 'selected'; ?>>Z-A</option>
        <option value="prix_croissant" <?php if ($tri_active === 'prix_croissant') echo 'selected'; ?>>Prix croissant</option>
        <option value="prix_decroissant" <?php if ($tri_active === 'prix_decroissant') echo 'selected'; ?>>Prix décroissant</option>
      </select>
      <select name="stock">
        <option value="all" <?php if ($stock_active === 'all') echo 'selected'; ?>>Stock : Tous</option>
        <option value="dispo" <?php if ($stock_active === 'dispo') echo 'selected'; ?>>Disponible</option>
        <option value="indispo" <?php if ($stock_active === 'indispo') echo 'selected'; ?>>Indisponible</option>
      </select>
    </div>
    <div class="filtres-actions">
      <button type="submit" class="btn-valider">Valider</button>
      <a class="btn-reset" href="pageGererBoutique.php">Réinitialiser</a>
    </div>
  </form>
</section>

<!-- Liste des produits -->
<section class="liste-produits">
  <h2>Produits existants</h2>
  <?php if (!empty($produits)): ?>
    <table>
      <thead>
        <tr>
          <th>Image</th>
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
          <form method="POST" enctype="multipart/form-data">
            <td>
              <?php if (!empty($p['image'])): ?>
                <img
                  src="<?php echo htmlspecialchars($UPLOAD_URL . $p['image']); ?>"
                  alt="image"
                  style="width:60px;height:60px;object-fit:cover;border-radius:10px;">
              <?php else: ?>
                <div style="width:80px;min-height:40px;border-radius:10px;
                            background:#eef6fb;border:1px dashed rgba(31,122,168,.28);
                            display:flex;align-items:center;justify-content:center;
                            padding:4px;font-size:0.8rem;color:#555;text-align:center;">
                  Aucune image<br>pour ce produit
                </div>
              <?php endif; ?>
              <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
              <label style="display:flex;gap:6px;align-items:center;margin-top:6px;font-size:.85em;color:#666;">
                <input type="checkbox" name="supprimer_image" value="1"> Supprimer l'image
              </label>
            </td>
            <td> <p class="input-label-small"><?php echo htmlspecialchars($p['nom']); ?></p>
              <input type="text" name="nom" value="<?php echo htmlspecialchars($p['nom']); ?>">
            </td>
            <td> <p class="input-label-small"><?php echo htmlspecialchars($p['description']); ?></p>
              <input type="text" name="description" value="<?php echo htmlspecialchars($p['description']); ?>">
            </td>
            <td> <p class="input-label-small"><?php echo htmlspecialchars($p['prix']); ?></p>
              <input type="number" step="0.01" name="prix" value="<?php echo htmlspecialchars($p['prix']); ?>"></td>
            <td> <p class="input-label-small"><?php echo htmlspecialchars($p['categorie']); ?></p>
              <select name="id_categorie" required>
                <?php foreach ($categories_db as $cat): ?>
                  <option value="<?php echo (int)$cat['id_categorie']; ?>" <?php if ((int)($p['id_categorie'] ?? 0) === (int)$cat['id_categorie']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['nom']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td> <p class="input-label-small"><?php echo htmlspecialchars($p['stock']); ?></p>
              <input type="number" name="stock" value="<?php echo (int)($p['stock'] ?? 0); ?>"></td>
            <td>
              <input type="hidden" name="id_produit" value="<?php echo (int)$p['id_produit']; ?>">
              <button type="submit" name="action" value="modifier" class="btn-modifier">Modifier</button>
              <button type="submit" name="action" value="supprimer" class="btn-supprimer" onclick="return confirm('Supprimer ce produit ?');">Supprimer</button>
            </td>
          </form>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>Aucun produit disponible (avec ces filtres).</p>
  <?php endif; ?>
</section>

<section class="bottom-grid" id="bottom-grid">
  <section class="ajouter-produit" id="ajouter-produit">
    <h2>Ajouter un nouveau produit</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="ajouter">
      <label>Nom</label>
      <input type="text" name="nom" required>
      <label>Description</label>
      <input type="text" name="description" required>
      <label>Prix (€)</label>
      <input type="number" step="0.01" name="prix" required>
      <label>Catégorie</label>
      <select name="id_categorie" required>
        <option value="">Sélectionner une catégorie</option>
        <?php foreach ($categories_db as $cat): ?>
          <option value="<?php echo (int)$cat['id_categorie']; ?>">
            <?php echo htmlspecialchars($cat['nom']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <label>Stock</label>
      <input type="number" name="stock" min="0" required>
      <label>Image</label>
      <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
      <button type="submit">Ajouter</button>
    </form>
  </section>

  <section class="ajouter-categorie" id="ajouter-categorie">
    <h2>Ajouter une catégorie</h2>
    <form method="POST">
      <input type="hidden" name="action" value="ajouter_categorie">
      <label>Nom de la catégorie</label>
      <input type="text" name="nom_categorie" required>
      <button type="submit">Ajouter la catégorie</button>
    </form>
    <hr style="margin:18px 0; border:none; border-top:1px solid #eee;">
    <h2>Supprimer une catégorie</h2>
    <form method="POST" onsubmit="return confirm('Supprimer cette catégorie ? (possible seulement si non utilisée)');">
      <input type="hidden" name="action" value="supprimer_categorie">
      <label>Catégorie</label>
      <select name="id_categorie" required>
        <option value="">Sélectionner</option>
        <?php foreach ($categories_db as $cat): ?>
          <option value="<?php echo (int)$cat['id_categorie']; ?>">
            <?php echo htmlspecialchars($cat['nom']); ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn-supprimer-cat">Supprimer la catégorie</button>
    </form>
  </section>
</section>

<?php include "footerAdmin.php"; ?>
