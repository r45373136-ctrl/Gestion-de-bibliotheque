
<?php
include '../dates.php';

// Initialisation des variables
$libelle = "";
$description = "";
$erreurs = [];

if (isset($_POST['ajouter'])) {

    $libelle = trim($_POST['libelle']);
    $description = trim($_POST['description']);

    // Vérifier les champs vides
    if (empty($libelle)) {
        $erreurs[] = "Le libellé est obligatoire.";
    }

    // Vérifier si la catégorie existe déjà
    foreach ($_SESSION['categories'] as $categorie) {
        if (strtolower($categorie['libelle']) == strtolower($libelle)) {
            $erreurs[] = "Cette catégorie existe déjà.";
            break;
        }
    }

    // Enregistrement de la catégorie
    if (empty($erreurs)) {

        $nouvelleCategorie = [
            "id_categorie" => count($_SESSION['categories']) + 1,
            "libelle" => $libelle,
            "description" => $description
        ];

        $_SESSION['categories'][] = $nouvelleCategorie;

       
    }
}
?>

<?php include '../menu.php'; ?>

<div class="p-4 md:p-6">

    <!-- Titre -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Ajouter une catégorie
        </h1>

        <p class="text-slate-500 text-sm mt-1">
            Enregistrez une nouvelle catégorie de livres.
        </p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-xl shadow-sm p-6 max-w-xl">

        <?php if (!empty($erreurs)) { ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">

                <?php foreach ($erreurs as $erreur) { ?>
                    <p><?= htmlspecialchars($erreur) ?></p>
                <?php } ?>

            </div>
        <?php } ?>

        <form method="POST" action="liste_categories">

            <!-- Libellé -->
            <div class="mb-5">
                <label class="block text-slate-700 font-medium mb-2">
                    Libellé de la catégorie
                </label>

                <input
                    type="text"
                    name="libelle"
                    value="<?= htmlspecialchars($libelle) ?>"
                    placeholder="Exemple : Littérature"
                    class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"
                >
            </div>

            <!-- Description -->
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

                <a href="liste_categorie.php"
                   class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                    Annuler
                </a>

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

</main>
</div>
</div>
</body>
</html>
