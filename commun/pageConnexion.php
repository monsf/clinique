<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php";
require_once __DIR__ . "/../Back-End/Connection-Back.php";
require_once __DIR__ . "/../Back-End/RecuperationInformation-Back.php";
?>
<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pageConexion.css">


<h2>Connectez vous</h2>
<section class="contenu">
<form method="POST">
    <label for="mail">Email ou nom d'utilisateur</label>
    <input name="mail" type="text" required/>
    <br/>
    <label for="mdp">Mot de passe</label>
    <input name="mdp" type="password" required/>
    <br/>
    <button type="submit">Se connecter</button>
</form>
    <p>Vous n'avez pas de compte ?</p>
    <a href="pageCreeCompte.php" class="btn btn-creer">Créer un compte</a>
</section>


<?php 
if(isset($_POST['mail'])){
    $connected = verif_co($connexion,$_POST['mail'], $_POST['mdp']);
    
    if($connected === true){
        $userInfos = getInfosUtilisateurMail($connexion,$_POST['mail']);
        $_SESSION['mail']=$_POST['mail'];
        $_SESSION['role']=$userInfos['role'];
        
        if ($_SESSION['role']=="admin") {
            header('Location: ' . ADMIN_URL . 'index.php');
            exit();
        }

        verif_other_info($connexion,$_POST['mail']);
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }
    else {
        echo "<p>connexion échouée </p>";
    }
}




include "../footer.php"
?>