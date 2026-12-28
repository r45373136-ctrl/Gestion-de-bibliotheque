<?php
$page = basename($_SERVER['PHP_SELF']);
$base = '/';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion Bibliothèque</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">

    <!-- Police Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">


    <style>
        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Poppins', sans-serif;
            color: black;
        }

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F8FAFC]">

    <div id="overlay"
        class="fixed inset-0 bg-black/50 z-40 hidden md:hidden">
    </div>

    <div class="flex">

        <!-- SIDEBAR -->
        <aside id="sidebar"
            class="fixed left-0 top-0 z-50 w-64 md:w-[20%] h-screen bg-[#991B1B]
            transform -translate-x-full md:translate-x-0
            transition-transform duration-300">

            <div class="ml-7 mt-6">
                <p class="text-white font-bold text-3xl">
                    BIBLIO
                </p>

                <p class="text-white text-sm">
                    Gestion de bibliothèque
                </p>
            </div>

            <ul class="space-y-3 mx-auto flex flex-col items-center mt-10">

                <!-- DASHBOARD -->
                <li>
                    <a href="<?= $base ?>index.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'index.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">

                        <i class="fa-solid fa-gauge"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                </li>

                <!-- LIVRES -->
                <li>
                    <a href="<?= $base ?>Livre/liste_livres.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'liste_livres.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">

                        <i class="fa-solid fa-book"></i>
                        <span class="font-medium">Livres</span>
                    </a>
                </li>

                <!-- CATEGORIES -->
                <li>
                    <a href="<?= $base ?>Categorie/liste_categories.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'liste_categories.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">

                        <i class="fa-solid fa-layer-group"></i>
                        <span class="font-medium">Catégories</span>
                    </a>
                </li>

                <!-- LECTEURS -->
                <li>
                    <a href="<?= $base ?>Lecteur/liste_lecteurs.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'liste_lecteurs.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">

                        <i class="fa-solid fa-users"></i>
                        <span class="font-medium">Lecteurs</span>
                    </a>
                </li>

                <!-- EMPRUNTS -->
                <li>
                    <a href="<?= $base ?>Emprunt/liste_emprunts.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'liste_emprunts.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">

                        <i class="fa-solid fa-book-open"></i>
                        <span class="font-medium">Emprunts</span>
                    </a>
                </li>

                <!-- RETOURS -->
                <li>
                    <a href="<?= $base ?>Retour/liste_retours.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'liste_retours.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">

                        <i class="fa-solid fa-rotate-left"></i>
                        <span class="font-medium">Retours</span>
                    </a>
                </li>

                <!-- UTILISATEURS -->
                <li>
                    <a href="<?= $base ?>Utilisateur/liste_utilisateurs.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'liste_utilisateurs.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">
                        <i class="fa-solid fa-user-gear"></i>
                        <span class="font-medium">Utilisateurs</span>
                    </a>
                </li>

                <li>
                    <a href="<?= $base ?>deconnexion.php"
                        class="rounded p-2 w-52 flex items-center gap-3
                        <?= $page == 'deconnexion.php' ? 'bg-white text-[#991B1B]' : 'text-white hover:bg-red-700' ?>
                        transition duration-300">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Déconnexion</span>

                    </a>
                </li>

            </ul>

        </aside>

        <!-- CONTENU PRINCIPAL -->
        <div class="w-full md:w-[80%] md:ml-[20%] min-w-0 min-h-screen">

            <!-- HEADER -->
            <header class="bg-white fixed top-0 right-0 w-full md:w-[80%]
                h-[50px] shadow-lg flex items-center justify-between z-30">

                <div class="w-full flex items-center justify-between px-3 gap-2">

                    <!-- BOUTON MOBILE -->
                    <button id="menuBtn"
                        class="md:hidden text-[#991B1B] text-2xl"
                        aria-label="Ouvrir le menu">

                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <!-- RECHERCHE -->
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass
                            absolute left-3 top-1/2 -translate-y-1/2 text-sm">
                        </i>

                        <input type="search"
                            placeholder="Rechercher..."
                            class="border border-gray-300 w-40 sm:w-52 md:w-65
                            rounded-sm pl-10">
                    </div>

                    <!-- PROFIL -->
                    <div class="flex items-center gap-3">

                        <div class="w-8 h-8 rounded-full border-2
                            border-[#991B1B] bg-gray-200
                            flex items-center justify-center">

                            <i class="fa-solid fa-user text-[#991B1B]"></i>
                        </div>

                        <p class="text-xs">Mon Profil</p>

                        <i class="fa-solid fa-chevron-down text-xs"></i>

                    </div>

                </div>

            </header>

            <!-- MENU MOBILE -->
            <div id="mobileMenu"
                class="hidden md:hidden fixed top-[50px] left-0
                w-[70%] bg-[#991B1B]/95 shadow-lg z-40 p-4">

                <ul class="flex flex-col gap-2">

                    <li>
                        <a href="<?= $base ?>index.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-gauge mr-3"></i>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>Livre/liste_livres.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-book mr-3"></i>
                            Livres
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>Categorie/liste_categories.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-layer-group mr-3"></i>
                            Catégories
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>Lecteur/liste_lecteurs.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-users mr-3"></i>
                            Lecteurs
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>Emprunt/liste_emprunts.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-book-open mr-3"></i>
                            Emprunts
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>Retour/liste_retours.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-rotate-left mr-3"></i>
                            Retours
                        </a>
                    </li>

                    <li>
                        <a href="<?= $base ?>Utilisateur/liste_utilisateurs.php"
                            class="block p-3 rounded text-white hover:bg-red-700">
                            <i class="fa-solid fa-user-gear mr-3"></i>
                            Utilisateurs
                        </a>
                    </li>

                    <a href="<?= $base ?>deconnexion.php"
                        class="block p-3 rounded text-white hover:bg-red-700">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Déconnexion</span>

                    </a>

                </ul>
            </div>

            <!-- LE CONTENU DE CHAQUE PAGE COMMENCE ICI -->
            <main class="pt-16 ml-3 mr-3 min-w-0">




                <script>
                    const menuBtn = document.getElementById('menuBtn');
                    const mobileMenu = document.getElementById('mobileMenu');
                    const overlay = document.getElementById('overlay');

                    menuBtn.addEventListener('click', function() {

                        mobileMenu.classList.toggle('hidden');
                        overlay.classList.toggle('hidden');

                        const menuOuvert = !mobileMenu.classList.contains('hidden');

                        menuBtn.innerHTML = menuOuvert ?
                            '<i class="fa-solid fa-xmark"></i>' :
                            '<i class="fa-solid fa-bars"></i>';
                    });

                    overlay.addEventListener('click', function() {
                        mobileMenu.classList.add('hidden');
                        overlay.classList.add('hidden');

                        menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
                    });

                    mobileMenu.querySelectorAll('a').forEach(function(lien) {
                        lien.addEventListener('click', function() {
                            mobileMenu.classList.add('hidden');
                            overlay.classList.add('hidden');
                        });
                    });

                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape') {
                            mobileMenu.classList.add('hidden');
                            overlay.classList.add('hidden');

                            menuBtn.innerHTML = '<i class="fa-solid fa-bars"></i>';
                        }
                    });
                </script>