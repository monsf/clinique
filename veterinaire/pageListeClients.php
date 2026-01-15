<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

require_once "../Back-End/pdo.php";

$recherche = isset($_GET['q']) ? trim($_GET['q']) : '';
$filtre_espece = $_GET['espece'] ?? 'tous';
$tri = $_GET['tri'] ?? 'nom_asc';

function getEspeces(PDO $connexion) {
    $sql = "SELECT DISTINCT espece
            FROM Animal
            WHERE espece IS NOT NULL AND espece <> ''
            ORDER BY espece ASC";
    $st = $connexion->prepare($sql);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

function rechercherClientsAvecAnimaux(PDO $connexion, string $recherche, string $espece, string $tri) {
    $sql = "
        SELECT
            u.id_utilisateur,
            u.nom,
            u.prenom,
            u.email,
            u.telephone,
            COUNT(a.id_animal) AS nb_animaux,
            GROUP_CONCAT(
                DISTINCT CONCAT(a.nom, ' (', COALESCE(NULLIF(a.espece,''),'?'), ')')
                ORDER BY a.nom ASC
                SEPARATOR ' • '
            ) AS animaux_affichage
        FROM Utilisateur u
        LEFT JOIN Animal a
            ON a.id_proprietaire = u.id_utilisateur
            AND (:espece = 'tous' OR a.espece = :espece)
        WHERE u.role = 'client'
    ";

    $params = [ ':espece' => $espece ];

    if ($recherche !== '') {
        $sql .= " AND (
            u.nom LIKE :rech
            OR u.prenom LIKE :rech
            OR CONCAT(u.nom,' ',u.prenom) LIKE :rech
            OR u.email LIKE :rech
            OR a.nom LIKE :rech
        )";
        $params[':rech'] = '%'.$recherche.'%';
    }

    $sql .= " GROUP BY u.id_utilisateur ";

    switch ($tri) {
        case 'nb_animaux_desc':
            $sql .= " ORDER BY nb_animaux DESC, u.nom ASC, u.prenom ASC";
            break;
        case 'nom_desc':
            $sql .= " ORDER BY u.nom DESC, u.prenom DESC";
            break;
        default:
            $sql .= " ORDER BY u.nom ASC, u.prenom ASC";
            break;
    }

    $st = $connexion->prepare($sql);
    foreach ($params as $k => $v) $st->bindValue($k, $v);
    $st->execute();
    return $st->fetchAll(PDO::FETCH_ASSOC);
}

$especes = getEspeces($connexion);
$clients = rechercherClientsAvecAnimaux($connexion, $recherche, $filtre_espece, $tri);

require_once "headerVeterinaire.php";

