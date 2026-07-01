<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$flash = getFlash();
$currentRole = getUserRole();
$currentPage = $_SERVER['PHP_SELF'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Gestion Traiteur</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php if ($flash): ?>
    <div class="flash-message flash-<?= $flash['type'] ?>" id="flashMessage">
        <?= $flash['message'] ?>
        <button onclick="this.parentElement.remove()">×</button>
    </div>
    <?php endif; ?>

    <?php if (isLoggedIn()): ?>
    <nav class="main-nav">
        <div class="nav-brand">
            <i class="fas fa-utensils"></i>
            <span>Traiteur Pro</span>
        </div>
        
        <div class="nav-links">
            <?php if ($currentRole === 'client'): ?>
                <a href="<?= BASE_URL ?>/client/" class="<?= strpos($currentPage, '/client/index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Accueil
                </a>
                <a href="<?= BASE_URL ?>/client/catalogue.php" class="<?= strpos($currentPage, 'catalogue') !== false ? 'active' : '' ?>">
                    <i class="fas fa-book-open"></i> Catalogue
                </a>
                <a href="<?= BASE_URL ?>/client/devis.php" class="<?= strpos($currentPage, 'devis') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice"></i> Mes Devis
                </a>
                <a href="<?= BASE_URL ?>/client/mes-commandes.php" class="<?= strpos($currentPage, 'commandes') !== false ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
                 <a href="<?= BASE_URL ?>/client/factures.php"
                  class="<?= strpos($currentPage, 'factures') !== false ? 'active' : '' ?>">
                 <i class="fas fa-file-invoice-dollar"></i> Factures
                 </a>
            
            <?php elseif ($currentRole === 'responsable_commercial'): ?>
                <a href="<?= BASE_URL ?>/commercial/" class="<?= strpos($currentPage, '/commercial/index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/commercial/devis.php" class="<?= strpos($currentPage, 'devis') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice"></i> Devis
                </a>
                <a href="<?= BASE_URL ?>/commercial/commandes.php" class="<?= strpos($currentPage, 'commandes') !== false ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
                <a href="<?= BASE_URL ?>/commercial/clients.php" class="<?= strpos($currentPage, 'clients') !== false ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Clients
                </a>
                <a href="<?= BASE_URL ?>/commercial/planning.php" class="<?= strpos($currentPage, 'planning') !== false ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> Planning
                </a>
            
            <?php elseif ($currentRole === 'chef_cuisinier'): ?>
                <a href="<?= BASE_URL ?>/chef/" class="<?= strpos($currentPage, '/chef/index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/chef/menus.php" class="<?= strpos($currentPage, 'menus') !== false ? 'active' : '' ?>">
                    <i class="fas fa-utensils"></i> Menus
                </a>
                <a href="<?= BASE_URL ?>/chef/stocks.php" class="<?= strpos($currentPage, 'stocks') !== false ? 'active' : '' ?>">
                    <i class="fas fa-boxes"></i> Stocks
                </a>
                <a href="<?= BASE_URL ?>/chef/commandes.php" class="<?= strpos($currentPage, 'commandes') !== false ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
            
            <?php elseif ($currentRole === 'personnel_service'): ?>
                <a href="<?= BASE_URL ?>/personnel/" class="<?= strpos($currentPage, '/personnel/index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/personnel/prestations.php" class="<?= strpos($currentPage, 'prestations') !== false ? 'active' : '' ?>">
                    <i class="fas fa-tasks"></i> Mes Prestations
                </a>
            
            <?php elseif ($currentRole === 'comptable'): ?>
                <a href="<?= BASE_URL ?>/comptable/" class="<?= strpos($currentPage, '/comptable/index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/comptable/factures.php" class="<?= strpos($currentPage, 'factures') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar"></i> Factures
                </a>
                <a href="<?= BASE_URL ?>/comptable/paiements.php" class="<?= strpos($currentPage, 'paiements') !== false ? 'active' : '' ?>">
                    <i class="fas fa-credit-card"></i> Paiements
                </a>
            
            <?php elseif ($currentRole === 'administrateur'): ?>
                <a href="<?= BASE_URL ?>/admin/" class="<?= strpos($currentPage, '/admin/index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="<?= BASE_URL ?>/admin/utilisateurs.php" class="<?= strpos($currentPage, 'utilisateurs') !== false ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> Utilisateurs
                </a>
                <a href="<?= BASE_URL ?>/admin/logs.php" class="<?= strpos($currentPage, 'logs') !== false ? 'active' : '' ?>">
                    <i class="fas fa-history"></i> Logs
                </a>
                <a href="<?= BASE_URL ?>/admin/parametres.php" class="<?= strpos($currentPage, 'parametres') !== false ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i> Paramètres
                </a>
            <?php endif; ?>
        </div>
        
        <div class="nav-user">
            <span class="user-name">
                <i class="fas fa-user-circle"></i>
                <?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?>
                <small>(<?= ucfirst(str_replace('_', ' ', $currentRole)) ?>)</small>
            </span>
            <a href="<?= BASE_URL ?>/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="main-content">