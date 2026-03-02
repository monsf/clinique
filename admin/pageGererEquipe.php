<?php
require_once __DIR__ . '/../config.php';
require_once "headerAdmin.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";

if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ' . COMMUN_URL . 'index.php');
    exit();
}

$messageSucces = "";
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'statut_ok':
            $messageSucces = "Le statut du vétérinaire a été mis à jour.";
            break;
        case 'spec_ok':
            $messageSucces = "La spécialisation a été enregistrée avec succès.";
            break;
        case 'vet_ajoute':
            $messageSucces = "Le nouveau vétérinaire a été ajouté à l'équipe.";
            break;
        case 'vet_retire':
            $messageSucces = "Le vétérinaire a été retiré, ses RDV gérés et ses animaux réattribués.";
            break;
    }

    // Supprime le paramètre 'msg' de l'URL pour éviter que le message reste
    $urlSansMsg = strtok($_SERVER["REQUEST_URI"], '?');
    header("Location: $urlSansMsg");
    exit();
}
$erreurAjout = "";
$erreurAction = "";

// 1. Ajouter un véto
if (isset($_POST['btnAjouterVet'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tel = trim($_POST['tel'] ?? '');

    if ($nom && $prenom && $email && $tel) {
        $doublon = verifierDoublonUtilisateur($connexion, $email, $tel);
        if (!empty($doublon)) {
            $erreurAjout = ($doublon['email'] === $email) ? "Cet email est déjà utilisé." : "Ce numéro de téléphone est déjà utilisé.";
        } else {
            $ok = ajouterVeterinaire($connexion, $nom, $prenom, $email, $tel, 'veterinaire123');
            if ($ok) {
                header("Location: pageGererEquipe.php?msg=vet_ajoute");
                exit();
            }
        }
    } else {
        $erreurAjout = "Veuillez remplir tous les champs.";
    }
}

// 2. Gérer le statut (Retirer ou Réintégrer)
if (isset($_POST['btnActionStatut'])) {
    $idVet = (int)$_POST['id_vet'];
    $nouveauRole = $_POST['btnActionStatut']; 

    if ($nouveauRole === 'ancien_veterinaire') {
        // C'EST ICI QU'ON APPELLE TA FONCTION POUR RETIRER
        if (supprimerVeterinaire($connexion, $idVet)) {
            header("Location: pageGererEquipe.php?msg=vet_retire");
            exit();
        } else {
            $erreurAction = "Erreur lors du retrait du vétérinaire.";
        }
    } else {
        // Pour réintégrer, on fait juste un UPDATE classique
        $stmt = $connexion->prepare("UPDATE Utilisateur SET role = :role WHERE id_utilisateur = :id");
        $stmt->execute([':role' => $nouveauRole, ':id' => $idVet]);
        header("Location: pageGererEquipe.php?msg=statut_ok");
        exit();
    }
}

// 3. Spécialisation
if (isset($_POST['btnSpecialisation'])) {
    CreeOuMajSpecialisation($connexion, (int)$_POST['btnSpecialisation'], trim($_POST['specialisation'] ?? ''));
    header("Location: pageGererEquipe.php?msg=spec_ok");
    exit();
}

// 4. Filtre et recherche
$rech = isset($_GET['search']) ? trim($_GET['search']) : '';
$statutFiltre = isset($_GET['statut']) ? $_GET['statut'] : 'tous';

$query = "SELECT * FROM Utilisateur WHERE (role = 'veterinaire' OR role = 'ancien_veterinaire')";
$params = [];
if (!empty($rech)) {
    $query .= " AND (nom LIKE :rech OR prenom LIKE :rech OR email LIKE :rech)";
    $params[':rech'] = "%$rech%";
}
if ($statutFiltre !== 'tous') {
    $query .= " AND role = :role";
    $params[':role'] = $statutFiltre;
}

$stmt = $connexion->prepare($query);
$stmt->execute($params);
$veterinaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

$actifs = array_filter($veterinaires, function($v) { return $v['role'] === 'veterinaire'; });
$anciens = array_filter($veterinaires, function($v) { return $v['role'] === 'ancien_veterinaire'; });
?>

<link rel="stylesheet" href="<?php echo CSS_ADMIN_URL; ?>pageGererEquipe.css">

<main class="gerer-equipe">
    <h1>Gestion de l'équipe</h1>

    <?php if ($messageSucces): ?>
        <p style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #c3e6cb;"><?= htmlspecialchars($messageSucces) ?></p>
    <?php endif; ?>

    <?php if ($erreurAjout || $erreurAction): ?>
        <p style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <?= htmlspecialchars($erreurAjout ? $erreurAjout : $erreurAction) ?>
        </p>
    <?php endif; ?>

    <section class="barre-outils">
        <form method="GET" class="form-recherche">
            <input type="text" name="search" placeholder="Nom, prénom ou email..." value="<?= htmlspecialchars($rech) ?>">
            <select name="statut" onchange="this.form.submit()">
                <option value="tous" <?= $statutFiltre == 'tous' ? 'selected' : '' ?>>Tous les statuts</option>
                <option value="veterinaire" <?= $statutFiltre == 'veterinaire' ? 'selected' : '' ?>>Vétérinaires</option>
                <option value="ancien_veterinaire" <?= $statutFiltre == 'ancien_veterinaire' ? 'selected' : '' ?>>Anciens Vétérinaires</option>
            </select>
            <button type="submit">Rechercher</button>
            <a href="pageGererEquipe.php" class="btn-reset">Effacer</a>
        </form>
    </section>

    <div class="bloc">
        <section class="info">
            
            <?php if ($statutFiltre === 'ancien_veterinaire'): ?>
                <h2>Anciens Vétérinaires (<?= count($anciens) ?>)</h2>
            <?php elseif ($statutFiltre === 'veterinaire'): ?>
                <h2>Vétérinaires Actifs (<?= count($actifs) ?>)</h2>
            <?php else: ?>
                <h2>Tous les vétérinaires (<?= count($veterinaires) ?>)</h2>
            <?php endif; ?>

            <?php foreach ($veterinaires as $vet): 
                $isAncien = ($vet['role'] === 'ancien_veterinaire');
                $specialisations = getSpecialisation($connexion, (int)$vet['id_utilisateur']);
                $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";
                $telephone = (!empty($vet['telephone'])) ? htmlspecialchars($vet['telephone']) : "Non renseigné";
            ?>
                <section class="vet-info <?= $isAncien ? 'vet-archive' : '' ?>">
                    <p>
                        <?= $isAncien ? "<strong>[ANCIEN]</strong> " : "" ?>
                        Docteur <?= htmlspecialchars($vet['nom'] . " " . $vet['prenom']) ?> 
                        <br>
                        <small style="color: #666;">
                            Email : <?= htmlspecialchars($vet['email']) ?> | 
                            Tél : <?= $telephone ?>
                        </small>
                    </p>

                    <div class="actions-vet">
                        <form method="POST">
                            <input type="text" name="specialisation" value="<?= htmlspecialchars($nomSpec) ?>">
                            <button type="submit" name="btnSpecialisation" value="<?= $vet['id_utilisateur'] ?>" class="btn-specialisation">Modifier</button>
                        </form>

                        <form method="POST">
                            <input type="hidden" name="id_vet" value="<?= $vet['id_utilisateur'] ?>">
                            <?php if ($isAncien): ?>
                                <button type="submit" name="btnActionStatut" value="veterinaire" class="btn-reintegrer">Réintégrer</button>
                            <?php else: ?>
                                <button type="submit" name="btnActionStatut" value="ancien_veterinaire" class="btn-supprimer-vet" onclick="return confirm('Retirer ce vétérinaire ? Ses animaux seront réassignés.');">Retirer</button>
                            <?php endif; ?>
                        </form>
                    </div>
                </section>
            <?php endforeach; ?>

            <?php if(count($anciens) > 0 && $statutFiltre === 'tous'): ?>
                <p style="margin-top:20px; color:#666; font-style:italic;"> <?= count($anciens) ?> ancien(s) vétérinaire(s) archivé(s).</p>
            <?php endif; ?>
        </section>

        <section class="ajout">
            <h2>Ajouter un membre</h2>
            <form method="POST">
                <input type="text" name="nom" placeholder="Nom" required>
                <input type="text" name="prenom" placeholder="Prénom" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="tel" placeholder="Téléphone" required>
                <button type="submit" name="btnAjouterVet">Ajouter le vétérinaire</button>
            </form>
        </section>
    </div>
</main>

<?php include "footerAdmin.php"; ?>
