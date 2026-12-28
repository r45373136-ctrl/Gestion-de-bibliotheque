<?php
require_once '../dates.php';

$emprunts = $_SESSION['emprunts'];
$livres = $_SESSION['livres'];
$lecteurs = $_SESSION['lecteurs'];

include '../menu.php';
?>

<div class="p-4 md:p-6">

    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Gestion des emprunts
            </h1>

            <p class="text-slate-500 text-sm">
                Suivez les emprunts de livres de votre bibliothèque.
            </p>
        </div>

        <button onclick="ouvrirPopup()"
            class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-700">
            <i class="fa-solid fa-plus mr-2"></i>
            Nouvel emprunt
        </button>

    </div>

    <!-- Tableau des emprunts -->
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-100 text-slate-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Livre</th>
                    <th class="p-4">Lecteur</th>
                    <th class="p-4">Date d'emprunt</th>
                    <th class="p-4">Retour prévu</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($emprunts as $emprunt): ?>

                    <tr class="border-b border-slate-100 hover:bg-slate-50">

                        <td class="p-4">
                            <?= $emprunt['id_emprunt'] ?>
                        </td>

                        <td class="p-4">
                            <?php
                            foreach ($livres as $livre) {
                                if ($livre['id_livre'] == $emprunt['id_livre']) {
                                    echo htmlspecialchars($livre['titre']);
                                    break;
                                }
                            }
                            ?>
                        </td>

                        <td class="p-4">
                            <?php
                            foreach ($lecteurs as $lecteur) {
                                if ($lecteur['id_lecteur'] == $emprunt['id_lecteur']) {
                                    echo htmlspecialchars($lecteur['prenom'] . ' ' . $lecteur['nom']);
                                    break;
                                }
                            }
                            ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($emprunt['date_emprunt']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($emprunt['date_retour_prevue']) ?>
                        </td>

                        <td class="p-4">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                <?= htmlspecialchars($emprunt['statut']) ?>
                            </span>
                        </td>

                        <td class="p-4">
                            <div class="flex gap-3">
                                <a href="mod_emprunt.php?id=<?= $emprunt['id_emprunt'] ?>"
                                    class="text-blue-600 hover:text-blue-800">
                                    Modifier
                                </a>

                                <a href="sup_emprunt.php?id=<?= $emprunt['id_emprunt'] ?>"
                                    class="text-red-600 hover:text-red-800"
                                    onclick="return confirm('Voulez-vous supprimer cet emprunt ?');">
                                    Supprimer
                                </a>
                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($emprunts)): ?>
                    <tr>
                        <td colspan="7" class="p-10 text-center text-black-200">
                            <i class="fa-solid fa-book-open text-2xl mb-3"></i>
                            <p>Aucun emprunt enregistré.</p>
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- Popup Nouvel emprunt -->
<div id="popupEmprunt"
    class="hidden fixed inset-0 bg-black/50 z-50 items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-xl p-6">

        <!-- En-tête -->
        <div class="flex justify-between items-center mb-6">

            <div>
                <h2 class="text-2xl font-bold text-red-800">
                    Nouvel emprunt
                </h2>

                <p class="text-sm text-slate-500">
                    Enregistrer un emprunt de livre.
                </p>
            </div>

            <button type="button" onclick="fermerPopup()"
                class="text-slate-500 hover:text-red-700 text-2xl">
                &times;
            </button>

        </div>

        <!-- Formulaire -->
        <form action="A_emprunt.php" method="POST">

            <!-- Choix du livre -->
            <div class="mb-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Livre
                </label>

                <select name="id_livre" required
                    class="w-full border border-slate-200 rounded-lg p-3">

                    <option value="">Choisir un livre</option>

                    <?php foreach ($livres as $livre): ?>

                        <?php if ($livre['quantite_disponible'] > 0): ?>

                            <option value="<?= $livre['id_livre'] ?>">
                                <?= htmlspecialchars($livre['titre']) ?>
                                (<?= $livre['quantite_disponible'] ?> disponible(s))
                            </option>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Choix du lecteur -->
            <div class="mb-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Lecteur
                </label>

                <select name="id_lecteur" required
                    class="w-full border border-slate-200 rounded-lg p-3">

                    <option value="">Choisir un lecteur</option>

                    <?php foreach ($lecteurs as $lecteur): ?>

                        <option value="<?= $lecteur['id_lecteur'] ?>">
                            <?= htmlspecialchars($lecteur['prenom'] . ' ' . $lecteur['nom']) ?>
                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Date de retour prévue -->
            <div class="mb-6">
                <label class="block mb-2 text-slate-700 font-medium">
                    Date de retour prévue
                </label>

                <input type="date" name="date_retour_prevue"
                    min="<?= date('Y-m-d') ?>" required
                    class="w-full border border-slate-200 rounded-lg p-3">
            </div>

            <!-- Boutons -->
            <div class="flex justify-end gap-3">

                <button type="button" onclick="fermerPopup()"
                    class="bg-slate-200 text-slate-700 px-5 py-3 rounded-lg">
                    Annuler
                </button>

                <button type="submit" name="ajouter"
                    class="bg-red-800 text-white px-5 py-3 rounded-lg hover:bg-red-700">
                    Enregistrer
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    function ouvrirPopup() {
        document.getElementById('popupEmprunt').classList.remove('hidden');
        document.getElementById('popupEmprunt').classList.add('flex');
    }

    function fermerPopup() {
        document.getElementById('popupEmprunt').classList.add('hidden');
        document.getElementById('popupEmprunt').classList.remove('flex');
    }
</script>


</main>
</div>
</div>
</body>
</html>
