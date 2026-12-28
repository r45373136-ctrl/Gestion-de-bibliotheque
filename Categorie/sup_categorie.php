<?php
require_once '../dates.php';

// Vérifier si l'identifiant existe
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Rechercher la catégorie
    foreach ($_SESSION['categories'] as $index => $categorie) {

        if ($categorie['id_categorie'] == $id) {

            // Supprimer la catégorie
            unset($_SESSION['categories'][$index]);

            // Réorganiser les indices du tableau
            $_SESSION['categories'] = array_values($_SESSION['categories']);

            // Retourner à la liste
            header("Location: liste_categories.php");
            exit();
        }
    }
}

// Si la catégorie n'existe pas
header("Location: liste_categories.php");
exit();
