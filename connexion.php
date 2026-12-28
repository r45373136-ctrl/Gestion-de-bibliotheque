<?php
require_once 'dates.php';

$erreur = "";

if (isset($_POST['connexion'])) {

    $login = trim($_POST['login']);
    $motDePasse = $_POST['mot_de_passe'];

    $utilisateurTrouve = false;

    foreach ($_SESSION['utilisateurs'] as $utilisateur) {

        if (
            $utilisateur['login'] == $login &&
            password_verify($motDePasse, $utilisateur['mot_de_passe'])
        ) {

            $_SESSION['utilisateur_connecte'] = [
                "id_utilisateur" => $utilisateur['id_utilisateur'],
                "nom" => $utilisateur['nom'],
                "prenom" => $utilisateur['prenom'],
                "role" => $utilisateur['role']
            ];

            session_regenerate_id(true);

            header("Location: index.php");
            exit();
        }
    }

    $erreur = "Identifiant ou mot de passe incorrect.";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Bibliothèque</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>

<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-8">

        <div class="text-center mb-8">

            <div class="w-16 h-16 bg-red-100 text-red-800 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fa-solid fa-book-open text-2xl"></i>
            </div>

            <h1 class="text-2xl font-bold text-slate-800"
                style="font-family: Poppins;">
                Bienvenue !
            </h1>

            <p class="text-slate-500 mt-2">
                Connectez-vous à votre espace bibliothèque
            </p>

        </div>

        <?php if (!empty($erreur)) : ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-5 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="connexion.php">

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Identifiant
                </label>

                <input
                    type="text"
                    name="login"
                    placeholder="Entrez votre identifiant"
                    required
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-red-700 focus:ring-2 focus:ring-red-100"
                >

            </div>

            <div class="mb-6">

                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Mot de passe
                </label>

                <input
                    type="password"
                    name="mot_de_passe"
                    placeholder="Entrez votre mot de passe"
                    required
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-red-700 focus:ring-2 focus:ring-red-100"
                >

            </div>

            <button
                type="submit"
                name="connexion"
                class="w-full bg-red-800 hover:bg-red-900 text-white font-semibold py-3 rounded-xl transition duration-300">
                Se connecter
            </button>

        </form>

        <p class="text-center text-xs text-slate-400 mt-8">
            Gestion de bibliothèque
        </p>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/js/all.min.js"></script>

</body>
</html>
