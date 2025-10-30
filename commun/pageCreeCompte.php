<?php require_once "../header.php"?>
<main>
<h1>Créez un compte</h1>
<form method="POST">
    <label for="nom">Nom</label>
    <input name="nom" type="text" required/>
    <br/>
    <label for="prenom">Prénom</label>
    <input name="prenom" type="text" required/>
    <br/>
    <label for="user">Nom d'utilisateur</label>
    <input name="user" type="text" required/>
    <br/>
    <label for="mail">Email</label>
    <input name="mail" type="text" required/>
    <br/>
    <label for="tel" >Téléphonne</label>
    <input name="tel" type="text" required/>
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
<?php include "../footer.php"?>