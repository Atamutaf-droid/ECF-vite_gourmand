<?php
// footer.php : pied de page commun à toutes les pages.
// Les horaires sont lus dans la table "horaire" (exigence du sujet : du lundi au dimanche).

require_once __DIR__ . "/connexion.php"; // Connexion à la base de données (fichier "connexion.php" ignoré par Git)

$horaires = [];
try {
    // Lire les horaires de la semaine dans l'ordre défini par leur identifiant.
    $horaires = $pdo->query(
        "SELECT jour, heure_ouverture, heure_fermeture FROM horaire ORDER BY horaire_id"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { 
   
    // En cas d'erreur de lecture, le pied de page reste affiché sans horaires.
}
?>
    <footer class="site-footer" role="contentinfo"> 
        <p>Email : contact@viteetgourmand.fr</p>
        <p>Horaires : Du lundi au dimanche de 9 h–2 h (déjeuner 12h–15 h, dîner 19 h–0 h).</p>
        <p>Téléphone : +33 1 23 45 67 89</p>
        <p>Adresse : 123 Rue de la Gastronomie, 33000 Bordeaux, France</p>

        <?php if ($horaires): ?>
            <p>Horaires :</p>
            <ul class="horaires">
                <?php foreach ($horaires as $h): ?>
                    <li>
                        <?= htmlspecialchars($h["jour"]) ?> : 
                        <?= htmlspecialchars(substr($h["heure_ouverture"], 0, 5)) ?>

<!-- Afficher l'heure d'ouverture avant l'heure de fermeture. -->

                        – <?= htmlspecialchars(substr($h["heure_fermeture"], 0, 5)) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <p>
            <a href="mentions-legales.php">Mentions légales</a> |
            <a href="cgv.php">Conditions générales de vente</a>
        </p>
        <p>&copy; 2026 Vite et Gourmand. Tous droits réservés.</p>
    </footer>

    <script src="asset/js/script.js"></script>
</body>
</html>
