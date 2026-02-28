<?php
if (isset($_SESSION['role'])) {

 if ($_SESSION['role']=='admin') { 

        header('Location: admin/index.php');
        exit();

    }

    if ($_SESSION['role']=='veterinaire') { 

        header('Location: veterinaire/index.php');
        exit();

    }

    if ($_SESSION['role']=='client') { 

        header('Location: client/index.php');
        exit();

    }

} else { 
    header('Location: commun/index.php');
        exit();

}

?>