<?php
// header.php : en-tête commun à toutes les pages.
// Avant de l'inclure, une page peut définir :
//   $titrePage, $descriptionPage (facultatif), $classeBody (facultatif)

if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

// Définir les valeurs par défaut si les variables ne sont pas définies ou sont nulles.
$titrePage = $titrePage ?? "Vite et Gourmand";
$descriptionPage = $descriptionPage ?? "";   
$classeBody = $classeBody ?? "";

// Déterminer si un utilisateur est connecté et récupérer son rôle.
$connecte = !empty($_SESSION["user_id"]);
$role = $_SESSION["role"] ?? "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titrePage) ?></title>
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body<?= $classeBody !== "" ? ' class="' . htmlspecialchars($classeBody) . '"' : "" ?>>
    <header class="site-header">
        <h1 class="logo">Vite et Gourmand</h1>
        <?php if ($descriptionPage !== ""): ?>
            <p class="site-description"><?= htmlspecialchars($descriptionPage) ?></p>
        <?php endif; ?>
        <nav class="site-nav" aria-label="Navigation principale">
            <ul class="site-nav-list">
                <li class="site-nav-item"><a class="site-nav-link" href="index.php">Accueil</a></li>
                <li class="site-nav-item"><a class="site-nav-link" href="menus.php">Menus</a></li>
                <li class="site-nav-item"><a class="site-nav-link" href="contact.php">Contact</a></li>

                <?php // Afficher les liens adaptés à l'état de connexion. ?>
                <?php if ($connecte): ?>
                    <?php // L'espace d'administration est réservé au rôle administrateur. ?>
                    <?php if ($role === "administrateur"): ?>
                        <li class="site-nav-item"><a class="site-nav-link" href="espace_admin.php">Espace administrateur</a></li>
                    <?php endif; ?>
                    <?php /* Plus tard : lien vers l'espace employé et l'espace utilisateur */ ?>
                    <li class="site-nav-item"><span class="site-nav-link">Bonjour <?= htmlspecialchars($_SESSION["prenom"] ?? "") ?></span></li>
                    <li class="site-nav-item"><a class="site-nav-link" href="logout.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="site-nav-item"><a class="site-nav-link" href="login.php">Connexion</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>
