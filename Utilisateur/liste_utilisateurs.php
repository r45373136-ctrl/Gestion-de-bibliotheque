<?php
require_once '../dates.php';

$utilisateurs = $_SESSION['utilisateurs'];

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
                Gestion des utilisateurs
            </h1>

            <p class="text-slate-500 text-sm">
                Gérez les utilisateurs de votre bibliothèque.
            </p>
        </div>

        <button onclick="ouvrirPopup()"
            class="bg-red-800 text-white px-4 py-2 rounded-lg hover:bg-red-700">
            <i class="fa-solid fa-plus mr-2"></i>
            Nouvel utilisateur
        </button>

    </div>

    

<!-- Cards des utilisateurs -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

    <?php foreach ($utilisateurs as $utilisateur): ?>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-lg hover:-translate-y-1 transition duration-300">

            <!-- Avatar et nom -->
            <div class="flex items-center gap-4 mb-5">

                

                <div>
                    <h4 class="font-bold text-red-800 text-lg">
                        <?= htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']) ?>
                    </h4>
                    
                </div>
                <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full">
                    <?= htmlspecialchars($utilisateur['role']) ?>
                </span>

            </div>

            <!-- Informations -->
            <div class="space-y-3 text-sm text-slate-600">

                <p>
                    Login :
                    <?= htmlspecialchars($utilisateur['login']) ?>
                </p>

                <p>
                    Rôle :
                    <?= htmlspecialchars($utilisateur['role']) ?>
                </p>

                <p>
                    Identifiant :
                    <?= $utilisateur['id_utilisateur'] ?>
                </p>

            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-4 mt-5 pt-4 border-t border-slate-100">

                <a href="mod_utilisateur.php?id=<?= $utilisateur['id_utilisateur'] ?>"
                    class="text-blue-600 hover:text-blue-800">
                    Modifier
                </a>

                <a href="sup_utilisateur.php?id=<?= $utilisateur['id_utilisateur'] ?>"
                    class="text-red-600 hover:text-red-800"
                    onclick="return confirm('Voulez-vous supprimer cet utilisateur ?');">
                    Supprimer
                </a>

            </div>

        </div>

    <?php endforeach; ?>

    <?php if (empty($utilisateurs)): ?>

        <div class="col-span-full bg-white rounded-xl p-10 text-center text-slate-400">
            <i class="fa-solid fa-users text-4xl mb-3"></i>
            <p>Aucun utilisateur enregistré.</p>
        </div>

    <?php endif; ?>

</div>


</div>


<!-- Popup Nouvel utilisateur -->
<div id="popupUtilisateur"
    class="hidden fixed inset-0 bg-black/50 z-50 items-center justify-center p-4">

    <div class="bg-white w-full max-w-xl rounded-2xl shadow-xl p-6">

        <!-- En-tête -->
        <div class="flex justify-between items-center mb-6">

            <div>
                <h2 class="text-2xl font-bold text-red-800">
                    Nouvel utilisateur
                </h2>

                <p class="text-sm text-slate-500">
                    Ajouter un utilisateur à la bibliothèque.
                </p>
            </div>

            <button type="button" onclick="fermerPopup()"
                class="text-slate-500 hover:text-red-700 text-2xl">
                &times;
            </button>

        </div>

        <!-- Formulaire -->
        <form action="A_utilisateur.php" method="POST">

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
                    Login
                </label>

                <input type="text" name="login" required
                    placeholder="Ex : awa"
                    class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
            </div>

            <div class="mt-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Mot de passe
                </label>

                <input type="password" name="mot_de_passe" required
                    placeholder="Saisir un mot de passe"
                    class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">
            </div>

            <div class="mt-4 mb-6">
                <label class="block mb-2 text-slate-700 font-medium">
                    Rôle
                </label>

                <select name="role" required
                    class="w-full border border-slate-200 rounded-lg p-3 outline-none focus:ring-2 focus:ring-red-700">

                    <option value="">Choisir un rôle</option>
                    <option value="Administrateur">Administrateur</option>
                    <option value="Bibliothécaire">Bibliothécaire</option>

                </select>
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
        document.getElementById('popupUtilisateur').classList.remove('hidden');
        document.getElementById('popupUtilisateur').classList.add('flex');
    }

    function fermerPopup() {
        document.getElementById('popupUtilisateur').classList.add('hidden');
        document.getElementById('popupUtilisateur').classList.remove('flex');
    }
</script>


</main>
</div>
</div>
</body>
</html>
