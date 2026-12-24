<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function exiger_role(array $rolesAutorises): void
{
    if (empty($_SESSION["role"]) || !in_array($_SESSION["role"], $rolesAutorises, true)) {
        http_response_code(403);
        die("Accès refusé.");
    }
}