<?php
require_once '../dates.php';

if (isset($_POST['ajouter'])) {

    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $login = trim($_POST['login']);
    $motDePasse = $_POST['mot_de_passe'];
    $role = $_POST['role'];

    // Vérifier si le login existe déjà
    $loginExiste = false;

    foreach ($_SESSION['utilisateurs'] as $utilisateur) {

        if (strtolower($utilisateur['login']) == strtolower($login)) {
            $loginExiste = true;
            break;
        }
    }

    // Vérifier les informations
    if (
        !empty($nom) &&
        !empty($prenom) &&
        !empty($login) &&
        !empty($motDePasse) &&
        in_array($role, ['Administrateur', 'Bibliothécaire']) &&
        !$loginExiste
    ) {

        // Créer le nouvel utilisateur
        $nouvelUtilisateur = [
            "id_utilisateur" => empty($_SESSION['utilisateurs'])
                ? 1
                : max(array_column($_SESSION['utilisateurs'], 'id_utilisateur')) + 1,

            "nom" => $nom,
            "prenom" => $prenom,
            "login" => $login,
            "mot_de_passe" => password_hash($motDePasse, PASSWORD_DEFAULT),
            "role" => $role
        ];

        // Ajouter dans la session
        $_SESSION['utilisateurs'][] = $nouvelUtilisateur;
    }

    header("Location: liste_utilisateurs.php");
    exit();
}

header("Location: liste_utilisateurs.php");
exit();
