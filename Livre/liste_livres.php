<?php
require_once '../dates.php';

$livres = $_SESSION['livres'];

if (!isset($_SESSION['utilisateur_connecte'])) {
    header("Location: ../connexion.php");
    exit();
}

include '../menu.php';
?>

<div class="p-4 md:p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Liste des livres
            </h1>
            <p class="text-slate-500 text-sm">
                Gérez les livres de votre bibliothèque.
            </p>
        </div>

        <button onclick="ouvrirPopup()"
            class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-700">
            <i class="fa-solid fa-plus mr-2"></i>
            Nouveau livre
        </button>
    </div>

    <!-- Tableau des livres -->
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

        <table class="w-full text-left min-w-[900px]">

            <thead class="bg-slate-100 text-red-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Titre</th>
                    <th class="p-4">Auteur</th>
                    <th class="p-4">Éditeur</th>
                    <th class="p-4">Année</th>
                    <th class="p-4">Quantité</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($livres as $livre): ?>
                    <tr class="border-t hover:bg-slate-50">

                        <td class="p-4"><?= $livre['id_livre'] ?></td>
                        <td class="p-4 font-medium"><?= htmlspecialchars($livre['titre']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($livre['auteur']) ?></td>
                        <td class="p-4"><?= htmlspecialchars($livre['editeur']) ?></td>
                        <td class="p-4"><?= $livre['annee_publication'] ?></td>
                        <td class="p-4">
                            <?= $livre['quantite_disponible'] ?> /
                            <?= $livre['quantite_totale'] ?>
                        </td>

                        <td class="p-4">
                            <a href="mod_livre.php?id=<?= $livre['id_livre'] ?>"
                                class="text-blue-600 mr-3">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            <a href="sup_livre.php?id=<?= $livre['id_livre'] ?>"
                                class="text-red-600"
                                onclick="return confirm('Voulez-vous supprimer ce livre ?');">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>

                <?php if (empty($livres)): ?>
                    <tr>
                        <td colspan="7" class="p-6 text-center text-slate-400">
                            Aucun livre enregistré.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>



<!-- Fond de la popup -->
<div id="popupLivre"
    class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <!-- Contenu -->
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl p-6">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-slate-800">
                Nouveau livre
            </h2>

            <button onclick="fermerPopup()"
                class="text-slate-500 hover:text-red-700 text-2xl">
                &times;
            </button>
        </div>

        <form action="A_livre.php" method="POST">

            <div class="mb-4">
                <label class="block mb-2 font-medium">Titre du livre</label>
                <input type="text" name="titre" required
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2 font-medium">Auteur</label>
                    <input type="text" name="auteur" required
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Éditeur</label>
                    <input type="text" name="editeur" required
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Année de publication</label>
                    <input type="number" name="annee" required
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Quantité totale</label>
                    <input type="number" name="quantite" min="1" required
                        class="w-full border rounded-lg p-3">
                </div>

            </div>

            <div class="mt-4 mb-6">
                <label class="block mb-2 font-medium">Catégorie</label>

                <select name="id_categorie" required
                    class="w-full border rounded-lg p-3 bg-white">

                    <option value="">Choisir une catégorie</option>

                    <?php foreach ($_SESSION['categories'] as $categorie): ?>
                        <option value="<?= $categorie['id_categorie'] ?>">
                            <?= htmlspecialchars($categorie['libelle']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="fermerPopup()"
                    class="bg-slate-200 text-slate-700 px-5 py-2 rounded-lg">
                    Annuler
                </button>

                <button type="submit" name="ajouter"
                    class="bg-red-800 text-white px-5 py-2 rounded-lg hover:bg-red-700">
                    Enregistrer
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    function ouvrirPopup() {
        document.getElementById('popupLivre').classList.remove('hidden');
    }

    function fermerPopup() {
        document.getElementById('popupLivre').classList.add('hidden');
    }
</script>



</main>
</div>
</div>
</body>

</html>