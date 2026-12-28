<?php
require_once '../dates.php';

if (isset($_POST['ajouter'])) {

    $nouveauLivre = [
        "id_livre" => empty($_SESSION['livres'])
            ? 1
            : max(array_column($_SESSION['livres'], 'id_livre')) + 1,

        "titre" => $_POST['titre'],
        "auteur" => $_POST['auteur'],
        "editeur" => $_POST['editeur'],
        "annee_publication" => $_POST['annee'],
        "quantite_totale" => (int) $_POST['quantite'],
        "quantite_disponible" => (int) $_POST['quantite'],
        "id_categorie" => (int) $_POST['id_categorie']
    ];

    $_SESSION['livres'][] = $nouveauLivre;

    header("Location: liste_livres.php");
    exit();
}