<?php
require_once '../dates.php';

$lecteurs = $_SESSION['lecteurs'];

if (!isset($_SESSION['utilisateur_connecte'])) {
    header("Location: ../connexion.php");
    exit();
}
include '../menu.php';
?>


<div class="p-4 md:p-6">

    <!-- En-tête -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Gestion des lecteurs
            </h1>
            <p class="text-slate-500 text-sm">
                Retrouvez tous les lecteurs de votre bibliothèque.
            </p>
        </div>

        <button onclick="ouvrirPopup()"
            class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-700">
            <i class="fa-solid fa-plus mr-2"></i>
            Nouveau lecteur
        </button>
    </div>


    <!-- Cards des lecteurs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php foreach ($lecteurs as $lecteur): ?>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-lg hover:-translate-y-1 transition duration-300">

                <!-- Avatar -->
                <div class="flex items-center gap-4 mb-5">

                    

                    <div>
                        <p class="font-bold text-red-800 text-2xl">
                            <?= htmlspecialchars($lecteur['prenom'] . ' ' . $lecteur['nom']) ?>
                        </p>

                    </div>

                </div>

                <!-- Informations -->
                <div class="space-y-3 text-sm text-slate-600">

                    <p>
                        <i class="fa-solid fa-envelope text-black w-5"></i>
                        <?= htmlspecialchars($lecteur['email']) ?>
                    </p>

                    <p>
                        <i class="fa-solid fa-phone text-black w-5"></i>
                        <?= htmlspecialchars($lecteur['telephone']) ?>
                    </p>

                    <p>
                        <i class="fa-solid fa-location-dot text-black w-5"></i>
                        <?= htmlspecialchars($lecteur['adresse']) ?>
                    </p>

                </div>

                <!-- Actions -->
                <div class="flex justify-end gap-3 mt-5 pt-4">

                    <a href="mod_lecteur.php?id=<?= $lecteur['id_lecteur'] ?>"
                        class="text-blue-600 hover:text-blue-800">
                        Modifier
                    </a>

                    <a href="sup_lecteur.php?id=<?= $lecteur['id_lecteur'] ?>"
                        class="text-red-600 hover:text-red-800"
                        onclick="return confirm('Voulez-vous supprimer ce lecteur ?');">
                        Supprimer
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (empty($lecteurs)): ?>
            <div class="col-span-full bg-white rounded-xl p-10 text-center text-slate-400">
                <i class="fa-solid fa-users text-4xl mb-3"></i>
                <p>Aucun lecteur enregistré.</p>
            </div>
        <?php endif; ?>

    </div>

</div>


<!-- Popup Nouveau lecteur -->
<div id="popupLecteur"
    class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-xl p-6">

        <!-- En-tête -->
        <div class="flex justify-between items-center mb-6">

            <div>
                <h2 class="text-2xl font-bold text-red-800">
                    Nouveau lecteur
                </h2>

                <p class="text-sm text-slate-500">
                    Ajouter un lecteur à la bibliothèque.
                </p>
            </div>

            <button type="button" onclick="fermerPopup()"
                class="text-slate-500 hover:text-red-700 text-2xl">
                &times;
            </button>

        </div>

        <!-- Formulaire -->
        <form action="A_lecteur.php" method="POST">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2 text-slate-700 font-medium">
                        Nom
                    </label>

                    <input type="text" name="nom" required
                        placeholder="Ex : Diallo"
                        class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
                </div>

                <div>
                    <label class="block mb-2 text-slate-700 font-medium">
                        Prénom
                    </label>

                    <input type="text" name="prenom" required
                        placeholder="Ex : Awa"
                        class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
                </div>

            </div>

            <div class="mt-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Adresse email
                </label>

                <input type="email" name="email" required
                    placeholder="Ex : awa@gmail.com"
                    class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
            </div>

            <div class="mt-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Téléphone
                </label>

                <input type="tel" name="telephone" required
                    placeholder="Ex : 770000000"
                    class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
            </div>

            <div class="mt-4 mb-6">
                <label class="block mb-2 text-slate-700 font-medium">
                    Adresse
                </label>

                <input type="text" name="adresse" required
                    placeholder="Ex : Dakar"
                    class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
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
        document.getElementById('popupLecteur').classList.remove('hidden');
    }

    function fermerPopup() {
        document.getElementById('popupLecteur').classList.add('hidden');
    }
</script>


</main>
</div>
</div>
</body>
</html>


