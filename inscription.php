<?php
session_start();
require "connexion.php";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$erreurs = [];
$succes = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Requête invalide.");
    }

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $adresse = trim($_POST["adresse_postale"] ?? "");
    $ville = trim($_POST["ville"] ?? "");
    $pays = trim($_POST["pays"] ?? "");
    $mdp = $_POST["password"] ?? "";

    if ($nom === "" || $prenom === "" || $telephone === "" || $adresse === "" || $ville === "" || $pays === "") {
        $erreurs[] = "Tous les champs sont obligatoires.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse e-mail invalide.";
    }
    $regle = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{10,}$/';
    if (!preg_match($regle, $mdp)) {
        $erreurs[] = "Mot de passe : 10 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial.";
    }

    if (!$erreurs) {
        $verif = $pdo->prepare("SELECT utilisateur_id FROM utilisateur WHERE email = ?");
        $verif->execute([$email]);
        if ($verif->fetch()) {
            $erreurs[] = "Un compte existe déjà avec cet e-mail.";
        }
    }

    if (!$erreurs) {
        $hash = password_hash($mdp, PASSWORD_DEFAULT);
        $insert = $pdo->prepare(
            "INSERT INTO utilisateur (email, password, nom, prenom, telephone, adresse_postale, ville, pays, role_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, (SELECT role_id FROM role WHERE libelle = 'utilisateur'))"
        );
        $insert->execute([$email, $hash, $nom, $prenom, $telephone, $adresse, $ville, $pays]);
        $succes = true;
        // Plus tard : envoi du mail de bienvenue (PHPMailer)
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte</title>
</head>
<body>
    <main>
        <h1>Créer un compte</h1>

        <?php if ($succes): ?>
            <p>Votre compte a été créé. <a href="login.php">Se connecter</a></p>
        <?php else: ?>
            <?php foreach ($erreurs as $e): ?>
                <p role="alert"><?= htmlspecialchars($e) ?></p>
            <?php endforeach; ?>

            <form method="post" action="inscription.php">
                <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">

                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>

                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required>

                <label for="telephone">Numéro de GSM</label>
                <input type="tel" id="telephone" name="telephone" required>

                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" required>

                <label for="adresse_postale">Adresse postale</label>
                <input type="text" id="adresse_postale" name="adresse_postale" required>

                <label for="ville">Ville</label>
                <input type="text" id="ville" name="ville" required>

                <label for="pays">Pays</label>
                <input type="text" id="pays" name="pays" required>

                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required minlength="10">

                <button type="submit">Créer mon compte</button>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>