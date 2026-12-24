<?php
session_start();
require "connexion.php";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Requête invalide.");
    }

    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["password"] ?? "";

    $req = $pdo->prepare(
        "SELECT u.utilisateur_id, u.password, u.prenom, u.actif, r.libelle AS role
         FROM utilisateur u
         JOIN role r ON r.role_id = u.role_id
         WHERE u.email = ?"
    );
    $req->execute([$email]);
    $user = $req->fetch(PDO::FETCH_ASSOC);

    if ($user && $user["actif"] == 1 && password_verify($mdp, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["utilisateur_id"];
        $_SESSION["prenom"] = $user["prenom"];
        $_SESSION["role"] = $user["role"];
        header("Location: menus.php");
        exit;
    }
    $erreur = "Identifiants incorrects.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>
    <main>
        <h1>Connexion</h1>
        <?php if ($erreur): ?>
            <p role="alert"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form method="post" action="login.php">
            <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Se connecter</button>
        </form>
        <p><a href="inscription.php">Créer un compte</a></p>
    </main>
</body>
</html>