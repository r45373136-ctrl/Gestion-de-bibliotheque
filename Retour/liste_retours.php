<?php
require_once '../dates.php';

$emprunts = $_SESSION['emprunts'];
$livres = $_SESSION['livres'];
$lecteurs = $_SESSION['lecteurs'];

if (!isset($_SESSION['utilisateur_connecte'])) {
    header("Location: ../connexion.php");
    exit();
}

include '../menu.php';
?>

<div class="p-4 md:p-6">

    <!-- En-tête -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Gestion des retours
        </h1>

        <p class="text-slate-500 text-sm">
            Suivez les retours des livres empruntés.
        </p>
    </div>

    <!-- Tableau des retours -->
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">

        <table class="w-full text-sm text-left">

            <thead class="bg-slate-100 text-red-700">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Livre</th>
                    <th class="p-4">Lecteur</th>
                    <th class="p-4">Date d'emprunt</th>
                    <th class="p-4">Retour prévu</th>
                    <th class="p-4">Retour effectif</th>
                    <th class="p-4">Statut</th>
                    <th class="p-4">Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($emprunts as $emprunt): ?>

                    <tr class="border-b border-slate-100 hover:bg-slate-50">

                        <td class="p-4">
                            <?= $emprunt['id_emprunt'] ?>
                        </td>

                        <!-- Livre -->
                        <td class="p-4">
                            <?php foreach ($livres as $livre): ?>
                                <?php if ($livre['id_livre'] == $emprunt['id_livre']): ?>
                                    <?= htmlspecialchars($livre['titre']) ?>
                                    <?php break; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </td>

                        <!-- Lecteur -->
                        <td class="p-4">
                            <?php foreach ($lecteurs as $lecteur): ?>
                                <?php if ($lecteur['id_lecteur'] == $emprunt['id_lecteur']): ?>
                                    <?= htmlspecialchars($lecteur['prenom'] . ' ' . $lecteur['nom']) ?>
                                    <?php break; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($emprunt['date_emprunt']) ?>
                        </td>

                        <td class="p-4">
                            <?= htmlspecialchars($emprunt['date_retour_prevue']) ?>
                        </td>

                        <td class="p-4">
                            <?= !empty($emprunt['date_retour_effective'])
                                ? htmlspecialchars($emprunt['date_retour_effective'])
                                : '-' ?>
                        </td>

                        <!-- Statut -->
                        <td class="p-4">

                            <?php if ($emprunt['statut'] == "En cours"): ?>

                                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs">
                                    En cours
                                </span>

                            <?php else: ?>

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                    Retourné
                                </span>

                            <?php endif; ?>

                        </td>

                        <!-- Action -->
                        <td class="p-4">

                            <?php if ($emprunt['statut'] == "En cours"): ?>

                                <form action="A_retour.php" method="POST"
                                    onsubmit="return confirm('Confirmer le retour de ce livre ?');">

                                    <input type="hidden" name="id_emprunt"
                                        value="<?= $emprunt['id_emprunt'] ?>">

                                    <button type="submit" name="retourner"
                                        class="bg-green-600 text-white px-3 py-2 rounded-lg hover:bg-green-700">
                                        Enregistrer le retour
                                    </button>

                                </form>

                            <?php else: ?>

                                <span class="text-slate-400">
                                    Déjà retourné
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($emprunts)): ?>

                    <tr>
                        <td colspan="8" class="p-10 text-center text-black-200">
                            <i class="fa-solid fa-rotate-left text-2xl mb-3"></i>
                            <p>Aucun retour enregistré.</p>
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</main>
</div>
</div>
</body>
</html>
