<?php 
require_once "../header.php";
require_once "../Back-End/Back-End-Client/Back-Profil.php";

// 1. Traitement du formulaire AVANT tout affichage
if(isset($_POST['Suppress'])){
    supprimer_compte($connexion);
    header("Location: ../commun/index.php");
    exit(); // Toujours mettre exit() après une redirection
}

// 2. Vérification de connexion
if($_SESSION['User_ID'] == null){
    header("Location: ../commun/pageConnexion.php");
    exit();
}

?>

<link rel="stylesheet" href="./cssClient/pageProfil.css">

<div class="div_info_profil">
    <?php renduUserInfo($connexion); ?>
    
    <div class="container-Button">
        <form method="post">
            <!-- Ajout d'un confirm JS pour éviter les accidents -->
            <button type="submit" name="Suppress" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</button>
        </form>
        <button>Modifier</button>
    </div>
</div>

<?php 
require_once "../footer.php";
?>