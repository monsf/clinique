<?php
require_once "headerAdmin.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../commun/index.php');
    exit();
}

$messageSucces = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'statut_ok') $messageSucces = "Le statut du vétérinaire a été mis à jour.";
    if ($_GET['msg'] === 'spec_ok') $messageSucces = "La spécialisation a été enregistrée avec succès.";
    if ($_GET['msg'] === 'vet_ajoute') $messageSucces = "Le nouveau vétérinaire a été ajouté à l'équipe.";
}


$erreurAjout = "";
$erreurAction = "";

if (isset($_POST['btnAjouterVet'])) {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $tel = trim($_POST['tel'] ?? '');

    if ($nom && $prenom && $email && $tel) {
        $doublon = verifierDoublonUtilisateur($connexion, $email, $tel);

        if (!empty($doublon)) {
            $erreurAjout = ($doublon['email'] === $email) ? "Cet email est déjà utilisé." : "Ce numéro de téléphone est déjà utilisé.";

            $ok = ajouterVeterinaire($connexion, $nom, $prenom, $email, $tel, 'veterinaire123');
            if ($ok) {
                header("Location: pageGererEquipe.php?msg=vet_ajoute");
                exit();
            } else {
                $erreurAjout = "Erreur lors de l'ajout du vétérinaire.";
            }
        }
    } else {
        $erreurAjout = "Veuillez remplir tous les champs.";
    }
}


if (isset($_POST['btnActionStatut'])) {
    $idVet = (int)$_POST['id_vet'];
    $nouveauRole = $_POST['btnActionStatut']; 
    
    $stmt = $connexion->prepare("UPDATE Utilisateur SET role = :role WHERE id_utilisateur = :id");
    if ($stmt->execute([':role' => $nouveauRole, ':id' => $idVet])) {
        header("Location: pageGererEquipe.php?msg=statut_ok");
        exit();
    } else {
        $erreurAction = "Erreur lors du changement de statut.";
    }
}

if (isset($_POST['btnSpecialisation'])) {
    $idVet = (int)$_POST['btnSpecialisation'];
    $specialisation = trim($_POST['specialisation'] ?? '');
    if (CreeOuMajSpecialisation($connexion, $idVet, $specialisation)) {
        header("Location: pageGererEquipe.php?msg=spec_ok");
        exit();
    } else {
        $erreurAction = "Erreur lors de la modification de la spécialisation.";
    }
}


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
?>

<link rel="stylesheet" href="cssAdmin/pageGererEquipe.css">

<main class="gerer-equipe">
    <h1>Gestion de l'équipe</h1>

    <!-- AFFICHAGE DES MESSAGES DE RÉUSSITE -->
    <?php if ($messageSucces): ?>
        <p style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?= htmlspecialchars($messageSucces) ?>
        </p>
    <?php endif; ?>

    <!-- AFFICHAGE DES ERREURS D'AJOUT -->
    <?php if ($erreurAjout): ?>
        <p style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <?= htmlspecialchars($erreurAjout) ?>
        </p>
    <?php endif; ?>

    <!-- BARRE DE RECHERCHE ET FILTRES -->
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
        <!-- LISTE DES VÉTÉRINAIRES -->
        <section class="info">
            <h2>Vétérinaires (<?= count($veterinaires) ?>)</h2>

            <?php foreach ($veterinaires as $vet): 
                $isAncien = ($vet['role'] === 'ancien_veterinaire');
                $specialisations = getSpecialisation($connexion, (int)$vet['id_utilisateur']);
                $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";
            ?>
                <section class="vet-info <?= $isAncien ? 'vet-archive' : '' ?>">
                    <p>
                        <?= $isAncien ? "<strong>[ANCIEN]</strong> " : "" ?>
                        Docteur <?= htmlspecialchars($vet['nom'] . " " . $vet['prenom']) ?> 
                        <small style="color: #666;">(<?= htmlspecialchars($vet['email']) ?>)</small>
                    </p>

                    <div class="actions-vet">
                        <!-- Spécialisation -->
                        <form method="POST">
                            <input type="text" name="specialisation" value="<?= htmlspecialchars($nomSpec) ?>">
                            <button type="submit" name="btnSpecialisation" value="<?= $vet['id_utilisateur'] ?>" class="btn-specialisation">Modifier</button>
                        </form>

                        <!-- Statut -->
                        <form method="POST">
                            <input type="hidden" name="id_vet" value="<?= $vet['id_utilisateur'] ?>">
                            <?php if ($isAncien): ?>
                                <button type="submit" name="btnActionStatut" value="veterinaire" class="btn-reintegrer">
                                    Réintégrer
                                </button>
                            <?php else: ?>
                                <button type="submit" name="btnActionStatut" value="ancien_veterinaire" class="btn-supprimer-vet" onclick="return confirm('Retirer ce vétérinaire ?');">
                                    Retirer
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </section>
            <?php endforeach; ?>
        </section>

        <!-- FORMULAIRE D'AJOUT -->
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
