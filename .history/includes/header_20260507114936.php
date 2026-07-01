<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';

$flash = getFlash();
$currentRole = getUserRole();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Gestion Traiteur</title>
    <link rel="stylesheet" href="/traiteur/assets/css/style.css">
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
                <a href="/traiteur/client/" class="<?= strpos($_SERVER['PHP_SELF'], '/client/') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Accueil
                </a>
                <a href="/traiteur/client/catalogue.php" class="<?= strpos($_SERVER['PHP_SELF'], 'catalogue') !== false ? 'active' : '' ?>">
                    <i class="fas fa-book-open"></i> Catalogue
                </a>
                <a href="/traiteur/client/devis.php" class="<?= strpos($_SERVER['PHP_SELF'], 'devis') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice"></i> Mes Devis
                </a>
                <a href="/traiteur/client/mes-commandes.php" class="<?= strpos($_SERVER['PHP_SELF'], 'commandes') !== false ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
            
            <?php elseif ($currentRole === 'responsable_commercial'): ?>
                <a href="/traiteur/commercial/" class="<?= strpos($_SERVER['PHP_SELF'], '/commercial/') !== false && strpos($_SERVER['PHP_SELF'], 'index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/traiteur/commercial/devis.php" class="<?= strpos($_SERVER['PHP_SELF'], 'devis') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice"></i> Devis
                </a>
                <a href="/traiteur/commercial/commandes.php" class="<?= strpos($_SERVER['PHP_SELF'], 'commandes') !== false ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
                <a href="/traiteur/commercial/clients.php" class="<?= strpos($_SERVER['PHP_SELF'], 'clients') !== false ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Clients
                </a>
                <a href="/traiteur/commercial/planning.php" class="<?= strpos($_SERVER['PHP_SELF'], 'planning') !== false ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> Planning
                </a>
            
            <?php elseif ($currentRole === 'chef_cuisinier'): ?>
                <a href="/traiteur/chef/" class="<?= strpos($_SERVER['PHP_SELF'], '/chef/') !== false && strpos($_SERVER['PHP_SELF'], 'index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/traiteur/chef/menus.php" class="<?= strpos($_SERVER['PHP_SELF'], 'menus') !== false ? 'active' : '' ?>">
                    <i class="fas fa-utensils"></i> Menus
                </a>
                <a href="/traiteur/chef/stocks.php" class="<?= strpos($_SERVER['PHP_SELF'], 'stocks') !== false ? 'active' : '' ?>">
                    <i class="fas fa-boxes"></i> Stocks
                </a>
                <a href="/traiteur/chef/commandes.php" class="<?= strpos($_SERVER['PHP_SELF'], 'commandes') !== false ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a>
            
            <?php elseif ($currentRole === 'personnel_service'): ?>
                <a href="/traiteur/personnel/" class="<?= strpos($_SERVER['PHP_SELF'], '/personnel/') !== false && strpos($_SERVER['PHP_SELF'], 'index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/traiteur/personnel/prestations.php" class="<?= strpos($_SERVER['PHP_SELF'], 'prestations') !== false ? 'active' : '' ?>">
                    <i class="fas fa-tasks"></i> Mes Prestations
                </a>
            
            <?php elseif ($currentRole === 'comptable'): ?>
                <a href="/traiteur/comptable/" class="<?= strpos($_SERVER['PHP_SELF'], '/comptable/') !== false && strpos($_SERVER['PHP_SELF'], 'index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/traiteur/comptable/factures.php" class="<?= strpos($_SERVER['PHP_SELF'], 'factures') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar"></i> Factures
                </a>
                <a href="/traiteur/comptable/paiements.php" class="<?= strpos($_SERVER['PHP_SELF'], 'paiements') !== false ? 'active' : '' ?>">
                    <i class="fas fa-credit-card"></i> Paiements
                </a>
            
            <?php elseif ($currentRole === 'administrateur'): ?>
                <a href="/traiteur/admin/" class="<?= strpos($_SERVER['PHP_SELF'], '/admin/') !== false && strpos($_SERVER['PHP_SELF'], 'index') !== false ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/traiteur/admin/utilisateurs.php" class="<?= strpos($_SERVER['PHP_SELF'], 'utilisateurs') !== false ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> Utilisateurs
                </a>
                <a href="/traiteur/admin/logs.php" class="<?= strpos($_SERVER['PHP_SELF'], 'logs') !== false ? 'active' : '' ?>">
                    <i class="fas fa-history"></i> Logs
                </a>
                <a href="/traiteur/admin/parametres.php" class="<?= strpos($_SERVER['PHP_SELF'], 'parametres') !== false ? 'active' : '' ?>">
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
            <a href="/traiteur/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </nav>
    <?php endif; ?>
    
    <main class="main-content"></main>