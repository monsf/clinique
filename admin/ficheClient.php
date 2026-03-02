<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../Back-End/pdo.php";

// 1. RÉCUPÉRATION DE L'ID
$id_client = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id_client <= 0) { header("Location: pageListeClient.php"); exit; }

// --- FONCTIONS DE DONNÉES ---
function getClientById(PDO $connexion, int $id) {
  $sql = "SELECT * FROM Utilisateur WHERE id_utilisateur=:id AND role='client'";
  $st = $connexion->prepare($sql);
  $st->bindValue(':id', $id, PDO::PARAM_INT);
  $st->execute();
  return $st->fetch(PDO::FETCH_ASSOC);
}

function updateClient(PDO $connexion, int $id, string $nom, string $prenom, string $email, string $tel) {
  $sql="UPDATE Utilisateur SET nom=:nom, prenom=:prenom, email=:email, telephone=:tel WHERE id_utilisateur=:id AND role='client'";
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
  $sql="UPDATE Animal SET nom=:nom, espece=:espece, race=:race, date_naissance=:dn WHERE id_animal=:id_animal AND id_proprietaire=:id_client";
  $st=$connexion->prepare($sql);
  $st->execute([':nom'=>$nom, ':espece'=>$espece, ':race'=>$race, ':dn'=>$date_naissance, ':id_animal'=>$id_animal, ':id_client'=>$id_client]);
}

function deleteAnimalComplet(PDO $connexion, int $id_animal, int $id_client) {
  $st=$connexion->prepare("SELECT id_animal FROM Animal WHERE id_animal=:a AND id_proprietaire=:c");
  $st->execute([':a'=>$id_animal, ':c'=>$id_client]);
  if (!$st->fetch()) return;
  $connexion->prepare("DELETE FROM Animal_Maladie WHERE id_animal=:id")->execute([':id'=>$id_animal]);
  $connexion->prepare("DELETE FROM Rendez_Vous WHERE id_animal=:id")->execute([':id'=>$id_animal]);
  $connexion->prepare("DELETE FROM Animal WHERE id_animal=:id")->execute([':id'=>$id_animal]);
}

function deleteClientComplet(PDO $connexion, int $id_client) {
  $animaux = getAnimauxClient($connexion, $id_client);
  foreach ($animaux as $a) { deleteAnimalComplet($connexion, (int)$a['id_animal'], $id_client); }
  $st=$connexion->prepare("DELETE FROM Utilisateur WHERE id_utilisateur=:id AND role='client'");
  $st->execute([':id'=>$id_client]);
}

/**
 * MODIFICATION : Jointure ajoutée pour récupérer le nom/prénom du vétérinaire
 */
function getRDVByClient(PDO $connexion, int $id_client) {
  $sql="SELECT rv.*, a.nom AS animal_nom, a.id_animal, 
               u.nom AS vet_nom, u.prenom AS vet_prenom 
        FROM Rendez_Vous rv 
        INNER JOIN Animal a ON a.id_animal = rv.id_animal 
        LEFT JOIN Utilisateur u ON u.id_utilisateur = rv.id_veterinaire
        WHERE a.id_proprietaire = :id_client 
        ORDER BY rv.date_rdv DESC, rv.heure_rdv DESC";
  $st=$connexion->prepare($sql);
  $st->execute([':id_client'=>$id_client]);
  return $st->fetchAll(PDO::FETCH_ASSOC);
}

function h($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
function h5time($v) { return h($v ? substr((string)$v, 0, 5) : ''); }

// --- TRAITEMENT POST ---
$msg=''; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $action = $_POST['action'] ?? '';
  try {
    if ($action==='update_client') {
      updateClient($connexion, $id_client, trim($_POST['nom'] ?? ''), trim($_POST['prenom'] ?? ''), trim($_POST['email'] ?? ''), trim($_POST['telephone'] ?? ''));
      $msg="Profil client mis à jour avec succès.";
    }
    if ($action==='update_animal') {
      updateAnimal($connexion, (int)$_POST['id_animal'], $id_client, trim($_POST['nom_animal'] ?? ''), trim($_POST['espece'] ?? '') ?: null, trim($_POST['race'] ?? '') ?: null, $_POST['date_naissance'] ?: null);
      $msg="Animal mis à jour.";
    }
    if ($action==='delete_animal') {
      deleteAnimalComplet($connexion, (int)$_POST['id_animal'], $id_client);
      $msg="Animal supprimé définitivement.";
    }
    if ($action==='delete_client') {
      deleteClientComplet($connexion, $id_client);
      header("Location: pageListeClient.php?deleted=1"); exit;
    }
  } catch (Exception $e) { $err = $e->getMessage(); }
}

$client = getClientById($connexion, $id_client);
if (!$client) { header("Location: pageListeClient.php"); exit; }
$animaux = getAnimauxClient($connexion, $id_client);
$rdvs = getRDVByClient($connexion, $id_client);

