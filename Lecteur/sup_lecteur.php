<?php
require_once '../dates.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['lecteurs'] as $index => $lecteur) {

        if ($lecteur['id_lecteur'] == $id) {

            // Supprimer le lecteur
            unset($_SESSION['lecteurs'][$index]);

            // Réorganiser les index du tableau
            $_SESSION['lecteurs'] = array_values($_SESSION['lecteurs']);

            // Retourner à la liste
            header("Location: liste_lecteurs.php");
            exit();
        }
    }
}

// Redirection si aucun lecteur correspondant
header("Location: liste_lecteurs.php");
exit();
