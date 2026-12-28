<?php
require_once '../dates.php';

$empruntTrouve = false;
$indexEmprunt = null;

// Récupérer l'emprunt à modifier
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    foreach ($_SESSION['emprunts'] as $index => $emprunt) {

        if ($emprunt['id_emprunt'] == $id) {
            $empruntTrouve = true;
            $indexEmprunt = $index;
            break;
        }
    }
}

// Enregistrer les modifications
if (isset($_POST['modifier'])) {

    $id = (int) $_POST['id'];
    $nouveauLivre = (int) $_POST['id_livre'];
    $nouveauLecteur = (int) $_POST['id_lecteur'];
    $dateRetour = $_POST['date_retour_prevue'];

    foreach ($_SESSION['emprunts'] as $index => $emprunt) {

        if ($emprunt['id_emprunt'] == $id) {

            $ancienLivre = $emprunt['id_livre'];
            $indexAncienLivre = null;
            $indexNouveauLivre = null;
            $lecteurExiste = false;

            // Rechercher l'ancien et le nouveau livre
            foreach ($_SESSION['livres'] as $i => $livre) {

                if ($livre['id_livre'] == $ancienLivre) {
                    $indexAncienLivre = $i;
                }

                if ($livre['id_livre'] == $nouveauLivre) {
                    $indexNouveauLivre = $i;
                }
            }

            // Vérifier que le lecteur existe
            foreach ($_SESSION['lecteurs'] as $lecteur) {

                if ($lecteur['id_lecteur'] == $nouveauLecteur) {
                    $lecteurExiste = true;
                    break;
                }
            }

            if (
                $indexAncienLivre !== null &&
                $indexNouveauLivre !== null &&
                $lecteurExiste &&
                !empty($dateRetour) &&
                $dateRetour >= date('Y-m-d')
            ) {

                // Si le livre change, actualiser les quantités
                if ($ancienLivre != $nouveauLivre) {

                    // Vérifier la disponibilité du nouveau livre
                    if ($_SESSION['livres'][$indexNouveauLivre]['quantite_disponible'] <= 0) {
                        header("Location: liste_emprunts.php");
                        exit();
                    }

                    // Rendre l'ancien livre disponible
                    $_SESSION['livres'][$indexAncienLivre]['quantite_disponible']++;

                    // Retirer un exemplaire du nouveau livre
                    $_SESSION['livres'][$indexNouveauLivre]['quantite_disponible']--;
                }

                // Mettre à jour l'emprunt
                $_SESSION['emprunts'][$index]['id_livre'] = $nouveauLivre;
                $_SESSION['emprunts'][$index]['id_lecteur'] = $nouveauLecteur;
                $_SESSION['emprunts'][$index]['date_retour_prevue'] = $dateRetour;
            }

            header("Location: liste_emprunts.php");
            exit();
        }
    }

    header("Location: liste_emprunts.php");
    exit();
}

// Si l'emprunt n'existe pas
if (!$empruntTrouve) {
    header("Location: liste_emprunts.php");
    exit();
}

$emprunt = $_SESSION['emprunts'][$indexEmprunt];

include '../menu.php';
?>

<div class="p-4 md:p-6">

    <div class="bg-white max-w-2xl mx-auto rounded-2xl shadow-sm p-6">

        <h1 class="text-2xl font-bold text-red-800 mb-2">
            Modifier un emprunt
        </h1>

        <p class="text-slate-500 mb-6">
            Modifiez les informations de cet emprunt.
        </p>

        <form action="mod_emprunt.php" method="POST">

            <input type="hidden" name="id"
                value="<?= $emprunt['id_emprunt'] ?>">

            <!-- Livre -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Livre
                </label>

                <select name="id_livre" required
                    class="w-full border rounded-lg p-3">

                    <?php foreach ($livres = $_SESSION['livres'] as $livre): ?>

                        <?php
                        $disponible = $livre['quantite_disponible'];

                        if ($livre['id_livre'] == $emprunt['id_livre']) {
                            $disponible++;
                        }
                        ?>

                        <?php if ($disponible > 0 || $livre['id_livre'] == $emprunt['id_livre']): ?>

                            <option value="<?= $livre['id_livre'] ?>"
                                <?= $livre['id_livre'] == $emprunt['id_livre'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($livre['titre']) ?>

                                (<?= $disponible ?> disponible(s))

                            </option>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Lecteur -->
            <div class="mb-4">

                <label class="block mb-2 font-medium">
                    Lecteur
                </label>

                <select name="id_lecteur" required
                    class="w-full border rounded-lg p-3">

                    <?php foreach ($_SESSION['lecteurs'] as $lecteur): ?>

                        <option value="<?= $lecteur['id_lecteur'] ?>"
                            <?= $lecteur['id_lecteur'] == $emprunt['id_lecteur'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($lecteur['prenom'] . ' ' . $lecteur['nom']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- Date de retour -->
            <div class="mb-6">

                <label class="block mb-2 font-medium">
                    Date de retour prévue
                </label>

                <input type="date" name="date_retour_prevue" required
                    value="<?= htmlspecialchars($emprunt['date_retour_prevue']) ?>"
                    min="<?= date('Y-m-d') ?>"
                    class="w-full border rounded-lg p-3">

            </div>

            <div class="flex justify-end gap-3">

                <a href="liste_emprunts.php"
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
