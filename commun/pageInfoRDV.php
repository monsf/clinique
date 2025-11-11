<?php require_once "../header.php"?>
<link rel="stylesheet" href="cssCommun/pageInfoRDV.css">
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
    <form name="infosClient">
        <label>Nom
        <input type="text" name="nom"/>
        </label>

        <label>Prénom
        <input type="text" name="prenom"/>
        </label>

        <label>Téléphonne
        <input type="text" name="tel"/>
        </label>

        <label>Email
        <input type="text" name="mail"/>
        </label>


        <label>Type de consultation
        <select name="listeTypeConsultation">
            <option value="test1">Test 1</option>
            <option value="test2">Test 2</option>
            <option value="autres">Autres</option>
        </select>
        </label>

        
        <label>Motif
        <textarea rows="5" cols="36" name="motif"></textarea>
        </label>

        <section class="contenu">
            <a class="btn btn-retour" href="pageChoisirVet.php">Retour</a>
            <button class="btn btn-confirmer" type="submit">Confirmer</button>
        </section>
    </form>
</section>

<?php include "../footer.php"?>