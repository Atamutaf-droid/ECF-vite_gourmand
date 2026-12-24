<?php
require "connexion.php";

$requete = $pdo->query("SELECT titre, description, prix FROM menus");
$menus = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nos menus</title>
</head>
<body>
    <?php foreach ($menus as $menu): ?>
        <h2><?= htmlspecialchars($menu["titre"]) ?></h2>
        <p><?= htmlspecialchars($menu["description"]) ?></p>
        <p><?= htmlspecialchars($menu["prix"]) ?> €</p>
    <?php endforeach; ?>
</body>
</html>