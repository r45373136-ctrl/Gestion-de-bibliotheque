<?php
require_once '../dates.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['emprunts'] as $index => $emprunt) {

        if ($emprunt['id_emprunt'] == $id) {

            // Vérifier si l'emprunt est encore en cours
            if ($emprunt['statut'] == "En cours") {

                // Rendre le livre disponible
                foreach ($_SESSION['livres'] as $indexLivre => $livre) {

                    if ($livre['id_livre'] == $emprunt['id_livre']) {

                        $_SESSION['livres'][$indexLivre]['quantite_disponible']++;

                        break;
                    }
                }
            }

            // Supprimer l'emprunt
            unset($_SESSION['emprunts'][$index]);

            // Réorganiser les index
            $_SESSION['emprunts'] = array_values($_SESSION['emprunts']);

            break;
        }
    }
}

// Retourner à la liste des emprunts
header("Location: liste_emprunts.php");
exit();
