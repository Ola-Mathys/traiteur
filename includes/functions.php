<?php
// ============================================
// FONCTIONS UTILITAIRES GLOBALES
// ============================================

require_once 'db.php';

/**
 * Enregistre une action dans les logs
 */
function logAction($action, $details = '') {
    global $pdo;
    $id_utilisateur = getUserId();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    try {
        $stmt = $pdo->prepare("INSERT INTO logs_systeme (id_utilisateur, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_utilisateur, $action, $details, $ip]);
    } catch(PDOException $e) {
        // Silencieux en cas d'erreur
    }
}

/**
 * Formate un prix en euros
 */
/**
 * Récupère un paramètre système
 */
function getParametre($cle, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT valeur FROM parametres WHERE cle = ?");
        $stmt->execute([$cle]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : $default;
    } catch(PDOException $e) {
        return $default;
    }
}

/**
 * Formate un prix avec la devise configurée
 */
function formatPrice($prix) {
    $devise = getParametre('devise', '€');
    return number_format($prix, 0, ',', ' ') . ' ' . $devise;
}
/**
 * Formate une date en français
 */
function formatDate($date, $avecHeure = false) {
    if (empty($date)) return '-';
    $timestamp = strtotime($date);
    $jours = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
    $mois = ['', 'Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'];
    
    $format = $jours[date('w', $timestamp)] . ' ' . date('d', $timestamp) . ' ' . $mois[date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    
    if ($avecHeure) {
        $format .= ' à ' . date('H:i', $timestamp);
    }
    
    return $format;
}

/**
 * Badge de statut coloré (HTML)
 */
function statusBadge($statut) {
    $badges = [
        // Commandes
        'en_attente' => '<span class="badge badge-warning">En attente</span>',
        'confirmee' => '<span class="badge badge-info">Confirmée</span>',
        'en_preparation' => '<span class="badge badge-primary">En préparation</span>',
        'prete' => '<span class="badge badge-success">Prête</span>',
        'livree' => '<span class="badge badge-success">Livrée</span>',
        'annulee' => '<span class="badge badge-danger">Annulée</span>',
        // Devis
        'brouillon' => '<span class="badge badge-secondary">Brouillon</span>',
        'envoye' => '<span class="badge badge-info">Envoyé</span>',
        'accepte' => '<span class="badge badge-success">Accepté</span>',
        'refuse' => '<span class="badge badge-danger">Refusé</span>',
        'expire' => '<span class="badge badge-dark">Expiré</span>',
        // Factures
        'emise' => '<span class="badge badge-info">Émise</span>',
        'payee' => '<span class="badge badge-success">Payée</span>',
        'relancee' => '<span class="badge badge-warning">Relancée</span>',
        // Paiements
        'effectue' => '<span class="badge badge-success">Effectué</span>',
        'echoue' => '<span class="badge badge-danger">Échoué</span>',
        'rembourse' => '<span class="badge badge-secondary">Remboursé</span>',
    ];
    
    return $badges[$statut] ?? '<span class="badge">' . ucfirst($statut) . '</span>';
}

/**
 * Génère un numéro unique (DEV-XXXXX, CMD-XXXXX, etc.)
 */
function generateNumber($prefix, $table, $column) {
    global $pdo;
    $year = date('Y');
    $count = $pdo->query("SELECT COUNT(*) FROM $table WHERE YEAR(date_creation) = $year")->fetchColumn() + 1;
    return $prefix . '-' . $year . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);
}

/**
 * Vérifie si une requête est en POST
 */
function isPost() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Récupère une valeur POST nettoyée
 */
function post($key, $default = '') {
    return isset($_POST[$key]) ? cleanInput($_POST[$key]) : $default;
}

/**
 * Pagination simple
 */
function paginate($page, $perPage, $total) {
    $totalPages = ceil($total / $perPage);
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    
    return [
        'page' => $page,
        'perPage' => $perPage,
        'total' => $total,
        'totalPages' => $totalPages,
        'offset' => $offset
    ];
}
?>