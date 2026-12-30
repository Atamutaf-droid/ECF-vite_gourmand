
<?php 

// Vérifier si aucune session n'est actuellement active.
if (session_status() === PHP_SESSION_NONE) {

    session_start(); // Démarrer une nouvelle session.
}

// Déclarer une fonction qui vérifie si l'utilisateur possède un rôle autorisé.
// Elle reçoit un tableau de rôles autorisés et ne retourne aucune valeur.
function exiger_role(array $rolesAutorises): void
{
    // Vérifier si le rôle est absent de la session
    // ou s'il ne figure pas dans la liste des rôles autorisés.
    if (empty($_SESSION["role"]) || !in_array($_SESSION["role"], $rolesAutorises, true)) {

        http_response_code(403); // Envoyer le code HTTP 403 : accès interdit.

        die("Accès refusé."); // Arrêter l'exécution du script avec un message d'erreur.    
    }
}
