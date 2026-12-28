<?php
require_once 'dates.php';

$erreur = "";

if (isset($_POST['connecter'])) {

    $login = trim($_POST['login']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $utilisateur_trouve = false;

    foreach ($_SESSION['utilisateurs'] as $utilisateur) {

        if (
            $utilisateur['login'] == $login &&
            password_verify($mot_de_passe, $utilisateur['mot_de_passe'])
        ) {

            $_SESSION['utilisateur_connecte'] = $utilisateur;

            header("Location: dashboard.php");
            exit;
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
</head>

<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center">

    <div class="bg-white w-[380px] max-w-[90%] p-8 rounded-2xl shadow-lg">

        <h1 class="text-2xl font-bold text-[#991B1B] text-center mb-2">
            Bibliothèque
        </h1>

        <p class="text-center text-[#1E293B] mb-6">
            Connectez-vous à votre espace
        </p>

        <?php if (!empty($erreur)) { ?>
            <p class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
                <?= htmlspecialchars($erreur) ?>
            </p>
        <?php } ?>

        <form method="POST" action="">

            <label class="block mb-2 font-medium">
                Identifiant
            </label>

            <input
                type="text"
                name="login"
                required
                class="w-full border rounded-lg p-3 mb-4 outline-none focus:border-red-800"
                placeholder="Votre identifiant"
            >

            <label class="block mb-2 font-medium">
                Mot de passe
            </label>

            <input
                type="password"
                name="mot_de_passe"
                required
                class="w-full border rounded-lg p-3 mb-6 outline-none focus:border-red-800"
                placeholder="Votre mot de passe"
            >

            <button
                type="submit"
                name="connecter"
                class="w-full bg-[#991B1B] text-white p-3 rounded-lg hover:bg-red-900"
            >
                Se connecter
            </button>

        </form>

    </div>

</body>
</html>
