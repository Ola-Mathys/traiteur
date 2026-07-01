<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    logAction('deconnexion', 'Déconnexion utilisateur');
}

logout();
?>