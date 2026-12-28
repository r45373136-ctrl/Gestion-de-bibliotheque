<?php
include 'dates.php';

// Calcul des statistiques
$totalLivres = 0;
$livresDisponibles = 0;

foreach ($_SESSION['livres'] as $livre) {
    $totalLivres += $livre['quantite_totale'];
    $livresDisponibles += $livre['quantite_disponible'];
}

$totalLecteurs = count($_SESSION['lecteurs']);
$totalCategories = count($_SESSION['categories']);

$empruntsEnCours = 0;
$totalEmprunts = count($_SESSION['emprunts']);

foreach ($_SESSION['emprunts'] as $emprunt) {
    if ($emprunt['statut'] == 'En cours') {
        $empruntsEnCours++;
    }
}

if (!isset($_SESSION['utilisateur_connecte'])) {
    header("Location: connexion.php");
    exit();
}

?>

<?php include 'menu.php'; ?>

<div class="p-4 md:p-6">

    <!-- Titre -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Tableau de bord
        </h1>
        <p class="text-slate-500 mt-1">
            Bienvenue dans votre espace de gestion de bibliothèque.
        </p>
    </div>

    <!-- Cartes statistiques -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Livres -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100 transition-all duration-300 ease-in-out
hover:-translate-y-2 hover:scale-[1.02] hover:shadow-xl cursor-pointer">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-slate-500 text-sm">Livres disponibles</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= $livresDisponibles ?>
                    </h2>
                </div>
                <div class="bg-red-100 text-red-800 p-4 rounded-xl">
                    <i class="fa-solid fa-book text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Lecteurs -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100 transition-all duration-300 ease-in-out
hover:-translate-y-2 hover:scale-[1.02] hover:shadow-xl cursor-pointer">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-slate-500 text-sm">Lecteurs inscrits</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= $totalLecteurs ?>
                    </h2>
                </div>
                <div class="bg-blue-100 text-blue-700 p-4 rounded-xl">
                    <i class="fa-solid fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Emprunts -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100 transition-all duration-300 ease-in-out
hover:-translate-y-2 hover:scale-[1.02] hover:shadow-xl cursor-pointer">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-slate-500 text-sm">Emprunts en cours</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= $empruntsEnCours ?>
                    </h2>
                </div>
                <div class="bg-green-100 text-green-700 p-4 rounded-xl">
                    <i class="fa-solid fa-book-open text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Catégories -->
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-100 transition-all duration-300 ease-in-out
hover:-translate-y-2 hover:scale-[1.02] hover:shadow-xl cursor-pointer">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-slate-500 text-sm">Catégories</p>
                    <h2 class="text-3xl font-bold text-slate-800 mt-2">
                        <?= $totalCategories ?>
                    </h2>
                </div>
                <div class="bg-orange-100 text-orange-700 p-4 rounded-xl">
                    <i class="fa-solid fa-layer-group text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- Partie inférieure -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mt-8">

        <!-- Catégories -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-lg font-bold text-slate-800 mb-5">
                Catégories de livres
            </h2>

            <?php foreach ($_SESSION['categories'] as $categorie): ?>

                <div class="mb-4">
                    <div class="flex justify-between text-sm mb-2">
                        <span class="text-slate-700">
                            <?= htmlspecialchars($categorie['libelle']) ?>
                        </span>
                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-red-800 h-2 rounded-full w-1/2"></div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>

        <!-- Résumé des emprunts -->
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="text-lg font-bold text-slate-800 mb-5">
                Résumé des emprunts
            </h2>

            <div class="flex justify-between items-center border-b py-4">
                <span class="text-slate-600">Total des emprunts</span>
                <span class="font-bold text-slate-800">
                    <?= $totalEmprunts ?>
                </span>
            </div>

            <div class="flex justify-between items-center border-b py-4">
                <span class="text-slate-600">Emprunts en cours</span>
                <span class="font-bold text-green-600">
                    <?= $empruntsEnCours ?>
                </span>
            </div>

            <div class="flex justify-between items-center py-4">
                <span class="text-slate-600">Emprunts retournés</span>
                <span class="font-bold text-blue-600">
                    <?= $totalEmprunts - $empruntsEnCours ?>
                </span>
            </div>
        </div>

    </div>


    <!-- Tableau des livres -->
    <div class="bg-white rounded-xl shadow-sm p-5 mt-6">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-xl font-bold text-slate-800">
                Liste des livres
            </h2>

            <a href="livres/ajout_livre.php"
                class="bg-red-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-900">
                + Ajouter un livre
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Titre</th>
                        <th class="p-3">Auteur</th>
                        <th class="p-3">Éditeur</th>
                        <th class="p-3">Année</th>
                        <th class="p-3">Quantité</th>
                        <th class="p-3">Disponibilité</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <?php foreach ($_SESSION['livres'] as $livre) { ?>

                        <tr class="hover:bg-slate-50">

                            <td class="p-3">
                                <?= $livre['id_livre'] ?>
                            </td>

                            <td class="p-3 font-medium text-slate-800">
                                <?= htmlspecialchars($livre['titre']) ?>
                            </td>

                            <td class="p-3">
                                <?= htmlspecialchars($livre['auteur']) ?>
                            </td>

                            <td class="p-3">
                                <?= htmlspecialchars($livre['editeur']) ?>
                            </td>

                            <td class="p-3">
                                <?= $livre['annee_publication'] ?>
                            </td>

                            <td class="p-3">
                                <?= $livre['quantite_totale'] ?>
                            </td>

                            <td class="p-3">
                                <?php if ($livre['quantite_disponible'] > 0) { ?>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                        <?= $livre['quantite_disponible'] ?> disponible(s)
                                    </span>
                                <?php } else { ?>
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                        Indisponible
                                    </span>
                                <?php } ?>
                            </td>

                        </tr>

                    <?php } ?>

                    <?php if (empty($_SESSION['livres'])) { ?>
                        <tr>
                            <td colspan="7" class="p-5 text-center text-slate-500">
                                Aucun livre enregistré.
                            </td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </div>


</div>
</main>
</div>
</div>

<script>

</script>
</body>

</html>