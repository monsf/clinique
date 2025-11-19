<?php require_once "../header.php"?>
    <section>
        <h1>Bienvenue dans la boutique de notre clinique !</h1>
        <a href="pagePanier.php">Voir le panier</a>
    </section>
    <section class="affichage_produit">
            <fieldset>
                <legend>Rechercher un produit</legend>
                <label for="recherche">Recherche</label>
                <input name="recherche" placeholder="Rechercher un produit" type="text"/>
            </fieldset>

            <fieldset>
                <legend>Filtrer les recherches</legend>
                <label><input type="radio" name="filtre_nom" value="AZ" checked>A → Z</label>
                <label><input type="radio" name="filtre_nom" value="ZA" >Z → A</label>
                <label><input type="radio" name="filtre_prix" value="croissant" >Prix croissant</label>
                <label><input type="radio" name="filtre_prix" value="decroissant" >Prix décroissant</label>
            </fieldset>

            <fieldset>
                <legend>Rechercher par catégories</legend>
                        <p>NomCat1</p>
                        <p>NomCat2</p>
                        <p>NomCat3</p>      
            </fieldset>
        
        <section class="contenu">
            <a class="btn btn-retour" href="pageChoisirVet.php">Retour</a>
            <button class="btn btn-confirmer" type="submit">Confirmer</button>
        </section>
</section>

    </section>
<?php include "../footer.php"?>