function h($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Liste des clients</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    /* On laisse ton header global tranquille, on ne fait pas de reset agressif */
    html, body { margin:0; padding:0; } /* utile pour coller la navbar en haut [web:249] */

    /* ===== Styles SCOPÉS à cette page uniquement ===== */
    .page-clients{
      padding: 18px;
      background: #E8F2FA; /* même fond que ton thème */
      min-height: calc(100vh - 70px);
      font-family: 'Montserrat', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
      color:#222;
    }

    .page-clients h1{
      text-align:center;
      color:#145A86;
      margin: 10px 0 18px;
      font-size: 2.0rem;
      font-weight: 800;
    }

    .page-clients .filtre-bar{
      background:#fff;
      border-radius:16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      padding: 18px 20px 14px;
      margin: 0 auto 18px;
      max-width: 1400px;
    }

    .page-clients .filtre-form{ display:flex; flex-direction:column; gap:12px; }

    .page-clients .filtre-ligne{
      display:grid;
      grid-template-columns:minmax(0,2fr) minmax(0,1fr) minmax(0,1fr);
      gap:12px;
      align-items:end;
    }

    .page-clients .filtre-champ label{
      display:block;
      font-size:0.9rem;
      font-weight:700;
      color:#334155;
      margin-bottom:6px;
    }

    .page-clients .champ-icone{ position:relative; }
    .page-clients .champ-icone span{
      position:absolute;
      left:12px;
      top:50%;
      transform:translateY(-50%);
      opacity:0.7;
    }

    .page-clients .filtre-champ input,
    .page-clients .filtre-champ select{
      width:100%;
      padding: 11px 12px;
      border-radius: 12px;
      border: 1px solid #d8e3ee;
      font-size: 0.98rem;
      outline:none;
      background:#fff;
    }
    .page-clients .champ-icone input{ padding-left:38px; }

    .page-clients .filtre-champ input:focus,
    .page-clients .filtre-champ select:focus{
      border-color: rgba(20,90,134,0.55);
      box-shadow: 0 0 0 4px rgba(20,90,134,0.12);
    }

    .page-clients .filtre-actions{
      display:flex;
      justify-content:flex-end;
      gap:10px;
      flex-wrap:wrap;
    }

    .page-clients .btn-principal,
    .page-clients .btn-secondaire{
      border-radius:999px;
      padding: 10px 20px;
      font-size: 0.98rem;
      font-weight: 800;
      border:none;
      cursor:pointer;
      text-decoration:none;
      display:inline-block;
    }

    .page-clients .btn-principal{
      background:#145A86;
      color:#fff;
      box-shadow: 0 10px 20px rgba(20,90,134,0.18);
    }

    .page-clients .btn-secondaire{
      background:#f1f4fb;
      color:#334155;
      border:1px solid #dde6f3;
    }

    .page-clients .liste{
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(290px, 1fr));
      gap:18px;
      max-width: 1400px;
      margin: 0 auto;
    }

    .page-clients .carte{
      display:flex;
      flex-direction:column;
      background:#fff;
      border-radius:16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
      overflow:hidden;
      text-decoration:none;
      color:inherit;
      transition: transform .12s ease, box-shadow .12s ease;
    }
    .page-clients .carte:hover{
      transform: translateY(-2px);
      box-shadow: 0 16px 35px rgba(0,0,0,0.12);
    }

    .page-clients .carte header{
      padding:14px 16px;
      background: linear-gradient(135deg, #145A86 0%, #0A3D62 100%);
      color:#fff;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:10px;
    }

    .page-clients .carte h2{
      font-size:1.12rem;
      margin:0;
      font-weight:800;
      letter-spacing:0.2px;
    }

    .page-clients .sub{
      margin:3px 0 0;
      font-size:0.92rem;
      opacity:0.9;
      word-break:break-word;
    }

    .page-clients .badge{
      padding:4px 10px;
      border-radius:999px;
      border:1px solid rgba(255,255,255,0.75);
      font-size:0.8rem;
      font-weight:900;
      white-space:nowrap;
    }

    .page-clients .body{ padding:12px 16px; font-size:0.95rem; }

    .page-clients .animaux{
      margin-top:10px;
      padding:10px 12px;
      background:#f5f7fb;
      border-radius:12px;
      border:1px solid #e6edf7;
    }
    .page-clients .animaux .titre{
      font-weight:900;
      color:#145A86;
      margin-bottom:6px;
      display:flex;
      justify-content:space-between;
      gap:10px;
    }
    .page-clients .muted{ color:#667085; }

    .page-clients .foot{
      padding:10px 16px;
      background:#f5f7fb;
      display:flex;
      justify-content:flex-end;
      border-top:1px solid #e6edf7;
    }

    .page-clients .mini{
      background:#145A86;
      color:#fff;
      padding:7px 14px;
      border-radius:999px;
      font-size:0.9rem;
      font-weight:900;
    }

    .page-clients .empty{
      grid-column:1 / -1;
      text-align:center;
      padding:40px 10px;
      color:#667085;
      background:#fff;
      border-radius:16px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    @media (max-width:900px){
      .page-clients .filtre-ligne{ grid-template-columns:1fr 1fr; }
    }
    @media (max-width:600px){
      .page-clients{ padding:12px; }
      .page-clients .filtre-ligne{ grid-template-columns:1fr; }
    }
  </style>
</head>

<body>
  <div class="page-clients">

    <h1>Liste des clients</h1>

    <section class="filtre-bar">
      <form method="GET" class="filtre-form">
        <div class="filtre-ligne">
          <div class="filtre-champ">
            <label>Recherche (client ou animal)</label>
            <div class="champ-icone">
              <span>🔍</span>
              <input type="text" name="q" placeholder="Nom client, email, nom animal..." value="<?php echo h($recherche); ?>">
            </div>
          </div>

          <div class="filtre-champ">
            <label>Espèce</label>
            <select name="espece">
              <option value="tous" <?php if($filtre_espece==='tous') echo 'selected'; ?>>Toutes</option>
              <?php foreach ($especes as $e) { ?>
                <option value="<?php echo h($e['espece']); ?>" <?php if($filtre_espece===$e['espece']) echo 'selected'; ?>>
                  <?php echo h($e['espece']); ?>
                </option>
              <?php } ?>
            </select>
          </div>

          <div class="filtre-champ">
            <label>Trier</label>
            <select name="tri">
              <option value="nom_asc" <?php if($tri==='nom_asc') echo 'selected'; ?>>Nom A→Z</option>
              <option value="nom_desc" <?php if($tri==='nom_desc') echo 'selected'; ?>>Nom Z→A</option>
              <option value="nb_animaux_desc" <?php if($tri==='nb_animaux_desc') echo 'selected'; ?>>Nb animaux (↓)</option>
            </select>
          </div>
        </div>

        <div class="filtre-actions">
          <button class="btn-principal" type="submit">Appliquer</button>
          <a class="btn-secondaire" href="pagelisteanimeau.php">Réinitialiser</a>
        </div>
      </form>
    </section>

    <section class="liste">
    <?php if (count($clients) === 0) { ?>
      <div class="empty">Aucun client trouvé.</div>
    <?php } else { ?>
      <?php foreach ($clients as $c) { ?>
        <a class="carte" href="pageClient.php?id=<?php echo (int)$c['id_utilisateur']; ?>">
          <header>
            <div>
              <h2><?php echo h(($c['nom'] ?? '').' '.($c['prenom'] ?? '')); ?></h2>
              <p class="sub"><?php echo h($c['email'] ?? ''); ?></p>
            </div>
            <span class="badge">#<?php echo (int)$c['id_utilisateur']; ?></span>
          </header>

          <div class="body">
            <div><strong>Téléphone :</strong> <?php echo h($c['telephone'] ?? 'Non renseigné'); ?></div>

            <div class="animaux">
              <div class="titre">
                <span>Animaux</span>
                <span class="muted">(<?php echo (int)($c['nb_animaux'] ?? 0); ?>)</span>
              </div>

              <?php if ((int)($c['nb_animaux'] ?? 0) === 0) { ?>
                <div class="muted">Aucun animal.</div>
              <?php } else { ?>
                <div><?php echo h($c['animaux_affichage'] ?? ''); ?></div>
              <?php } ?>
            </div>
          </div>

          <div class="foot"><span class="mini">Ouvrir</span></div>
        </a>
      <?php } ?>
    <?php } ?>
    </section>

  </div>
</body>
</html>
