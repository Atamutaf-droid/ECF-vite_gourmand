<?php
// menus.php : liste des menus.
// Version provisoire : elle lit encore la table de test "menus".
// Elle sera remplacée quand la vraie structure (table "menu", thèmes, régimes...) sera créée.

session_start();
require "connexion.php";

$menus = $pdo->query("SELECT titre, description, prix FROM menus")->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Nos menus";
$descriptionPage = "Découvrez nos menus";
include "header.php";
?>

<main>
    <?php foreach ($menus as $menu): ?> 
        <article>
            <h2><?= htmlspecialchars($menu["titre"]) ?></h2>
            <p><?= htmlspecialchars($menu["description"]) ?></p>
            <p><?= htmlspecialchars($menu["prix"]) ?> €</p>
        </article>
    <?php endforeach; ?>
</main>

<?php include "footer.php"; ?>
