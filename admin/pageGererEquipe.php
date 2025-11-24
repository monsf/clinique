<?php 
require_once "headerAdmin.php";
if (empty($_SESSION['role']) || $_SESSION['role']!='admin') { 

header('Location: ../commun/index.php');
        exit();

    }

?>
<link rel="stylesheet" href="cssCommun/pageConexion.css">
<h1>Gestion de l'équipe</h1>

<h2>Les vétérinaires</h2>

<h2>Ajouter un vétérinaire</h2>


<?php 
include "footerAdmin.php";
?>