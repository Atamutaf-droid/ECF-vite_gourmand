<?php

// Vérifie que l'utilisateur est connecté et a le rôle "administrateur"
require "auth.php";
exiger_role(["administrateur"]);