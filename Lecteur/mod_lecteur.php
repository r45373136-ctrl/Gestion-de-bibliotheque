<?php
require_once '../dates.php';

$lecteurTrouve = false;
$indexLecteur = null;

// Récupérer le lecteur à modifier
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['lecteurs'] as $index => $lecteur) {

        if ($lecteur['id_lecteur'] == $id) {
            $lecteurTrouve = true;
            $indexLecteur = $index;
            break;
        }
    }
}

// Enregistrer les modifications
if (isset($_POST['modifier'])) {

    $id = (int) $_POST['id'];

    foreach ($_SESSION['lecteurs'] as $index => $lecteur) {

        if ($lecteur['id_lecteur'] == $id) {

            $_SESSION['lecteurs'][$index]['nom'] = trim($_POST['nom']);
            $_SESSION['lecteurs'][$index]['prenom'] = trim($_POST['prenom']);
            $_SESSION['lecteurs'][$index]['email'] = trim($_POST['email']);
            $_SESSION['lecteurs'][$index]['telephone'] = trim($_POST['telephone']);
            $_SESSION['lecteurs'][$index]['adresse'] = trim($_POST['adresse']);

            header("Location: liste_lecteurs.php");
            exit();
        }
    }

    header("Location: liste_lecteurs.php");
    exit();
}

if (!$lecteurTrouve) {
    header("Location: liste_lecteurs.php");
    exit();
}

$lecteur = $_SESSION['lecteurs'][$indexLecteur];

if (!isset($_SESSION['utilisateur_connecte'])) {
    header("Location: ../connexion.php");
    exit();
}

include '../menu.php';
?>

<div class="p-4 md:p-6">

    <div class="bg-white max-w-2xl mx-auto rounded-2xl shadow-sm p-6">

        <h1 class="text-2xl font-bold text-red-800 mb-2">
            Modifier un lecteur
        </h1>

        <p class="text-slate-500 mb-6">
            Modifiez les informations du lecteur.
        </p>

        <form action="mod_lecteur.php" method="POST">

            <input type="hidden" name="id"
                value="<?= $lecteur['id_lecteur'] ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2 font-medium">Nom</label>
                    <input type="text" name="nom" required
                        value="<?= htmlspecialchars($lecteur['nom']) ?>"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block mb-2 font-medium">Prénom</label>
                    <input type="text" name="prenom" required
                        value="<?= htmlspecialchars($lecteur['prenom']) ?>"
                        class="w-full border rounded-lg p-3">
                </div>

            </div>

            <div class="mt-4">
                <label class="block mb-2 font-medium">Email</label>
                <input type="email" name="email" required
                    value="<?= htmlspecialchars($lecteur['email']) ?>"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mt-4">
                <label class="block mb-2 font-medium">Téléphone</label>
                <input type="tel" name="telephone" required
                    value="<?= htmlspecialchars($lecteur['telephone']) ?>"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="mt-4 mb-6">
                <label class="block mb-2 font-medium">Adresse</label>
                <input type="text" name="adresse" required
                    value="<?= htmlspecialchars($lecteur['adresse']) ?>"
                    class="w-full border rounded-lg p-3">
            </div>

            <div class="flex justify-end gap-3">

                <a href="liste_lecteurs.php"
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
