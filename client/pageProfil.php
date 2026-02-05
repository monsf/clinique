<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Back-End-Client/Back-Profil.php";

// 1. Traitement du formulaire AVANT tout affichage
if(isset($_POST['Suppress'])){
    supprimer_compte($connexion);
    header("Location: " . COMMUN_URL . "index.php");
    exit(); // Toujours mettre exit() après une redirection
}
if(isset($_POST['Modification'])){
    $_SESSION['modif_asked'] = 1;
    header("Location: ./pageProfil.php");
    exit();
}
if(isset($_POST['confirm_modif']) && isset($_POST['new_prenom']) && isset($_POST['new_name']) && isset($_POST['new_mail']) && isset($_POST['new_tel'])){
    modif_account($connexion, $_POST['new_prenom'], $_POST['new_name'], $_POST['new_mail'], $_POST['new_tel']);
    unset($_SESSION['modif_asked']);
    header("Location: ./pageProfil.php");
    exit();
}
if(isset($_POST['Annulation'])){
    annulerRDV($connexion,$_POST['id_rdv_annuler']);
    header("Location: ./pageProfil.php");
    exit();
}

// 2. Vérification de connexion
if($_SESSION['User_ID'] == null){
    header("Location: " . COMMUN_URL . "pageConnexion.php");
    exit();
}

?>

<link rel="stylesheet" href="<?php echo CSS_CLIENT_URL; ?>pageProfil.css">

<div class="div_info_profil">
    <form class="Form_Modif" method="post">
        <?php if(isset($_SESSION['modif_asked'])){ ?>
            <label for="new_prenom">Nouveau Prénom</label>
            <input type="text" value="<?php echo $_SESSION['User_prenom']; ?>" name="new_prenom">
            <br>
            <label for="new_name">Nouveau Nom</label>
            <input type="text" value="<?php echo $_SESSION['User_Name']; ?>" name="new_name">
            <br>
            <label for="new_mail">Nouvel Email</label>
            <input type="email" value="<?php echo $_SESSION['User_Mail']; ?>" name="new_mail">
            <br>
            <label for="new_tel">Nouveau telephone</label>
            <input type="tel" value="<?php echo $_SESSION['User_phone']; ?>" name="new_tel">
            <br>
        <?php 
        } else {
            renduUserInfo($connexion);
        } 
        ?>
        
        <div class="container-Button">
            <button class="btn" type="submit" name="Suppress" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</button>
            <?php 
            if(!isset($_SESSION['modif_asked'])){
                echo "<button class=\"btn btn-confirmer\" type=\"submit\" name=\"Modification\">Modifier</button>";
            } else {
                echo "<button class=\"btn btn-confirmer\" type=\"submit\" name=\"confirm_modif\">Confirmer</button>";
            }
            ?>
        </div>
    </form>
</div>

<?php 
renduRDVPrevu($connexion, $_SESSION['User_ID']);

renduHistoRDV($connexion, $_SESSION['User_ID']);
?>

<?php
require_once "../footer.php";
?>