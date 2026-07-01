<?php
// ============================================
// SYSTÈME D'AUTHENTIFICATION & SÉCURITÉ
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Vérifie si l'utilisateur est connecté
 */
function isLoggedIn() {
    return isset($_SESSION['id_utilisateur']) && !empty($_SESSION['id_utilisateur']);
}

/**
 * Vérifie le rôle requis (l'admin peut tout faire)
 */
function checkRole($roles_autorises = []) {
    if (!isLoggedIn()) {
        header('Location: /traiteur/login.php');
        exit;
    }
    
    // Admin = accès total
    if ($_SESSION['role'] === 'administrateur') {
        return true;
    }
    
    // Vérifier si le rôle est autorisé
    if (!empty($roles_autorises) && !in_array($_SESSION['role'], $roles_autorises)) {
        header('Location: /traiteur/dashboard/');
        exit;
    }
    
    return true;
}

/**
 * Vérifie si c'est un admin
 */
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'administrateur';
}

/**
 * Récupère l'ID de l'utilisateur connecté
 */
function getUserId() {
    return $_SESSION['id_utilisateur'] ?? null;
}

/**
 * Récupère le rôle de l'utilisateur connecté
 */
function getUserRole() {
    return $_SESSION['role'] ?? null;
}

/**
 * Déconnexion sécurisée
 */
function logout() {
    session_unset();
    session_destroy();
    header('Location: /traiteur/login.php');
    exit;
}

/**
 * Protection CSRF - Génère un token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie le token CSRF
 */
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Nettoie une entrée utilisateur
 */
function cleanInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Message flash (notification temporaire)
 */
function setFlash($message, $type = 'success') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
?>