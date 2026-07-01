<?php
require_once '../includes/auth.php';

// Redirection selon le rôle
if (!isLoggedIn()) {
    redirect('/traiteur/login.php');
}

switch (getUserRole()) {
    case 'client': redirect('/traiteur/client/'); break;
    case 'responsable_commercial': redirect('/traiteur/commercial/'); break;
    case 'chef_cuisinier': redirect('/traiteur/chef/'); break;
    case 'personnel_service': redirect('/traiteur/personnel/'); break;
    case 'comptable': redirect('/traiteur/comptable/'); break;
    case 'administrateur': redirect('/traiteur/admin/'); break;
    default: redirect('/traiteur/login.php');
}
?>