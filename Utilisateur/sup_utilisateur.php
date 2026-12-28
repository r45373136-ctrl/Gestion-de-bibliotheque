<?php
require_once '../dates.php';

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['utilisateurs'] as $index => $utilisateur) {

        if ($utilisateur['id_utilisateur'] == $id) {

            // Empêcher la suppression du dernier administrateur
            if ($utilisateur['role'] == "Administrateur") {

                $nombreAdministrateurs = 0;

                foreach ($_SESSION['utilisateurs'] as $u) {

                    if ($u['role'] == "Administrateur") {
                        $nombreAdministrateurs++;
                    }
                }

                if ($nombreAdministrateurs <= 1) {
                    header("Location: liste_utilisateurs.php");
                    exit();
                }
            }

            // Supprimer l'utilisateur
            unset($_SESSION['utilisateurs'][$index]);

            // Réorganiser les index
            $_SESSION['utilisateurs'] = array_values($_SESSION['utilisateurs']);

            break;
        }
    }
}

// Retourner à la liste
header("Location: liste_utilisateurs.php");
exit();
