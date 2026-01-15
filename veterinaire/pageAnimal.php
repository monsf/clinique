<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once "../Back-End/pdo.php";

$id_animal = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_animal <= 0) { header("Location: pagelisteanimeau.php.php"); exit; }

function getAnimalById(PDO $connexion, int $id_animal) {
  $sql="SELECT a.*, u.nom AS proprietaire_nom, u.prenom AS proprietaire_prenom, u.id_utilisateur AS id_client
        FROM Animal a
        INNER JOIN Utilisateur u ON u.id_utilisateur = a.id_proprietaire
        WHERE a.id_animal = :id";
  $st=$connexion->prepare($sql);
  $st->execute([':id'=>$id_animal]);
  return $st->fetch(PDO::FETCH_ASSOC);
}

function getMaladiesAnimal(PDO $connexion, int $id_animal) {
  $sql="SELECT m.*
        FROM Maladie m
        INNER JOIN Animal_Maladie am ON am.id_maladie = m.id_maladie
        WHERE am.id_animal = :id";
  $st=$connexion->prepare($sql);
  $st->execute([':id'=>$id_animal]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
}

function getRDVByAnimalSimple(PDO $connexion, int $id_animal) {
  $sql="SELECT * FROM Rendez_Vous WHERE id_animal=:id ORDER BY date_rdv DESC, heure_rdv DESC";
  $st=$connexion->prepare($sql);
  $st->execute([':id'=>$id_animal]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
}

function updateAnimalSimple(PDO $connexion, int $id_animal, string $nom, ?string $espece, ?string $race, ?string $dn) {
  $sql="UPDATE Animal SET nom=:nom, espece=:espece, race=:race, date_naissance=:dn WHERE id_animal=:id";
  $st=$connexion->prepare($sql);
  $st->execute([':nom'=>$nom, ':espece'=>$espece, ':race'=>$race, ':dn'=>$dn, ':id'=>$id_animal]);
}

$msg=''; $err='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action=$_POST['action'] ?? '';
  try {
    if ($action==='update_animal') {
      updateAnimalSimple(
        $connexion,
        $id_animal,
        trim($_POST['nom_animal'] ?? ''),
        ($_POST['espece'] ?? '') !== '' ? trim($_POST['espece']) : null,
        ($_POST['race'] ?? '') !== '' ? trim($_POST['race']) : null,
        ($_POST['date_naissance'] ?? '') !== '' ? $_POST['date_naissance'] : null
      );
      $msg="Animal mis à jour.";
    }
  } catch (Exception $e) { $err=$e->getMessage(); }
}

$animal = getAnimalById($connexion, $id_animal);
if (!$animal) { header("Location: pagelisteanimeau.php"); exit; }

$maladies = getMaladiesAnimal($connexion, $id_animal);
$rdvs = getRDVByAnimalSimple($connexion, $id_animal);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Fiche animal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{ font-family: Arial, sans-serif; background:#f3f6fb; margin:0; padding:18px; }
    h1{ text-align:center; color:#14557e; margin:15px 0 12px; font-size:1.7rem; font-weight:800; }
    .btn{ border-radius:999px; padding:8px 16px; font-size:0.9rem; font-weight:800; border:none; cursor:pointer; text-decoration:none; display:inline-block; }
    .btn-primary{ background:#167aa8; color:#fff; }
    .btn-secondary{ background:#f1f4fb; color:#333; }
    .card{ background:#fff; border-radius:14px; box-shadow:0 4px 18px rgba(0,0,0,0.07); padding:14px; margin-bottom:12px; }
    .card h2{ margin:0 0 10px; color:#14557e; font-size:1.1rem; }
    .grid{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    label{ display:block; font-size:0.85rem; font-weight:700; color:#555; margin-bottom:4px; }
    input{ width:100%; padding:8px 10px; border-radius:8px; border:1px solid #d0d7e2; font-size:0.95rem; }
    .actions{ grid-column:1/-1; display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap; }
    .alert{ padding:10px 12px; border-radius:10px; margin:0 0 10px; }
    .ok{ background:#e9f8ef; color:#155724; }
    .ko{ background:#ffecec; color:#8a1f11; }
    .tags{ display:flex; flex-wrap:wrap; gap:6px; }
    .tag{ padding:4px 10px; border-radius:999px; background:#ffecec; color:#c0392b; font-weight:800; font-size:0.85rem; }
    table{ width:100%; border-collapse:collapse; font-size:0.92rem; }
    th,td{ padding:10px; border-bottom:1px solid #e6edf7; text-align:left; }
    th{ background:#f5f7fb; }
    .muted{ color:#777; }
    @media (max-width:700px){ .grid{ grid-template-columns:1fr; } }
  </style>
</head>
<body>

<h1>Animal #<?php echo (int)$animal['id_animal']; ?> — <?php echo htmlspecialchars($animal['nom']); ?></h1>

<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
  <a class="btn btn-secondary" href="pageClient.php?id=<?php echo (int)$animal['id_client']; ?>">← Retour client</a>
</div>

<?php if ($msg) { ?><div class="alert ok"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
<?php if ($err) { ?><div class="alert ko"><?php echo htmlspecialchars($err); ?></div><?php } ?>

<div class="card">
  <h2>Infos animal</h2>
  <div class="muted" style="margin-bottom:8px;">
    Propriétaire : <?php echo htmlspecialchars($animal['proprietaire_nom'].' '.$animal['proprietaire_prenom']); ?>
  </div>

  <form method="POST" class="grid">
    <input type="hidden" name="action" value="update_animal">

    <div>
      <label>Nom</label>
      <input name="nom_animal" value="<?php echo htmlspecialchars($animal['nom']); ?>" required>
    </div>
    <div>
      <label>Espèce</label>
      <input name="espece" value="<?php echo htmlspecialchars($animal['espece'] ?? ''); ?>">
    </div>
    <div>
      <label>Race</label>
      <input name="race" value="<?php echo htmlspecialchars($animal['race'] ?? ''); ?>">
    </div>
    <div>
      <label>Date de naissance</label>
      <input type="date" name="date_naissance" value="<?php echo htmlspecialchars($animal['date_naissance'] ?? ''); ?>">
    </div>

    <div class="actions">
      <button class="btn btn-primary" type="submit">Enregistrer</button>
    </div>
  </form>
</div>

<div class="card">
  <h2>Problèmes de santé</h2>
  <?php if (count($maladies)===0) { ?>
    <div class="muted">Aucune maladie.</div>
  <?php } else { ?>
    <div class="tags">
      <?php foreach ($maladies as $m) { ?>
        <span class="tag"><?php echo htmlspecialchars($m['nom_maladie']); ?></span>
      <?php } ?>
    </div>
  <?php } ?>
</div>

<div class="card">
  <h2>Historique RDV</h2>
  <?php if (count($rdvs)===0) { ?>
    <div class="muted">Aucun rendez-vous.</div>
  <?php } else { ?>
    <div style="overflow:auto; border-radius:12px; border:1px solid #e6edf7;">
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Heure</th>
            <th>Motif</th>
            <th>Statut</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rdvs as $rv) { ?>
            <tr>
              <td><?php echo $rv['date_rdv'] ? date('d/m/Y', strtotime($rv['date_rdv'])) : '—'; ?></td>
              <td><?php echo htmlspecialchars(substr($rv['heure_rdv'] ?? '', 0, 5)); ?></td>
              <td><?php echo htmlspecialchars($rv['motif'] ?? ''); ?></td>
              <td><?php echo htmlspecialchars($rv['statut'] ?? ''); ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  <?php } ?>
</div>

</body>
</html>
