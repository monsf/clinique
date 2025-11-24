<?php require_once "../header.php"?>
<link rel="stylesheet" href="cssCommun/pageInfoAnimalRDV.css">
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
    <h2>Entrez les informations de votre animal</h2>
    <form name="infosClient">
        <label>Nom
        <input type="text" name="nom"/>
        </label>

        <label>Espèce
        <select name="listeEspece">
            <option value="test1">Chien</option>
            <option value="test2">Chat</option>
            <option value="autres">Hamster</option>
        </select>
        </label>

        <label>Race
        <input type="text" name="race"/>
        </label>

        <label>Date de naissance
        <input type="text" name="dateNaiss"/>
        </label>

        <section class="contenu">
            <a class="btn btn-retour" href="pageInfosRDV.php">Retour</a>
            <button class="btn btn-confirmer" type="submit">Confirmer</button>
        </section>
    </form>
</section>

<?php include "../footer.php"?>