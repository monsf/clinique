<?php require_once "../header.php"?>
<main>
    <section>
    <h1>Bienvenue dans la boutique de notre clinique !</h1>
    <a href="pagePanier.php">Voir le panier</a>
    </section>
    <section class="categories">

    </section>7

    <section class="affichage">

        <section class="recherche">
            <fieldset>
                <legend>Filtrer les recherche</legend>
                <label><input type="radio" name="filtre_nom" value="AZ" checked>A → Z</label>
                <label><input type="radio" name="filtre_nom" value="ZA" >Z → A</label>
                <label><input type="radio" name="filtre_prix" value="croissant" >Prix croissant</label>
                <label><input type="radio" name="filtre_prix" value="decroissant" >Prix décroissant</label>
            </fieldset>
                <label for="recherche">Recherche</label>
                <input name="recherche" placeholder="Rechercher un produit" type="text"/>
        </section>


    </section>
</main>
<?php include "../footer.php"?>