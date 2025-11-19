<?php 
require_once "../header.php";
require_once "../Back-End/Connection-Back.php";
require_once "../Back-End/Inscription-Back.php";
?>
<main>
<!-- TODO :  Refaire la page d'inscription pour y supprimer les entrée de formulaire relatif aux nom prénom et téléphone-->
<h1>Créez un compte</h1>
<form method="POST">
    <label for="nom">Nom</label>
    <input name="nom" type="text"/>
    <br/>
    <label for="prenom">Prénom</label>
    <input name="prenom" type="text"/>
    <br/>
    <label for="user">Nom d'utilisateur</label>
    <input name="user" type="text"/>
    <br/>
    <label for="mail">Email</label>
    <input name="mail" type="text" required/>
    <br/>
    <label for="tel" >Téléphonne</label>
    <input name="tel" type="text"/>
    <br/>
    <label for="mdp">Mot de passe</label>
    <input name="mdp" type="password" required/>
    <br/>
    <label for="mdp2">Saisir à nouveau le mot de passe</label>
    <input name="mdp2" type="password" required/>
    <br/>
    <button type="submit">Créer</button>
</form>
    <p>Vous avez un compte ?</p>
    <a href="pageConnexion.php" class="btn btn-creer">Se connecter</a>

</main>
<?php 

if(isset($_POST['mail'])){
    if($_POST['mdp'] == $_POST['mdp2']){
        inscription($connexion,$_POST['mail'],$_POST['mdp']);
        $connected = verif_co($connexion,$_POST['mail'],$_POST['mdp']);
        if($connected == true){
            header('Location: index.php');
            exit();
        }
    }
    else {
        echo "Mot de passe Invalide";
    }
}


include "../footer.php"?>