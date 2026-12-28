<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['utilisateurs'])) {
    $_SESSION['utilisateurs'] = [
        [
            "id_utilisateur" => 1,
            "nom" => "Diallo",
            "prenom" => "Admin",
            "login" => "admin",
            "mot_de_passe" => password_hash("admin123", PASSWORD_DEFAULT),
            "role" => "Administrateur"
        ]
    ];
}


if (!isset($_SESSION['categories'])) {
    $_SESSION['categories'] = [
        ["id_categorie" => 1, "libelle" => "Romans"],
        ["id_categorie" => 2, "libelle" => "Informatique"],
        ["id_categorie" => 3, "libelle" => "Histoire"],
        ["id_categorie" => 4, "libelle" => "Sciences"]
    ];
}


if (!isset($_SESSION['livres'])) {
    $_SESSION['livres'] = [
        [
            "id_livre" => 1,
            "titre" => "Les Misérables",
            "auteur" => "Victor Hugo",
            "editeur" => "Gallimard",
            "annee_publication" => 1862,
            "quantite_totale" => 5,
            "quantite_disponible" => 4,
            "id_categorie" => 1
        ],
        [
            "id_livre" => 2,
            "titre" => "Python pour tous",
            "auteur" => "Charles Severance",
            "editeur" => "Open Book",
            "annee_publication" => 2016,
            "quantite_totale" => 3,
            "quantite_disponible" => 3,
            "id_categorie" => 2
        ]
    ];
}


if (!isset($_SESSION['lecteurs'])) {
    $_SESSION['lecteurs'] = [
        [
            "id_lecteur" => 1,
            "nom" => "Diop",
            "prenom" => "Awa",
            "email" => "awa@gmail.com",
            "telephone" => "770000001",
            "adresse" => "Dakar"
        ],
        [
            "id_lecteur" => 2,
            "nom" => "Fall",
            "prenom" => "Pape",
            "email" => "pape@gmail.com",
            "telephone" => "770000002",
            "adresse" => "Thiès"
        ]
    ];
}


if (!isset($_SESSION['emprunts'])) {
    $_SESSION['emprunts'] = [];
}

