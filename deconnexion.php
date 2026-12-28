<?php
require_once 'dates.php';

// Supprimer les informations de connexion
unset($_SESSION['utilisateur_connecte']);

// Régénérer l'identifiant de session
session_regenerate_id(true);

// Rediriger vers la page de connexion
header("Location: connexion.php");
exit();
