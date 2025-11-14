<?php require_once "../header.php"?>
<link rel="stylesheet" href="cssCommun/pageConexion.css">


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


<?php include "../footer.php"?>