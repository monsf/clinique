<?php 
require_once __DIR__ . '/../config.php';
require_once __DIR__ . "/../header.php"; 
require_once __DIR__ . "/../Back-End/Connection-Back.php"; 
require_once __DIR__ . "/../Back-End/Inscription-Back.php"; 
?>

<link rel="stylesheet" href="<?php echo CSS_COMMUN_URL; ?>pagecreationcompte.css">

<main class="inscription-container">

    <div class="form-card">
        <h1>Créer un compte</h1>

        <form method="POST">

            <div class="input-group">
                <label for="nom">Nom *</label>
                <input name="nom" type="text" required>
            </div>

            <div class="input-group">
                <label for="prenom">Prénom *</label>
                <input name="prenom" type="text" required>
            </div>

            <div class="input-group">
                <label for="mail">Email *</label>
                <input name="mail" type="email" required>
            </div>

            <div class="input-group">
                <label for="tel">Téléphone (optionnel)</label>
                <input name="tel" type="text">
            </div>

            <div class="input-group">
                <label for="mdp">Mot de passe *</label>
                <input name="mdp" type="password" required>
            </div>

            <div class="input-group">
                <label for="mdp2">Confirmer le mot de passe *</label>
                <input name="mdp2" type="password" required>
            </div>

            <button type="submit" class="btn-submit">Créer mon compte</button>
        </form>

        <p class="login-text">Déjà un compte ? 
            <a href="pageConnexion.php">Se connecter</a>
        </p>
    </div>

</main>

<?php



if (isset($_POST['mail'])) {

    $mail = $_POST['mail'];
    $mdp = $_POST['mdp'];
    $mdp2 = $_POST['mdp2'];
    
    

    // 1. Vérification correspondance
    if ($mdp !== $mdp2) {
        echo "<p class='error-msg'>Les mots de passe ne correspondent pas.</p>";
        return;
    }

    // 2. Vérification complexité du mot de passe
    $regex = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/";

    if (!preg_match($regex, $mdp)) {
        echo "<p class='error-msg'>
         Le mot de passe doit contenir :
        <br>- 8 caractères minimum
        <br>- 1 majuscule
        <br>- 1 minuscule
        <br>- 1 chiffre
        <br>- 1 caractère spécial
        </p>";
        return;
    }

    try {
        // 3. Création du compte (rôle = client automatiquement)
        inscription($connexion, $mail, $mdp);
        if(isset($_POST['prenom']) !== false){
            setPrenom($connexion,$mail,$_POST['prenom']);
        }
        if(isset($_POST['nom']) !== false){
            setNom($connexion,$mail,$_POST['nom']);
        }
        if(isset($_POST['tel']) !== false){
            setTel($connexion,$mail,$_POST['tel']);
        }

        // 4. Connexion automatique
        $connected = verif_co($connexion, $mail, $mdp);

        if ($connected === true) {
            verif_other_info($connexion,$mail);
            header("Location: " . BASE_URL . "index.php");
            exit();
        }

    } catch (Exception $e) {
        echo "<p class='error-msg'>Erreur : " . $e->getMessage() . "</p>";
    }
}

include "../footer.php";
?>