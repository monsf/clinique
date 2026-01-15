<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once "../Back-End/pdo.php";

$id_client = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_client <= 0) { header("Location: pageListeClients.php"); exit; }

function getClientById(PDO $connexion, int $id) {
  $sql = "SELECT * FROM Utilisateur WHERE id_utilisateur=:id AND role='client'";
  $st = $connexion->prepare($sql);
  $st->bindValue(':id', $id, PDO::PARAM_INT);
  $st->execute();
  return $st->fetch(PDO::FETCH_ASSOC);
}

function updateClient(PDO $connexion, int $id, string $nom, string $prenom, string $email, string $tel) {
  $sql="UPDATE Utilisateur
        SET nom=:nom, prenom=:prenom, email=:email, telephone=:tel
        WHERE id_utilisateur=:id AND role='client'";
  $st=$connexion->prepare($sql);
  $st->execute([':nom'=>$nom,':prenom'=>$prenom,':email'=>$email,':tel'=>$tel,':id'=>$id]);
}

function getAnimauxClient(PDO $connexion, int $id_client) {
  $sql="SELECT * FROM Animal WHERE id_proprietaire=:id ORDER BY nom ASC";
  $st=$connexion->prepare($sql);
  $st->bindValue(':id',$id_client,PDO::PARAM_INT);
  $st->execute();
  return $st->fetchAll(PDO::FETCH_ASSOC);
}

function updateAnimal(PDO $connexion, int $id_animal, int $id_client, string $nom, ?string $espece, ?string $race, ?string $date_naissance) {
  $sql="UPDATE Animal
        SET nom=:nom, espece=:espece, race=:race, date_naissance=:dn
        WHERE id_animal=:id_animal AND id_proprietaire=:id_client";
  $st=$connexion->prepare($sql);
  $st->execute([
    ':nom'=>$nom,
    ':espece'=>$espece,
    ':race'=>$race,
    ':dn'=>$date_naissance,
    ':id_animal'=>$id_animal,
    ':id_client'=>$id_client
  ]);
}

function deleteAnimalComplet(PDO $connexion, int $id_animal, int $id_client) {
  $st=$connexion->prepare("SELECT id_animal FROM Animal WHERE id_animal=:a AND id_proprietaire=:c");
  $st->execute([':a'=>$id_animal, ':c'=>$id_client]);
  if (!$st->fetch()) return;

  $st=$connexion->prepare("DELETE FROM Animal_Maladie WHERE id_animal=:id");
  $st->execute([':id'=>$id_animal]);

  $st=$connexion->prepare("DELETE FROM Rendez_Vous WHERE id_animal=:id");
  $st->execute([':id'=>$id_animal]);

  $st=$connexion->prepare("DELETE FROM Animal WHERE id_animal=:id");
  $st->execute([':id'=>$id_animal]);
}

function deleteClientComplet(PDO $connexion, int $id_client) {
  $animaux = getAnimauxClient($connexion, $id_client);
  foreach ($animaux as $a) {
    deleteAnimalComplet($connexion, (int)$a['id_animal'], $id_client);
  }
  $st=$connexion->prepare("DELETE FROM Utilisateur WHERE id_utilisateur=:id AND role='client'");
  $st->execute([':id'=>$id_client]);
}