require_once "headerAdmin.php"; 
?>

<link rel="stylesheet" href="<?php echo CSS_ADMIN_URL; ?>ficheClient.css">

<div class="fiche-page">
    <div class="topbar">
        <a class="btn-secondaire" href="pageListeClient.php">← Retour à la liste</a>
        <h1>Fiche client #<?php echo $id_client; ?></h1>
    </div>

    <?php if ($msg) { ?><div class="alert ok"><?php echo h($msg); ?></div><?php } ?>
    <?php if ($err) { ?><div class="alert ko"><?php echo h($err); ?></div><?php } ?>

    <div class="fiche-layout">
        <div class="fiche-col">
            <section class="card">
                <header class="card-header">
                    <h2>Données du client</h2>
                </header>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="update_client">
                        <div class="form-grid">
                            <div class="form-group"><label>Nom</label><input name="nom" value="<?php echo h($client['nom']); ?>"></div>
                            <div class="form-group"><label>Prénom</label><input name="prenom" value="<?php echo h($client['prenom']); ?>"></div>
                            <div class="form-group"><label>Email</label><input type="email" name="email" value="<?php echo h($client['email']); ?>"></div>
                            <div class="form-group"><label>Téléphone</label><input name="telephone" value="<?php echo h($client['telephone']); ?>"></div>
                        </div>
                        <button class="btn-principal btn-full" type="submit">Enregistrer les modifications</button>
                    </form>
                </div>
            </section>

            <section class="card">
                <header class="card-header">
                    <h2>Historique des RDV</h2>
                    <span class="badge"><?php echo count($rdvs); ?></span>
                </header>
                <div class="card-body">
                    <?php if (empty($rdvs)): ?>
                        <p class="muted">Aucun rendez-vous enregistré.</p>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table>
                                <thead><tr><th>Date</th><th>Animal</th><th>Docteur</th><th>Motif</th><th>Statut</th></tr></thead>
                                <tbody>
                                    <?php foreach ($rdvs as $rv): ?>
                                    <tr>
                                        <td><?php echo h(date('d/m/Y', strtotime($rv['date_rdv']))); ?></td>
                                        <td><strong><?php echo h($rv['animal_nom']); ?></strong></td>
                                        <!-- AFFICHAGE DU DOCTEUR -->
                                        <td>
                                            <?php 
                                            echo ($rv['vet_nom']) 
                                                ? "Dr " . h($rv['vet_nom']) . " " . h($rv['vet_prenom']) 
                                                : '<span class="muted">Non assigné</span>'; 
                                            ?>
                                        </td>
                                        <td><?php echo h($rv['motif']); ?></td>
                                        <td><span class="status-pill"><?php echo h($rv['statut']); ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <div class="fiche-col">
            <section class="card">
                <header class="card-header">
                    <h2>Ses Animaux</h2>
                    <span class="badge"><?php echo count($animaux); ?></span>
                </header>
                <p>Cliquer pour modifier les informations d'un animal</p>
                <div class="card-body">
                    <?php if (empty($animaux)) { echo '<p class="muted">Aucun animal enregistré.</p>'; } ?>
                    <?php foreach ($animaux as $a): ?>
                    <details class="animal-item">
                        <summary>
                            <span><?php echo h($a['nom']); ?></span>
                            <small><?php echo h($a['espece']); ?></small>
                        </summary>
                        <form method="POST" class="animal-form">
                            <input type="hidden" name="action" value="update_animal">
                            <input type="hidden" name="id_animal" value="<?php echo $a['id_animal']; ?>">
                            <div class="form-group"><label>Nom</label><input name="nom_animal" value="<?php echo h($a['nom']); ?>"></div>
                            <div class="form-group"><label>Espèce</label><input name="espece" value="<?php echo h($a['espece']); ?>"></div>
                            <div class="form-group"><label>Race</label><input name="race" value="<?php echo h($a['race']); ?>"></div>
                            <div class="form-group"><label>Date de Naissance</label><input type="date" name="date_naissance" value="<?php echo h($a['date_naissance']); ?>"></div>
                            <div class="actions-row">
                                <button class="btn-principal" type="submit">Modifier</button>
                                <button class="btn-supprimer" type="submit" name="action" value="delete_animal" onclick="return confirm('Supprimer cet animal ?');">🗑️</button>
                            </div>
                        </form>
                    </details>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="card danger-box">
                <header class="card-header"><h2>Suppression</h2></header>
                <div class="card-body">
                    <p class="muted">Supprime le client et tous ses dossiers.</p>
                    <form method="POST" onsubmit="return confirm('Supprimer définitivement ce client ?');">
                        <input type="hidden" name="action" value="delete_client">
                        <button class="btn-danger btn-full" type="submit">Supprimer le client</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</div>

<?php include "footerAdmin.php"; ?>
