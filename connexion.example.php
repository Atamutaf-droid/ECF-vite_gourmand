<?php
// Copiez ce fichier en "connexion.php" et adaptez les valeurs.
// Le fichier connexion.php est ignoré par Git : il ne doit jamais être publié.

$hote = "localhost"; // Adresse du serveur de base de données
$base = "vite_gourmand";// Nom de la base de données
$utilisateur = "root"; // Nom d'utilisateur pour se connecter à la base de données
$motdepasse = ""; // vide par défaut avec XAMPP, à adapter si besoin

try {//Essayer de se connecter à la base de données avec PDO
    $pdo = new PDO(//Nouvelle instance de PDO pour se connecter à la base de données
        "mysql:host=$hote;dbname=$base;charset=utf8mb4",// Chaîne de connexion pour MySQL avec le nom d'hôte, le nom de la base de données et l'encodage UTF-8
        $utilisateur,//Transmettre le nom d'utilisateur pour se connecter à la base de données
        $motdepasse//Transmettre le mot de passe pour se connecter à la base de données
    );
    // Configurer PDO pour déclencher une exception en cas d'erreur.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);// Définir le mode de gestion des erreurs de PDO sur Exception
} catch (PDOException $e) {//Attraper/ Intercepter les exceptions PDO (erreurs de connexion à la base de données)
   die("Erreur de connexion à la base de données.");// Afficher un message generique d'erreur et arrêter l'exécution
}

