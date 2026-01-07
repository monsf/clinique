<?php
require_once "headerAdmin.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

$UPLOAD_DIR = __DIR__ . "/../uploads/produits/";  // chemin disque
$UPLOAD_URL = "../uploads/produits/";             // chemin pour afficher

if (!is_dir($UPLOAD_DIR)) {
    mkdir($UPLOAD_DIR, 0775, true);
}

/* Messages */
$message_success = "";
$message_error = "";


$categories_db = getAllCategories($connexion);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {


    $uploadImage = function(string $fieldName) use ($UPLOAD_DIR) : ?string {
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = $_FILES[$fieldName]['tmp_name'];
        $original = basename($_FILES[$fieldName]['name']);

        // extension
        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed, true)) {
            return null;
        }

        // nom unique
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
        $newImageName = $uploadImage('image'); // peut être null si pas d’upload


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
            // si on a remplacé ou supprimé on supprimer ancien fichier
            if (($supprimer_image || $newImageName !== null) && !empty($oldImage)) {
                $oldPath = $UPLOAD_DIR . $oldImage;
                if (is_file($oldPath)) @unlink($oldPath);
            }
            $message_success = "Produit modifié.";
        } else {
            // si l’update a échoué et qu’on avait upload une nouvelle image on peut nettoyer
            if ($newImageName !== null) {
                $newPath = $UPLOAD_DIR . $newImageName;
                if (is_file($newPath)) @unlink($newPath);
            }
            $message_error = "Erreur lors de la modification du produit.";
        }
    }


    elseif ($_POST['action'] === 'supprimer') {
        $id = (int)($_POST['id_produit'] ?? 0);

        // récupérer l’image avant suppression, pour supprimer le fichier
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
}


$categories_db = getAllCategories($connexion);
$produits = getAllProduits($connexion);
?>

<link rel="stylesheet" href="cssAdmin/pageGererBoutique.css">

<h1>Gérer la Boutique</h1>

<?php if (!empty($message_success)): ?>
  <div class="message-success"><?php echo htmlspecialchars($message_success); ?></div>
<?php endif; ?>

<?php if (!empty($message_error)): ?>
  <div class="message-error"><?php echo htmlspecialchars($message_error); ?></div>
<?php endif; ?>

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
                <img src="<?php echo htmlspecialchars($UPLOAD_URL . $p['image']); ?>" alt="image" style="width:60px;height:60px;object-fit:cover;border-radius:10px;">
              <?php else: ?>
                <div style="width:60px;height:60px;border-radius:10px;background:#eef6fb;border:1px dashed rgba(31,122,168,.28);"></div>
              <?php endif; ?>

              <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
              <label style="display:flex;gap:6px;align-items:center;margin-top:6px;font-size:.85em;color:#666;">
                <input type="checkbox" name="supprimer_image" value="1">
                Supprimer l'image
              </label>
            </td>

            <td><input type="text" name="nom" value="<?php echo htmlspecialchars($p['nom']); ?>"></td>
            <td><input type="text" name="description" value="<?php echo htmlspecialchars($p['description']); ?>"></td>
            <td><input type="number" step="0.01" name="prix" value="<?php echo htmlspecialchars($p['prix']); ?>"></td>

            <td>
              <select name="id_categorie" required>
                <?php foreach ($categories_db as $cat): ?>
                  <option value="<?php echo (int)$cat['id_categorie']; ?>"
                    <?php if ((int)($p['id_categorie'] ?? 0) === (int)$cat['id_categorie']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($cat['nom']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>

            <td><input type="number" name="stock" value="<?php echo (int)($p['stock'] ?? 0); ?>"></td>

            <td>
              <input type="hidden" name="id_produit" value="<?php echo (int)$p['id_produit']; ?>">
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
      <option value="">-- Sélectionner une catégorie --</option>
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

<?php include "footerAdmin.php"; ?>
