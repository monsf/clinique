<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/pdo.php";
require_once __DIR__ . "/../Back-End/Back-Choix-Horraire.php";


$id_vet = isset($_GET['id_vet']) ? (int)$_GET['id_vet'] : 0;

if(isset($_POST['date']) && $_POST['date'] !== ""){
    header('Location: pageChoisirHoraire.php?id_vet=' . $id_vet . '&date=' . $_POST['date']);
    exit; 
}

$selectedDate = isset($_GET['date']) ? $_GET['date'] : null;
?>
<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageChoisirHoraire.css">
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

<section class="bloc-choix">
    <h2>Choisissez une date et une heure</h2>
    <form name="horairechoix" method="post">
        <label for="date">Date : </label>
        <select id="date" name="date" onchange="this.form.submit()">
            <?php
            renderDispoDay($connexion, $id_vet, $selectedDate);
            ?>
        </select>
        
        <br><br>
        <label for="choix">Créneaux disponibles :</label>
        <ul class="choix" id="listeCrenau">
            <?php
            if($selectedDate){
                renderDispoTime($connexion, $id_vet, $selectedDate);
            } else {
                echo "<li>Veuillez sélectionner une date ci-dessus.</li>";
            }
            ?>
        </ul>
    </form>
    <a class="btn btn-retour" href="pageChoisirVet.php">Retour</a>
</section>

<?php include __DIR__ . "/../footer.php"?>
<?php
if(isset($_POST['date'])){
    header('Location: pageChoisirHoraire.php?id_vet=' . $id_vet . '&date=' . $_POST['date']);
    exit; 
}
?>
