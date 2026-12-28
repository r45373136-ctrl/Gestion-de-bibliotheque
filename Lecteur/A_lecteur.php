<?php
require_once '../dates.php';

if (isset($_POST['ajouter'])) {

    $nouveauLecteur = [
        "id_lecteur" => empty($_SESSION['lecteurs'])
            ? 1
            : max(array_column($_SESSION['lecteurs'], 'id_lecteur')) + 1,

        "nom" => trim($_POST['nom']),
        "prenom" => trim($_POST['prenom']),
        "email" => trim($_POST['email']),
        "telephone" => trim($_POST['telephone']),
        "adresse" => trim($_POST['adresse'])
    ];

    $_SESSION['lecteurs'][] = $nouveauLecteur;

    header("Location: liste_lecteurs.php");
    exit();
}
