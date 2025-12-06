<?php 
require_once "headerAdmin.php";
require_once "../Back-End/pdo.php";
require_once "../Back-End/RecuperationInformation-Back.php";

if (empty($_SESSION['role']) || $_SESSION['role']!='admin') { 

header('Location: ../commun/index.php');
        exit();

    }
    
if (isset($_POST['btnSpecialisation'])) {
    $idVet = (int)$_POST['btnSpecialisation']; // contient id_veterinaire
    $specialisation = trim($_POST['specialisation']);

    CreeOuMajSpecialisation($connexion, $idVet, $specialisation);

    header("Location: pageGererEquipe.php"); // éviter double POST
    exit;
}

if (isset($_POST['btnAjouterVet'])) {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['tel']);
    $mdp = trim($_POST['motdepasse']);
    $specialisation = trim($_POST['specialisation'] ?? '');

    if ($nom && $prenom && $email && $mdp) {
        $idVet = ajouterVeterinaire($connexion, $nom, $prenom, $email, $tel, $mdp);

        header("Location: pageGererEquipe.php"); // éviter double POST
        exit;
    } else {
        $erreurAjout = "Veuillez remplir tous les champs.";
    }
}

?>
<link rel="stylesheet" href="cssAdmin/pageGererEquipe.css">
<?php
$id_vet = !empty($_POST['vet']) ? (int)$_POST['vet'] : null;
$veterinaires = getInfosVeterinaire($connexion);

?>
<h1>Gestion de l'équipe</h1>

<section class="bloc">
    <section class="info">
<h2>Les vétérinaires</h2>

    

        <?php foreach ($veterinaires as $vet) {
        // Infos du vétérinaire
        $vetInfos = getInfosUtilisateurID($connexion, $vet['id_utilisateur']);

        // Liste des spécialisations → toujours tableau
        $specialisations = getSpecialisation($connexion, $vet['id_utilisateur']);
        $nomSpec = $specialisations[0]['specialisation'] ?? "Non spécifié";
        
        ?><section class="vet-info"> <?php
        echo "
            <p>Docteur {$vetInfos['nom']} {$vetInfos['prenom']}<p>" ?>
        <form method="POST">
            
            <input type="text" name="specialisation"
            value="<?php echo $specialisations[0]['specialisation'] ?? 'Non spécifié'; ?>">
            <button type="submit" class="btn-specialisation" name="btnSpecialisation" value="<?= $vet['id_utilisateur']; ?>">
            Changer
            </button>
        </form> 
        </section> <?php
            
        }
    ?>
    </section>

<section class="ajout">
<h2>Ajouter un vétérinaire</h2>

    <?php if (!empty($erreurAjout)) : ?>
    <p style="color:red;"><?= htmlspecialchars($erreurAjout); ?></p>
<?php endif; ?>


    <form method="POST">

            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" required>


            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" required>


            <label for="email">Email :</label>
            <input type="email" name="email" id="email" required>

            <label for="tel">Telephone :</label>
            <input type="text" name="tel" id="tel" required>


            <label for="motdepasse">Mot de passe :</label>
            <input type="password" name="motdepasse" id="motdepasse" required>

        <button type="submit" name="btnAjouterVet">Ajouter le vétérinaire</button>
    </form>
</section>

<?php 
include "footerAdmin.php";
?>