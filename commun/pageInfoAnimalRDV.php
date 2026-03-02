<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/Back-Info-Animal-RDV.php";

if (!isset($_GET['id_rdv']) || empty($_GET['id_rdv'])) {
    die("Erreur : id_rdv manquant");
}
$id_creneau = $_GET['id_creneau'];
$id_vet = $_GET['id_vet'];
$id_rdv = $_GET['id_rdv'];

// Traitement des formulaires
$error_message = '';
if(isset($_POST['Submit'])){
    if (!empty($_POST['nom']) && !empty($_POST['race']) && !empty($_POST['dateNaiss']) && !empty($_POST['listeEspece'])) {
        try {
            $id_animal = add_animal($connexion,$_POST['nom'],$_POST['race'], $_POST['dateNaiss'], $_POST['listeEspece']);
            addAnimalRDV($connexion,$id_rdv,$id_animal);
            header("Location: pageConfirmation.php?id_rdv=". $id_rdv);
            exit();
        } catch (Exception $e) {
            $error_message = "Erreur lors de l'ajout de l'animal : " . $e->getMessage();
        }
    } else {
        $error_message = "Veuillez remplir tous les champs.";
    }
}
if (isset($_POST['submit_Animal'])){
    addAnimalRDV($connexion,$id_rdv,$_POST['Animals']);
    header("Location: pageConfirmation.php?id_rdv=" . $id_rdv);
    exit();
}
?>
<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageInfoAnimalRDV.css">
<section class="titre-etapes">
<h1>Réservez votre créneau en quelques étapes simples</h1>
    <section class="etapes">
        <p>Vétérinaire</p>
        <hr>
        <p>Date et Heure</p>
        <hr>
        <p>Informations</p>
        <hr>
        <p>Confirmation</p>
    </section>
</section>

<?php if (!empty($error_message)): ?>
<div class="error-message" style="color: red; padding: 10px; margin: 10px; background: #ffe6e6; border: 1px solid red; border-radius: 5px;">
    <?php echo htmlspecialchars($error_message); ?>
</div>
<?php endif; ?>

<section class="bloc-choix">
        <h2>Entrez les informations d'un nouvel animal</h2>
        <form name="infosClient" method="POST">
            <label>Nom
            <input type="text" name="nom" required/>
            </label>

            <label>Espèce
            <select name="listeEspece" required>
                <?php 
                renduEspeceAnimal($connexion);
                ?>
            </select>
            </label>

            <label>Race
            <input type="text" name="race" required/>
            </label>

            <label>Date de naissance
            <input type="date" name="dateNaiss" required/>
            </label>

            <section class="contenu">
                <a class="btn btn-retour" href="pageInfoRDV.php?id_creneau=<?php echo $id_creneau ?>&id_vet=<?php echo $id_vet ?>">Retour</a>
                <button class="btn btn-confirmer" name="Submit" type="submit">Confirmer</button>
            </section>
        </form>
    <?php 
        if(isset($_SESSION['User_ID'])){
            ?>
            <h2>Ou reprenez un animal existant</h2>
            <form method="POST">
                <label for="Animals">Animal</label><br>
                <?php
                    renderAnimalSelect($connexion,$_SESSION['User_ID']);
                ?>
                <button class="btn btn-confirmer" type="submit" name ="submit_Animal">Confirmer </button>
            </form>
            <?php
        }
        ?>
</section>

<?php include "../footer.php"?>