<?php
require_once '../dates.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['livres'] as $index => $livre) {

        if ($livre['id_livre'] == $id) {

            unset($_SESSION['livres'][$index]);

            $_SESSION['livres'] = array_values($_SESSION['livres']);

            header("Location: liste_livres.php");
            exit();
        }
    }
}

header("Location: liste_livres.php");
exit();
