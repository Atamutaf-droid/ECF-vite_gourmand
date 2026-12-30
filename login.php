<?php
session_start(); 
require "connexion.php";

// Jeton CSRF : créé une fois par session
if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    
//Vérifier que le jeton reçu correspond à celui de la session.
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) {
        die("Requête invalide.");
    }

    $email = trim($_POST["email"] ?? "");
    $mdp = $_POST["password"] ?? "";

    
// Récupérer le compte et le libellé de son rôle.
    $req = $pdo->prepare(
        "SELECT u.utilisateur_id, u.password, u.prenom, u.actif, r.libelle AS role
         FROM utilisateur u
         JOIN role r ON r.role_id = u.role_id
         WHERE u.email = ?"
    );
    

    $req->execute([$email]);
    $user = $req->fetch(PDO::FETCH_ASSOC);

// Authentifier le compte et renouveler l’identifiant de session
    if ($user && $user["actif"] == 1 && password_verify($mdp, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user_id"] = $user["utilisateur_id"];
        $_SESSION["prenom"] = $user["prenom"];
        $_SESSION["role"] = $user["role"];
        header("Location: menus.php");
        exit;
    }

    // Même message pour un mauvais e-mail ou un mauvais mot de passe
    $erreur = "Identifiants incorrects.";
}

// Définir les informations utilisées par l'en-tête commun.

$titrePage = "Connexion"; 
$descriptionPage = "Connectez-vous pour accéder à votre compte";
$classeBody = "connexion-body";
include "header.php";
?>

    <main class="connexion-main">
        <section id="login">
            <h2 class="titre">Se connecter</h2>

            <?php if ($erreur !== ""): ?>
                <p class="message-erreur" role="alert"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <fieldset>
                <form action="login.php" method="post">
                    <input type="hidden" name="csrf" value="<?= $_SESSION["csrf"] ?>">

                    <div class="form-group">
                        <label for="email-login">Email:</label>
                        <input type="email" id="email-login" name="email" autocomplete="email" required />
                    </div>

                    <div class="form-group">
                        <label for="password-login">Mot de passe:</label>
                        <input type="password" id="password-login" name="password" autocomplete="current-password" required />
                    </div>

                    <p class="reset-password"><a href="reset_password.php">Mot de passe oublié ?</a></p>

                    <button class="submit" type="submit">Se connecter</button>
                </form>
            </fieldset>
        </section>

        <a class="connexion-link" href="inscription.php">Pas encore de compte ? Créez-en un ici</a>
    </main>

<?php
// Inclure le pied de page commun et fermer la structure HTML.
include "footer.php";
?>
