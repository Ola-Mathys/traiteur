<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    logAction('deconnexion', 'Déconnexion utilisateur');
}

logout();
?>