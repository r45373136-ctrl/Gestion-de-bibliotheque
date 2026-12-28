<?php
require_once '../dates.php';

$erreurs = [];
$libelle = "";
$description = "";
$id = null;

// Récupérer l'identifiant
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

} elseif (isset($_POST['id_categorie'])) {

    $id = (int) $_POST['id_categorie'];
}

// Vérifier si la catégorie existe
$categorieTrouvee = false;

foreach ($_SESSION['categories'] as $categorie) {

    if ($categorie['id_categorie'] == $id) {

        $libelle = $categorie['libelle'];
        $description = $categorie['description'] ?? "";

        $categorieTrouvee = true;
        break;
    }
}

// Traitement de la modification
if (isset($_POST['modifier'])) {

    $libelle = trim($_POST['libelle']);
    $description = trim($_POST['description']);

    if (empty($libelle)) {

        $erreurs[] = "Le libellé est obligatoire.";

    } else {

        // Vérifier les doublons
        foreach ($_SESSION['categories'] as $categorie) {

            if (
                $categorie['id_categorie'] != $id &&
                strtolower($categorie['libelle']) == strtolower($libelle)
            ) {
                $erreurs[] = "Cette catégorie existe déjà.";
                break;
            }
        }

        if (empty($erreurs)) {

            foreach ($_SESSION['categories'] as &$categorie) {

                if ($categorie['id_categorie'] == $id) {

                    $categorie['libelle'] = $libelle;
                    $categorie['description'] = $description;

                    break;
                }
            }

            unset($categorie);

            header("Location: liste_categories.php");
            exit();
        }
    }
}

if (!$categorieTrouvee) {
    die("Catégorie introuvable.");
}
?>

<?php include '../menu.php'; ?>

<div class="p-4 md:p-6">

    <!-- En-tête -->
    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-800">
            Modifier une catégorie
        </h1>

        <p class="text-slate-500 text-sm mt-1">
            Modifiez les informations de votre catégorie.
        </p>

    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-2xl shadow-sm p-6 max-w-2xl">

        <?php if (!empty($erreurs)) { ?>

            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">

                <?php foreach ($erreurs as $erreur) { ?>
                    <p><?= htmlspecialchars($erreur) ?></p>
                <?php } ?>

            </div>

        <?php } ?>

        <form method="POST" action="">

            <input type="hidden" name="id_categorie"
                value="<?= htmlspecialchars((string)$id) ?>">

            <!-- Libellé -->
            <div class="mb-5">

                <label class="block text-slate-700 font-medium mb-2">
                    Libellé de la catégorie
                </label>

                <input
                    type="text"
                    name="libelle"
                    value="<?= htmlspecialchars($libelle) ?>"
                    placeholder="Exemple : Mathématiques"
                    required
                    class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100">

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
                    class="w-full border border-slate-300 rounded-lg p-3 outline-none focus:border-red-800 focus:ring-2 focus:ring-red-100"><?= htmlspecialchars($description) ?></textarea>

            </div>

            <!-- Boutons -->
            <div class="flex justify-end gap-3">

                <a href="liste_categories.php"
                   class="px-5 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 transition">

                    Annuler

                </a>

                <button
                    type="submit"
                    name="modifier"
                    class="bg-red-800 text-white px-5 py-2 rounded-lg hover:bg-red-900 transition">

                    <i class="fa-solid fa-floppy-disk mr-2"></i>
                    Enregistrer les modifications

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