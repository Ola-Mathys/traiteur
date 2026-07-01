<?php
require_once '../includes/auth.php';
checkRole('administrateur');
require_once '../includes/functions.php';

$pageTitle = 'Tableau de bord Admin';

// Statistiques globales
$stats = [
    'total_users' => $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE actif = TRUE")->fetchColumn(),
    'clients' => $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE id_role = 1 AND actif = TRUE")->fetchColumn(),
    'staff' => $pdo->query("SELECT COUNT(*) FROM utilisateurs WHERE id_role != 1 AND actif = TRUE")->fetchColumn(),
    'commandes' => $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn(),
    'commandes_attente' => $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut = 'en_attente'")->fetchColumn(),
    'ca_total' => $pdo->query("SELECT COALESCE(SUM(montant_total), 0) FROM factures WHERE statut = 'payee'")->fetchColumn(),
    'devis' => $pdo->query("SELECT COUNT(*) FROM devis")->fetchColumn(),
    'menus' => $pdo->query("SELECT COUNT(*) FROM menus WHERE disponible = TRUE")->fetchColumn()
];

// Dernières connexions
$recent_users = $pdo->query("
    SELECT u.nom, u.prenom, r.nom_role, u.derniere_connexion 
    FROM utilisateurs u 
    JOIN roles r ON u.id_role = r.id_role 
    WHERE u.derniere_connexion IS NOT NULL AND u.actif = TRUE
    ORDER BY u.derniere_connexion DESC 
    LIMIT 5
")->fetchAll();

// Dernières commandes
$recent_commandes = $pdo->query("
    SELECT c.id_commande, c.date_commande, c.statut, 
           cl.nom, cl.prenom 
    FROM commandes c
    JOIN clients cli ON c.id_client = cli.id_client
    JOIN utilisateurs cl ON cli.id_utilisateur = cl.id_utilisateur
    ORDER BY c.date_commande DESC
    LIMIT 5
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-shield-alt"></i> Espace Administrateur - PrestigeTraiteur</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-users"></i> Total Utilisateurs</h3>
        <p class="stat-number"><?= $stats['total_users'] ?></p>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-user"></i> Clients</h3>
        <p class="stat-number"><?= $stats['clients'] ?></p>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-briefcase"></i> Staff</h3>
        <p class="stat-number"><?= $stats['staff'] ?></p>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-shopping-cart"></i> Commandes</h3>
        <p class="stat-number"><?= $stats['commandes'] ?></p>
    </div>
    <div class="stat-card alert">
        <h3><i class="fas fa-clock"></i> En attente</h3>
        <p class="stat-number"><?= $stats['commandes_attente'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--success);">
        <h3><i class="fas fa-euro-sign"></i> CA Total</h3>
        <p class="stat-number"><?= formatPrice($stats['ca_total']) ?></p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-history"></i> Connexions récentes</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Rôle</th>
                    <th>Dernière connexion</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent_users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                    <td><?= ucfirst(str_replace('_', ' ', $u['nom_role'])) ?></td>
                    <td><?= formatDate($u['derniere_connexion'], true) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recent_users)): ?>
                <tr><td colspan="3" style="text-align:center;color:var(--gray);">Aucune connexion récente</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-shopping-cart"></i> Dernières commandes</h3>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent_commandes as $c): ?>
                <tr>
                    <td>#<?= $c['id_commande'] ?></td>
                    <td><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                    <td><?= formatDate($c['date_commande']) ?></td>
                    <td><?= statusBadge($c['statut']) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recent_commandes)): ?>
                <tr><td colspan="4" style="text-align:center;color:var(--gray);">Aucune commande</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cog"></i> Accès rapide</h3>
    </div>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="<?= BASE_URL ?>/admin/utilisateurs.php" class="btn btn-primary">
            <i class="fas fa-users-cog"></i> Gérer les utilisateurs
        </a>
        <a href="<?= BASE_URL ?>/admin/logs.php" class="btn btn-info">
            <i class="fas fa-history"></i> Voir les logs
        </a>
        <a href="<?= BASE_URL ?>/client/catalogue.php" class="btn btn-success" target="_blank">
            <i class="fas fa-eye"></i> Voir le catalogue (client)
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>