<?php
// Copiez ce fichier en "connexion.php" et adaptez les valeurs.
// Le fichier connexion.php est ignoré par Git : il ne doit jamais être publié.

$hote = "localhost";
$base = "vite_gourmand";
$utilisateur = "root";
$motdepasse = ""; // vide par défaut avec XAMPP, à adapter si besoin

try {
    $pdo = new PDO(
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",
        $utilisateur,
        $motdepasse
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}