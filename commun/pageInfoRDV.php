<?php 
try {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . "/../Back-End/Back-Info-RDV.php";
    require_once __DIR__ . "/../Back-End/pdo.php";

    $creneau = $_GET['id_creneau'] ?? null;
    $id_vet = $_GET['id_vet'] ?? null;

    if (!$creneau || !$id_vet) {
        die("Erreur : paramètres manquants (id_creneau ou id_vet)");
    }

    // Traitement du formulaire AVANT tout output HTML
    if(isset($_POST['Envoie'])){
        save_Information($connexion, $_POST['nom'], $_POST['prenom'], $_POST['tel'], $_POST['mail']);
        
        $_SESSION['User_Name'] = $_POST['nom'];
        $_SESSION['User_prenom'] = $_POST['prenom'];
        $_SESSION['User_phone'] = $_POST['tel'];
        $_SESSION['User_Mail'] = $_POST['mail'];
        
        $id_rdv = save_rdv($connexion,$_POST['listeMotif'], $_POST['commentaire'], $creneau);
        
        $redirect_url = BASE_URL . "commun/pageInfoAnimalRDV.php?id_rdv=" . $id_rdv . "&id_creneau=" . $creneau . "&id_vet=" . $id_vet;
        header("Location: " . $redirect_url);
        exit();
    }

    require_once __DIR__ . "/../header.php";
} catch (Exception $e) {
    die("ERREUR pageInfoRDV : " . $e->getMessage() . " dans " . $e->getFile() . " ligne " . $e->getLine());
}
?>
<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageInfoRDV.css">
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
    <h2>Entrez vos informations</h2>
    <form name="infosClient" method="POST">
        <label>Nom
        <input type="text" name="nom" <?php if(isset($_SESSION['User_Name'])) {echo 'value="'. $_SESSION['User_Name'].'"';} ?>/>
        </label>

        <label>Prénom
        <input type="text" name="prenom" <?php if(isset($_SESSION['User_prenom'])) {echo 'value="'.$_SESSION['User_prenom'].'"';} ?>/>
        </label>

        <label>Téléphonne
        <input type="text" name="tel" <?php if(isset($_SESSION['User_phone'])) {echo 'value="'.$_SESSION['User_phone'].'"';} ?> />
        </label>

        <label>Email
        <input type="text" name="mail" <?php if(isset($_SESSION['User_Mail'])) {echo 'value="'.$_SESSION['User_Mail'].'"';} ?> />
        </label>


        <label> Motif
        <select name="listeMotif">
            <?php
            renderMotifRDV($connexion);
            ?>
        </select>
        </label>

        
        <label>Commentaire
        <textarea rows="5" cols="36" name="commentaire"></textarea>
        </label>

        <section class="contenu">
            <a class="btn btn-retour" href="pageChoisirHoraire.php?id_vet=<?php echo $id_vet ?>">Retour</a>
            <button class="btn btn-confirmer" name="Envoie" type="submit">Confirmer</button>
        </section>
    </form>
</section>

<?php include "../footer.php"?>