function getRDVByClient(PDO $connexion, int $id_client) {
  $sql="SELECT rv.*, a.nom AS animal_nom, a.id_animal
        FROM Rendez_Vous rv
        INNER JOIN Animal a ON a.id_animal = rv.id_animal
        WHERE a.id_proprietaire = :id_client
        ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
  $st=$connexion->prepare($sql);
  $st->execute([':id_client'=>$id_client]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
}

// Helpers anti NULL pour PHP 8.1+
function h($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function h5time($v) { return h($v ? substr((string)$v, 0, 5) : ''); }

$msg=''; $err='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action = $_POST['action'] ?? '';
  try {
    if ($action==='update_client') {
      updateClient(
        $connexion,
        $id_client,
        trim($_POST['nom'] ?? ''),
        trim($_POST['prenom'] ?? ''),
        trim($_POST['email'] ?? ''),
        trim($_POST['telephone'] ?? '')
      );
      $msg="Client modifié.";
    }

    if ($action==='update_animal') {
      $id_animal=(int)($_POST['id_animal'] ?? 0);
      updateAnimal(
        $connexion,
        $id_animal,
        $id_client,
        trim($_POST['nom_animal'] ?? ''),
        ($_POST['espece'] ?? '') !== '' ? trim($_POST['espece']) : null,
        ($_POST['race'] ?? '') !== '' ? trim($_POST['race']) : null,
        ($_POST['date_naissance'] ?? '') !== '' ? $_POST['date_naissance'] : null
      );
      $msg="Animal modifié.";
    }

    if ($action==='delete_animal') {
      $id_animal=(int)($_POST['id_animal'] ?? 0);
      deleteAnimalComplet($connexion, $id_animal, $id_client);
      $msg="Animal supprimé.";
    }

    if ($action==='delete_client') {
      deleteClientComplet($connexion, $id_client);
      header("Location: pageListeClients.php?deleted=1");
      exit;
    }
  } catch (Exception $e) {
    $err = $e->getMessage();
  }
}

$client = getClientById($connexion, $id_client);
if (!$client) { header("Location: pageListeClients.php"); exit; }

$animaux = getAnimauxClient($connexion, $id_client);
$rdvs = getRDVByClient($connexion, $id_client);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Fiche client</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root{
      --bleu:#167aa8;
      --bleu2:#14557e;
      --fond:#f3f6fb;
      --texte:#1f2d3d;
      --muted:#6b7280;
      --bord:#e6edf7;
      --card:#ffffff;
      --danger:#c0392b;
      --shadow:0 4px 18px rgba(0,0,0,0.07);
      --radius:14px;
    }

    *{ box-sizing:border-box; }
    body{
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:var(--fond);
      margin:0;
      padding:18px;
      color:var(--texte);
    }

    .page{
      max-width:1100px;
      margin:0 auto;
    }

    .topbar{
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      margin:6px 0 14px;
    }

    h1{
      margin:0;
      text-align:center;
      color:var(--bleu2);
      font-size:1.8rem;
      font-weight:800;
      letter-spacing:0.2px;
    }

    .btn{
      border-radius:999px;
      padding:9px 16px;
      font-size:0.95rem;
      font-weight:800;
      border:0;
      cursor:pointer;
      text-decoration:none;
      display:inline-flex;
      align-items:center;
      gap:8px;
      line-height:1;
      white-space:nowrap;
    }
    .btn-primary{ background:var(--bleu); color:#fff; }
    .btn-secondary{ background:#f1f4fb; color:#334155; border:1px solid #dde6f3; }
    .btn-danger{ background:var(--danger); color:#fff; }

    .grid-2{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:14px;
    }

    .card{
      background:var(--card);
      border-radius:var(--radius);
      box-shadow:var(--shadow);
      overflow:hidden;
      margin-bottom:14px;
      border:1px solid rgba(20,85,126,0.08);
    }

    .card-header{
      padding:14px 16px;
      background:linear-gradient(135deg, var(--bleu), var(--bleu2));
      color:#fff;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
    }

    .card-header h2{
      margin:0;
      font-size:1.05rem;
      font-weight:800;
    }

    .badge{
      padding:4px 10px;
      border-radius:999px;
      border:1px solid rgba(255,255,255,0.75);
      font-weight:800;
      font-size:0.8rem;
      white-space:nowrap;
    }

    .card-body{
      padding:14px 16px;
    }

    label{
      display:block;
      font-size:0.85rem;
      font-weight:800;
      color:#475569;
      margin-bottom:6px;
    }

    input{
      width:100%;
      padding:10px 12px;
      border-radius:10px;
      border:1px solid #d7e1ef;
      background:#fff;
      font-size:0.95rem;
      outline:none;
    }
    input:focus{
      border-color:rgba(22,122,168,0.7);
      box-shadow:0 0 0 3px rgba(22,122,168,0.12);
    }

    .actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      flex-wrap:wrap;
      margin-top:10px;
    }

    .muted{ color:var(--muted); }

    .alert{
      border-radius:12px;
      padding:12px 14px;
      margin:0 0 12px;
      box-shadow:var(--shadow);
      border:1px solid rgba(0,0,0,0.04);
    }
    .alert.ok{ background:#e9f8ef; color:#155724; }
    .alert.ko{ background:#ffecec; color:#8a1f11; }

    /* Animaux */
    details.animal{
      border:1px solid var(--bord);
      border-radius:12px;
      background:#fbfcff;
      padding:10px 12px;
      margin-bottom:12px;
    }
    details.animal summary{
      cursor:pointer;
      list-style:none;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:12px;
      font-weight:900;
      color:var(--bleu2);
    }
    details.animal summary::-webkit-details-marker{ display:none; }

    .animal-top{
      display:flex;
      flex-direction:column;
      gap:2px;
    }
    .animal-sub{
      font-weight:700;
      font-size:0.9rem;
      color:var(--muted);
    }

    .pill-row{
      display:flex;
      justify-content:flex-end;
      margin:10px 0 4px;
    }

    /* Table RDV */
    .table-wrap{
      overflow:auto;
      border:1px solid var(--bord);
      border-radius:12px;
      background:#fff;
    }
    table{
      width:100%;
      border-collapse:collapse;
      font-size:0.92rem;
      min-width:720px;
    }
    th, td{
      padding:12px 12px;
      border-bottom:1px solid var(--bord);
      text-align:left;
      vertical-align:top;
    }
    th{
      background:#f5f7fb;
      color:#334155;
      font-weight:900;
    }
    tr:hover td{ background:#fbfdff; }

    .danger-zone{
      display:flex;
      justify-content:flex-end;
    }

    @media (max-width: 900px){
      .grid-2{ grid-template-columns:1fr; }
      table{ min-width:600px; }
    }
  </style>
</head>

<body>
<div class="page">

  <h1>Fiche client #<?php echo (int)($client['id_utilisateur'] ?? $id_client); ?></h1>

  <div class="topbar">
    <a class="btn btn-secondary" href="pageListeClients.php">← Retour</a>
    <div class="muted"><?php echo h(($client['email'] ?? '')); ?></div>
  </div>

  <?php if ($msg) { ?><div class="alert ok"><?php echo h($msg); ?></div><?php } ?>
  <?php if ($err) { ?><div class="alert ko"><?php echo h($err); ?></div><?php } ?>

  <!-- Infos client -->
  <section class="card">
    <div class="card-header">
      <h2>Infos client</h2>
      <span class="badge">#<?php echo (int)($client['id_utilisateur'] ?? $id_client); ?></span>
    </div>

    <div class="card-body">
      <form method="POST">
        <input type="hidden" name="action" value="update_client">

        <div class="grid-2">
          <div>
            <label>Nom</label>
            <input name="nom" value="<?php echo h($client['nom'] ?? ''); ?>">
          </div>
          <div>
            <label>Prénom</label>
            <input name="prenom" value="<?php echo h($client['prenom'] ?? ''); ?>">
          </div>
          <div>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo h($client['email'] ?? ''); ?>">
          </div>
          <div>
            <label>Téléphone</label>
            <input name="telephone" value="<?php echo h($client['telephone'] ?? ''); ?>">
          </div>
        </div>

        <div class="actions">
          <button class="btn btn-primary" type="submit">Enregistrer</button>
        </div>
      </form>
    </div>
  </section>

  <!-- Animaux -->
  <section class="card">
    <div class="card-header">
      <h2>Animaux</h2>
      <span class="badge"><?php echo count($animaux); ?></span>
    </div>

    <div class="card-body">
      <?php if (count($animaux)===0) { ?>
        <div class="muted">Aucun animal.</div>
      <?php } ?>

      <?php foreach ($animaux as $a) { ?>
        <details class="animal">
          <summary>
            <div class="animal-top">
              <div><?php echo h($a['nom'] ?? ''); ?></div>
              <div class="animal-sub"><?php echo h($a['espece'] ?? ''); ?><?php if(($a['race'] ?? '')!==''){ ?> • <?php echo h($a['race']); ?><?php } ?></div>
            </div>
            <div class="muted">#<?php echo (int)($a['id_animal'] ?? 0); ?></div>
          </summary>

          <div class="pill-row">
            <a class="btn btn-secondary" href="pageAnimal.php?id=<?php echo (int)($a['id_animal'] ?? 0); ?>">Voir fiche animal</a>
          </div>

          <form method="POST">
            <input type="hidden" name="action" value="update_animal">
            <input type="hidden" name="id_animal" value="<?php echo (int)($a['id_animal'] ?? 0); ?>">

            <div class="grid-2">
              <div>
                <label>Nom</label>
                <input name="nom_animal" value="<?php echo h($a['nom'] ?? ''); ?>">
              </div>
              <div>
                <label>Espèce</label>
                <input name="espece" value="<?php echo h($a['espece'] ?? ''); ?>">
              </div>
              <div>
                <label>Race</label>
                <input name="race" value="<?php echo h($a['race'] ?? ''); ?>">
              </div>
              <div>
                <label>Date de naissance</label>
                <input type="date" name="date_naissance" value="<?php echo h($a['date_naissance'] ?? ''); ?>">
              </div>
            </div>

            <div class="actions">
              <button class="btn btn-primary" type="submit">Modifier animal</button>
            </div>
          </form>

          <form method="POST" onsubmit="return confirm('Supprimer cet animal (RDV + maladies inclus) ?');">
            <input type="hidden" name="action" value="delete_animal">
            <input type="hidden" name="id_animal" value="<?php echo (int)($a['id_animal'] ?? 0); ?>">
            <button class="btn btn-danger" type="submit">Supprimer l’animal</button>
          </form>
        </details>
      <?php } ?>
    </div>
  </section>

  <!-- RDV -->
  <section class="card">
    <div class="card-header">
      <h2>Historique des RDV (tous animaux)</h2>
      <span class="badge"><?php echo count($rdvs); ?></span>
    </div>

    <div class="card-body">
      <?php if (count($rdvs)===0) { ?>
        <div class="muted">Aucun rendez-vous.</div>
      <?php } else { ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Date</th>
                <th>Heure</th>
                <th>Animal</th>
                <th>Motif</th>
                <th>Statut</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rdvs as $rv) { ?>
                <tr>
                  <td><?php echo ($rv['date_rdv'] ?? null) ? h(date('d/m/Y', strtotime((string)$rv['date_rdv']))) : '—'; ?></td>
                  <td><?php echo h5time($rv['heure_rdv'] ?? ''); ?></td>
                  <td>
                    <a href="pageAnimal.php?id=<?php echo (int)($rv['id_animal'] ?? 0); ?>">
                      <?php echo h($rv['animal_nom'] ?? ''); ?>
                    </a>
                    <span class="muted">(#<?php echo (int)($rv['id_animal'] ?? 0); ?>)</span>
                  </td>
                  <td><?php echo h($rv['motif'] ?? ''); ?></td>
                  <td><?php echo h($rv['statut'] ?? ''); ?></td>
                </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      <?php } ?>
    </div>
  </section>

  <!-- Suppression -->
  <section class="card">
    <div class="card-header">
      <h2>Suppression</h2>
      <span class="badge">⚠️</span>
    </div>

    <div class="card-body">
      <div class="muted" style="margin-bottom:10px;">
        Supprime le client + ses animaux + RDV + maladies.
      </div>

      <div class="danger-zone">
        <form method="POST" onsubmit="return confirm('Supprimer le client + tous ses animaux + RDV + maladies ?');">
          <input type="hidden" name="action" value="delete_client">
          <button class="btn btn-danger" type="submit">Supprimer définitivement</button>
        </form>
      </div>
    </div>
  </section>

</div>
</body>
</html>
