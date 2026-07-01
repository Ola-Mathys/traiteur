<?php
require_once '../includes/auth.php';

if (!isLoggedIn()) {
    redirect('/login.php');
}

switch (getUserRole()) {
    case 'client': redirect('/client/'); break;
    case 'responsable_commercial': redirect('/commercial/'); break;
    case 'chef_cuisinier': redirect('/chef/'); break;
    case 'personnel_service': redirect('/personnel/'); break;
    case 'comptable': redirect('/comptable/'); break;
    case 'administrateur': redirect('/admin/'); break;
    default: redirect('/login.php');
}
?>