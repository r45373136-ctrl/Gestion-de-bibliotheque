<?php
require_once '../dates.php';

if (isset($_POST['ajouter'])) {

    $idLivre = (int) $_POST['id_livre'];
    $idLecteur = (int) $_POST['id_lecteur'];
    $dateRetour = $_POST['date_retour_prevue'];

    $indexLivre = null;
    $livreTrouve = false;
    $lecteurTrouve = false;

    // Vérifier que le livre existe et qu'il est disponible
    foreach ($_SESSION['livres'] as $index => $livre) {

        if ($livre['id_livre'] == $idLivre) {

            $indexLivre = $index;
            $livreTrouve = true;
            break;
        }
    }

    // Vérifier que le lecteur existe
    foreach ($_SESSION['lecteurs'] as $lecteur) {

        if ($lecteur['id_lecteur'] == $idLecteur) {
            $lecteurTrouve = true;
            break;
        }
    }

    // Vérifier les informations avant l'enregistrement
    if (
        $livreTrouve &&
        $lecteurTrouve &&
        $_SESSION['livres'][$indexLivre]['quantite_disponible'] > 0 &&
        !empty($dateRetour) &&
        $dateRetour >= date('Y-m-d')
    ) {

        $nouvelEmprunt = [
            "id_emprunt" => empty($_SESSION['emprunts'])
                ? 1
                : max(array_column($_SESSION['emprunts'], 'id_emprunt')) + 1,

            "date_emprunt" => date('Y-m-d'),
            "date_retour_prevue" => $dateRetour,
            "date_retour_effective" => null,
            "statut" => "En cours",
            "id_livre" => $idLivre,
            "id_lecteur" => $idLecteur,
            "id_utilisateur" => 1
        ];

        // Ajouter l'emprunt
        $_SESSION['emprunts'][] = $nouvelEmprunt;

        // Diminuer la quantité disponible du livre
        $_SESSION['livres'][$indexLivre]['quantite_disponible']--;

    }

    header("Location: liste_emprunts.php");
    exit();
}

header("Location: liste_emprunts.php");
exit();
