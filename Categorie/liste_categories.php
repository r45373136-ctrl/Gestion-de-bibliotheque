<?php
require_once '../dates.php';

$erreurs = [];
$libelle = "";
$description = "";
$ouvrirPopup = false;

if (isset($_POST['ajouter'])) {

    $libelle = trim($_POST['libelle']);
    $description = trim($_POST['description']);

    if (empty($libelle)) {
        $erreurs[] = "Le libellé est obligatoire.";
    }

    // Vérifier les doublons
    foreach ($_SESSION['categories'] as $categorie) {

        if (strtolower($categorie['libelle']) == strtolower($libelle)) {
            $erreurs[] = "Cette catégorie existe déjà.";
            break;
        }
    }

    if (empty($erreurs)) {

        $nouvelleCategorie = [
            "id_categorie" => count($_SESSION['categories']) + 1,
            "libelle" => $libelle,
            "description" => $description
        ];

        $_SESSION['categories'][] = $nouvelleCategorie;

        // header("Location: liste_categories.php");
        // exit();
        $ouvrirPopup = false;

        // Vider les champs après l'ajout
        $libelle = "";
        $description = "";
        
    }else {
        $ouvrirPopup = true;
    }


}

$categories = $_SESSION['categories'];
?>

<?php include '../menu.php'; ?>

<div class="p-4 md:p-6">

    <!-- Titre -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Gestion des catégories
            </h1>
            <p class="text-slate-500 text-sm mt-1">
                Consultez et organisez les catégories de livres.
            </p>
        </div>
        <!-- FENETRE POPUP -->
<div id="modalCategorie"
    class="<?= $ouvrirPopup ? 'flex' : 'hidden' ?> fixed inset-0 z-[100] bg-slate-900/40 backdrop-blur-sm items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg p-6">

        <!-- En-tête -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl font-bold text-slate-800">
                Nouvelle catégorie
            </h2>

            <button type="button" onclick="fermerModal()"
                class="text-slate-400 hover:text-red-700 text-xl">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <!-- Erreurs -->
        <?php if (!empty($erreurs)) { ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">

                <?php foreach ($erreurs as $erreur) { ?>
                    <p><?= htmlspecialchars($erreur) ?></p>
                <?php } ?>

            </div>
        <?php } ?>

        <!-- Formulaire -->
        <form method="POST" action="">

            <div class="mb-5">

                <label class="block text-slate-700 font-medium mb-2">
                    Libellé de la catégorie
                </label>

                <input
                    type="text"
                    name="libelle"
                    value="<?= htmlspecialchars($libelle) ?>"
                    placeholder="Exemple : Littérature"
                    class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100">

            </div>

            <div class="mb-6">

                <label class="block text-slate-700 font-medium mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Décrivez cette catégorie..."
                    class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                ><?= htmlspecialchars($description) ?></textarea>

            </div>

            <!-- Boutons -->
            <div class="flex justify-end gap-3">

                <button type="button"
                    onclick="fermerModal()"
                    class="px-4 py-2 rounded-lg border text-slate-600 hover:bg-slate-100">

                    Annuler
                </button>

                <button
                    type="submit"
                    name="ajouter"
                    class="bg-red-800 text-white px-5 py-2 rounded-lg hover:bg-red-900 transition">

                    <i class="fa-solid fa-plus mr-2"></i>
                    Enregistrer

                </button>

            </div>

        </form>

    </div>
</div>

        <button
    type="button"
    onclick="ouvrirModal()"
    class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-900 transition">

    <i class="fa-solid fa-plus mr-2"></i>
    Nouvelle catégorie

</button>
    </div>

    <!-- Tableau -->
    <div class="bg-white rounded-xl shadow-sm p-5">

        <h2 class="text-lg font-semibold text-slate-800 mb-4">
            Liste des catégories
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-100 text-red-700">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Libellé</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    <?php foreach ($categories as $categorie) { ?>

                        <tr class="hover:bg-slate-50">

                            <td class="p-3">
                                <?= $categorie['id_categorie'] ?>
                            </td>

                            <td class="p-3 font-medium text-slate-800">
                                <?= htmlspecialchars($categorie['libelle']) ?>
                            </td>

                            <td class="p-3 flex gap-3">

                                <a href="mod_categorie.php?id=<?= $categorie['id_categorie'] ?>"
                                   class="text-blue-600 hover:text-blue-800"
                                   title="Modifier">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <a href="sup_categorie.php?id=<?= $categorie['id_categorie'] ?>"
                                   class="text-red-600 hover:text-red-800"
                                   title="Supprimer"
                                   onclick="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>

                            </td>

                        </tr>

                    <?php } ?>

                    <?php if (empty($categories)) { ?>
                        <tr>
                            <td colspan="3" class="p-5 text-center text-slate-500">
                                Aucune catégorie enregistrée.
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

    const modalCategorie = document.getElementById('modalCategorie');

    function ouvrirModal() {
        modalCategorie.classList.remove('hidden');
        modalCategorie.classList.add('flex');
    }

    function fermerModal() {
        modalCategorie.classList.remove('flex');
        modalCategorie.classList.add('hidden');
    }

    // Fermer en cliquant sur l'arrière-plan
    modalCategorie.addEventListener('click', function(event) {

        if (event.target === modalCategorie) {
            fermerModal();
        }

    });

</script>
</body>
</html>
