<?php 
require_once "headerAdmin.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

if (empty($_SESSION['role']) || $_SESSION['role'] != 'admin') { 
    header('Location: ../commun/index.php');
    exit();
}

// Filtre vétérinaire
$filtre_veterinaire = isset($_GET['veterinaire']) ? (int)$_GET['veterinaire'] : 0;

// Changer la spécialisation
if (isset($_POST['btnSpecialisation'])) {
    $idVet = (int)$_POST['btnSpecialisation'];
    $specialisation = trim($_POST['specialisation']);
    CreeOuMajSpecialisation($connexion, $idVet, $specialisation);
    header("Location: pageGererEquipe.php");
    exit();
}

// Ajouter un vétérinaire
if (isset($_POST['btnAjouterVet'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['tel']);
    $specialisation = trim($_POST['specialisation'] ?? '');

    if ($nom && $prenom && $email && $tel)  {
        ajouterVeterinaire($connexion, $nom, $prenom, $email, $tel, 'veterinaire123');
        header("Location: pageGererEquipe.php");
        exit();
    } else {
        $erreurAjout = "Veuillez remplir tous les champs.";
    }
}

// Récupération des vétérinaires
$veterinaires = getInfosVeterinaire($connexion);

// Application du filtre 
if ($filtre_veterinaire > 0) {
    $veterinaires = array_filter($veterinaires, fn($v) => $v['id_utilisateur'] == $filtre_veterinaire);
}

?>
<link rel="stylesheet" href="cssAdmin/pageGererEquipe.css">

<main class="gerer-equipe">

    <h1>Gestion de l'équipe</h1>

    <section class="bloc">

        <!-- Liste des vétérinaires -->
        <section class="info">
            <h2>Les vétérinaires</h2>

            <!-- FILTRE VETERINAIRE -->
            <form method="GET" class="filtre-veterinaire">
                <label for="veterinaire">Filtrer par vétérinaire :</label>
                <select name="veterinaire" id="veterinaire" onchange="this.form.submit()">
                    <option value="0">Tous</option>
                    <?php 
                    $allVets = getInfosVeterinaire($connexion); 
                    foreach ($allVets as $v): 
                    ?>
                        <option value="<?= $v['id_utilisateur'] ?>" <?php if($filtre_veterinaire == $v['id_utilisateur']) echo 'selected'; ?>>
                            <?= htmlspecialchars($v['nom'] . ' ' . $v['prenom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <noscript><button type="submit">Filtrer</button></noscript>
            </form>

            <?php foreach ($veterinaires as $vet):
                $vetInfos = getInfosUtilisateurID($connexion, $vet['id_utilisateur']);
                $specialisations = getSpecialisation($connexion, $vet['id_utilisateur']);
                
                $nomVet = $vetInfos['nom'] ?? '';
                $prenomVet = $vetInfos['prenom'] ?? '';
                $emailVet = $vetInfos['email'] ?? '';
                $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";
            ?>
                <section class="vet-info">
                    <p>
                        <?= ($nomVet || $prenomVet) 
                            ? "Docteur " . htmlspecialchars($nomVet) . " " . htmlspecialchars($prenomVet) 
                            : "Docteur email: " . htmlspecialchars($emailVet); 
                        ?>
                    </p>

                    <form method="POST">
                        <input type="text" name="specialisation" value="<?= htmlspecialchars($nomSpec) ?>">
                        <button type="submit" class="btn-specialisation" name="btnSpecialisation" value="<?= $vet['id_utilisateur'] ?>">
                            Changer
                        </button>
                    </form>
                </section>
            <?php endforeach; ?>
        </section>

        <!-- Formulaire ajout vétérinaire -->
        <section class="ajout">
            <h2>Ajouter un vétérinaire</h2>

            <?php if (!empty($erreurAjout)) : ?>
                <p style="color:red;"><?= htmlspecialchars($erreurAjout) ?></p>
            <?php endif; ?>

            <form method="POST">
                <label for="nom">Nom :</label>
                <input type="text" name="nom" id="nom" required>

                <label for="prenom">Prénom :</label>
                <input type="text" name="prenom" id="prenom" required>

                <label for="email">Email :</label>
                <input type="email" name="email" id="email" required>

                <label for="tel">Téléphone :</label>
                <input type="text" name="tel" id="tel" required>

                <button type="submit" name="btnAjouterVet">Ajouter le vétérinaire</button>
            </form>
        </section>

    </section>

</main>

<?php include "footerAdmin.php"; ?>
