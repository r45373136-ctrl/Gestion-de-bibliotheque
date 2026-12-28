<?php
require_once '../dates.php';

$id = $_GET['id'] ?? $_POST['id'] ?? null;
$livreTrouve = false;
$indexLivre = null;

// Rechercher le livre à modifier
if ($id !== null) {
    foreach ($_SESSION['livres'] as $index => $livre) {
        if ($livre['id_livre'] == $id) {
            $livreTrouve = true;
            $indexLivre = $index;
            break;
        }
    }
}

if (!$livreTrouve) {
    header("Location: liste_livres.php");
    exit();
}

// Enregistrer les modifications
if (isset($_POST['modifier'])) {

    $_SESSION['livres'][$indexLivre]['titre'] = trim($_POST['titre']);
    $_SESSION['livres'][$indexLivre]['auteur'] = trim($_POST['auteur']);
    $_SESSION['livres'][$indexLivre]['editeur'] = trim($_POST['editeur']);
    $_SESSION['livres'][$indexLivre]['annee_publication'] = $_POST['annee'];
    $_SESSION['livres'][$indexLivre]['quantite_totale'] = (int) $_POST['quantite'];

    // Vérifier que la quantité disponible ne dépasse pas la quantité totale
    $disponible = $_SESSION['livres'][$indexLivre]['quantite_disponible'];

    if ($disponible > $_POST['quantite']) {
        $_SESSION['livres'][$indexLivre]['quantite_disponible'] = (int) $_POST['quantite'];
    }

    $_SESSION['livres'][$indexLivre]['id_categorie'] = (int) $_POST['id_categorie'];

    header("Location: liste_livres.php");
    exit();
}

$livre = $_SESSION['livres'][$indexLivre];

include '../menu.php';
?>

<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-sm p-6 mt-6">

    <h1 class="text-2xl font-bold text-slate-800 mb-2">
        Modifier un livre
    </h1>

    <p class="text-slate-500 mb-6">
        Modifiez les informations de ce livre.
    </p>

    <form method="POST" action="mod_livre.php">

        <input type="hidden" name="id"
            value="<?= $livre['id_livre'] ?>">

        <div class="mb-4">
            <label class="block mb-2 font-medium">Titre du livre</label>
            <input type="text" name="titre" required
                value="<?= htmlspecialchars($livre['titre']) ?>"
                class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Auteur</label>
            <input type="text" name="auteur" required
                value="<?= htmlspecialchars($livre['auteur']) ?>"
                class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Éditeur</label>
            <input type="text" name="editeur" required
                value="<?= htmlspecialchars($livre['editeur']) ?>"
                class="w-full border rounded-lg p-3">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="block mb-2 font-medium">Année de publication</label>
                <input type="number" name="annee" required
                    value="<?= $livre['annee_publication'] ?>"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">Quantité totale</label>
                <input type="number" name="quantite" min="1" required
                    value="<?= $livre['quantite_totale'] ?>"
                    class="w-full border rounded-lg p-3">
            </div>

        </div>

        <div class="mt-4 mb-6">
            <label class="block mb-2 font-medium">Catégorie</label>

            <select name="id_categorie" required
                class="w-full border rounded-lg p-3 bg-white">

                <?php foreach ($_SESSION['categories'] as $categorie): ?>
                    <option value="<?= $categorie['id_categorie'] ?>"
                        <?= $livre['id_categorie'] == $categorie['id_categorie'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categorie['libelle']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="flex justify-end gap-3">

            <a href="liste_livres.php"
                class="bg-slate-200 text-slate-700 px-5 py-3 rounded-lg">
                Annuler
            </a>

            <button type="submit" name="modifier"
                class="bg-red-800 text-white px-5 py-3 rounded-lg hover:bg-red-700">
                Enregistrer les modifications
            </button>

        </div>

    </form>
</div>

</main>
</div>
</div>
</body>
</html>
