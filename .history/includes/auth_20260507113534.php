<?php
session_start();

function checkAuth($role_requis = null) {
    if (!isset($_SESSION['id_utilisateur'])) {
        header('Location: /login.php');
        exit;
    }
    
    if ($role_requis && $_SESSION['role'] !== $role_requis && $_SESSION['role'] !== 'administrateur') {
        // L'admin peut tout voir, sinon vérifier le rôle
        header('Location: /dashboard/');
        exit;
    }
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'administrateur';
}

function hasAccess($roles_autorises) {
    if (!isset($_SESSION['role'])) return false;
    if ($_SESSION['role'] === 'administrateur') return true;
    return in_array($_SESSION['role'], $roles_autorises);
}
?>