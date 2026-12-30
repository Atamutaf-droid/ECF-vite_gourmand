<?php
session_start();
require "connexion.php";

if (empty($_SESSION["csrf"])) {
    $_SESSION["csrf"] = bin2hex(random_bytes(32));
}

$erreurs = [];
$succes = false;

// Valeurs affichées de nouveau dans le formulaire en cas d'erreur (sauf le mot de passe)
$nom = $prenom = $telephone = $email = $adresse = $ville = $pays = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
// protège contre un formulaire envoyé depuis un autre site (CSRF)
    if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) { 
        die("Requête invalide.");
    }


// Lire les champs du formulaire (trim enlève les espaces autour)
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? ""); 
    $adresse = trim($_POST["adresse_postale"] ?? ""); 
    $ville = trim($_POST["ville"] ?? "");
    $pays = trim($_POST["pays"] ?? "");

// Pas de trim sur le mot de passe : un espace peut en faire partie
    $mdp = $_POST["password"] ?? "";

    if ($nom === "" || $prenom === "" || $telephone === "" || $adresse === "" || $ville === "" || $pays === "") { // Vérifier si tous les champs obligatoires sont remplis
        $erreurs[] = "Tous les champs sont obligatoires."; // Ajouter un message d'erreur si des champs sont vides
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { // Vérifier si l'adresse e-mail est valide
        $erreurs[] = "Adresse e-mail invalide."; // Ajouter un message d'erreur si l'adresse e-mail n'est pas valide
    }
    $regle = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{10,}$/'; // Expression régulière pour vérifier la complexité du mot de passe
    if (!preg_match($regle, $mdp)) { // Vérifier si le mot de passe respecte les critères de complexité
        $erreurs[] = "Mot de passe : 10 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial."; // Ajouter un message d'erreur si le mot de passe n'est pas conforme
    }

// E-mail déjà utilisé ?
    if (!$erreurs) { // Si aucune erreur n'a été détectée jusqu'à présent
        $verif = $pdo->prepare("SELECT utilisateur_id FROM utilisateur WHERE email = ?"); 
        $verif->execute([$email]);
        if ($verif->fetch()) { 
            $erreurs[] = "Un compte existe déjà avec cet e-mail.";
        }
    }

// Enregistrement avec le rôle "utilisateur"
    if (!$erreurs) {
        $hash = password_hash($mdp, PASSWORD_DEFAULT); // Hacher le mot de passe pour le stocker en toute sécurité
 
        // Enregistrer le compte avec le rôle "utilisateur", identifié par son libellé.
        $insert = $pdo->prepare(
            "INSERT INTO utilisateur (email, password, nom, prenom, telephone, adresse_postale, ville, pays, role_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, (SELECT role_id FROM role WHERE libelle = 'utilisateur'))"
        );
        $insert->execute([$email, $hash, $nom, $prenom, $telephone, $adresse, $ville, $pays]); 
        $succes = true;
        // À venir : e-mail de bienvenue
    }
}

$titrePage = "Créer un compte"; 
$descriptionPage = "Créez votre compte pour commander nos menus"; 
$classeBody = "connexion-body"; 
include "header.php"; 
?>

    <main class="connexion-main">
        <section id="register">
            <h2 class="titre">Créer un compte</h2>

            <?php if ($succes): ?>
                <p class="message-succes" role="status">
                    Votre compte a été créé. <a href="login.php">Se connecter</a>
                </p>
            <?php else: ?>

                <?php if ($erreurs): ?>
                    <div class="message-erreur" role="alert">
                        <ul>
                            <?php foreach ($erreurs as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

            
                <fieldset>

                    <form action="inscription.php" method="post">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION["csrf"]) ?>">

                        <div class="form-group">
                            <label for="nom">Nom:</label>
                            <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($nom) ?>" autocomplete="family-name" required />
                        </div>

                        <div class="form-group">
                            <label for="prenom">Prénom:</label>
                            <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($prenom) ?>" autocomplete="given-name" required />
                        </div>

                        <div class="form-group">
                            <label for="telephone">Numéro de GSM:</label>
                            <input type="tel" id="telephone" name="telephone" value="<?= htmlspecialchars($telephone) ?>" autocomplete="tel" required />
                        </div>

                        <div class="form-group">
                            <label for="email-register">Email:</label>
                            <input type="email" id="email-register" name="email" value="<?= htmlspecialchars($email) ?>" autocomplete="email" required />
                        </div>

                        <div class="form-group">
                            <label for="adresse_postale">Adresse postale:</label>
                            <input type="text" id="adresse_postale" name="adresse_postale" value="<?= htmlspecialchars($adresse) ?>" autocomplete="street-address" required />
                        </div>

                        <div class="form-group">
                            <label for="ville">Ville:</label>
                            <input type="text" id="ville" name="ville" value="<?= htmlspecialchars($ville) ?>" autocomplete="address-level2" required />
                        </div>

                        <div class="form-group">
                            <label for="pays">Pays:</label>
                            <input type="text" id="pays" name="pays" value="<?= htmlspecialchars($pays) ?>" autocomplete="country-name" required />
                        </div>

                        <div class="form-group">
                            <label for="password-register">Mot de passe:</label>
                            <input type="password" id="password-register" name="password" minlength="10"
                                   autocomplete="new-password" aria-describedby="aide-mdp" required />
                            <p id="aide-mdp" class="aide">
                                10 caractères minimum, avec une majuscule, une minuscule, un chiffre et un caractère spécial.
                            </p>
                           <label class="show-password">
                            <input type="checkbox" id="afficherPassword">
                            <span>Afficher le mot de passe</span>       
                             </label>

                        </div>

                        <button class="submit" type="submit">Créer un compte</button>
                    </form>
                </fieldset>

            <?php endif; ?>
        </section>

        <a class="connexion-link" href="login.php">Déjà un compte ? Connectez-vous ici</a>
    </main>


<?php include "footer.php"; ?>
