<?php
require_once '../dates.php';

$utilisateurTrouve = false;
$indexUtilisateur = null;

// Rechercher l'utilisateur à modifier
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['utilisateurs'] as $index => $utilisateur) {

        if ($utilisateur['id_utilisateur'] == $id) {
            $utilisateurTrouve = true;
            $indexUtilisateur = $index;
            break;
        }
    }
}

// Enregistrer les modifications
if (isset($_POST['modifier'])) {

    $id = (int) $_POST['id'];

    foreach ($_SESSION['utilisateurs'] as $index => $utilisateur) {

        if ($utilisateur['id_utilisateur'] == $id) {

            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $login = trim($_POST['login']);
            $role = $_POST['role'];
            $motDePasse = $_POST['mot_de_passe'];

            // Vérifier si le login est déjà utilisé
            $loginExiste = false;

            foreach ($_SESSION['utilisateurs'] as $i => $autreUtilisateur) {

                if (
                    $i != $index &&
                    strtolower($autreUtilisateur['login']) == strtolower($login)
                ) {
                    $loginExiste = true;
                    break;
                }
            }

            if (
                !empty($nom) &&
                !empty($prenom) &&
                !empty($login) &&
                in_array($role, ['Administrateur', 'Bibliothécaire']) &&
                !$loginExiste
            ) {

                // Modifier les informations
                $_SESSION['utilisateurs'][$index]['nom'] = $nom;
                $_SESSION['utilisateurs'][$index]['prenom'] = $prenom;
                $_SESSION['utilisateurs'][$index]['login'] = $login;
                $_SESSION['utilisateurs'][$index]['role'] = $role;

                // Modifier le mot de passe uniquement s'il est renseigné
                if (!empty($motDePasse)) {
                    $_SESSION['utilisateurs'][$index]['mot_de_passe'] =
                        password_hash($motDePasse, PASSWORD_DEFAULT);
                }
            }

            header("Location: liste_utilisateurs.php");
            exit();
        }
    }

    header("Location: liste_utilisateurs.php");
    exit();
}

// Vérifier que l'utilisateur existe
if (!$utilisateurTrouve) {
    header("Location: liste_utilisateurs.php");
    exit();
}

$utilisateur = $_SESSION['utilisateurs'][$indexUtilisateur];

include '../menu.php';
?>

<div class="p-4 md:p-6">

    <div class="bg-white max-w-2xl mx-auto rounded-2xl shadow-sm p-6">

        <h1 class="text-2xl font-bold text-red-800 mb-2">
            Modifier un utilisateur
        </h1>

        <p class="text-slate-500 mb-6">
            Modifiez les informations de cet utilisateur.
        </p>

        <form action="mod_utilisateur.php" method="POST">

            <input type="hidden" name="id"
                value="<?= $utilisateur['id_utilisateur'] ?>">

            <!-- Nom et prénom -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2 text-slate-700 font-medium">
                        Nom
                    </label>

                    <input type="text" name="nom" required
                        value="<?= htmlspecialchars($utilisateur['nom']) ?>"
                        class="w-full border border-slate-200 rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 text-slate-700 font-medium">
                        Prénom
                    </label>

                    <input type="text" name="prenom" required
                        value="<?= htmlspecialchars($utilisateur['prenom']) ?>"
                        class="w-full border border-slate-200 rounded-lg p-3">
                </div>

            </div>

            <!-- Login -->
            <div class="mt-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Login
                </label>

                <input type="text" name="login" required
                    value="<?= htmlspecialchars($utilisateur['login']) ?>"
                    class="w-full border border-slate-200 rounded-lg p-3">
            </div>

            <!-- Mot de passe -->
            <div class="mt-4">
                <label class="block mb-2 text-slate-700 font-medium">
                    Nouveau mot de passe
                </label>

                <input type="password" name="mot_de_passe"
                    placeholder="Laisser vide pour conserver l'ancien"
                    class="w-full border border-slate-200 rounded-lg p-3">
            </div>

            <!-- Rôle -->
            <div class="mt-4 mb-6">
                <label class="block mb-2 text-slate-700 font-medium">
                    Rôle
                </label>

                <select name="role" required
                    class="w-full border border-slate-200 rounded-lg p-3">

                    <option value="Administrateur"
                        <?= $utilisateur['role'] == 'Administrateur' ? 'selected' : '' ?>>
                        Administrateur
                    </option>

                    <option value="Bibliothécaire"
                        <?= $utilisateur['role'] == 'Bibliothécaire' ? 'selected' : '' ?>>
                        Bibliothécaire
                    </option>

                </select>
            </div>

            <!-- Boutons -->
            <div class="flex justify-end gap-3">

                <a href="liste_utilisateurs.php"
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

</div>

</main>
</div>
</div>
</body>
</html>
