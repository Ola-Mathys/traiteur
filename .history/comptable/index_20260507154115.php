<?php
require_once '../includes/auth.php';
checkRole('comptable');
require_once '../includes/functions.php';

$pageTitle = 'Espace Comptable';

// Stats
$stats = [
    'factures' => $pdo->query("SELECT COUNT(*) FROM factures")->fetchColumn(),
    'factures_payees' => $pdo->query("SELECT COUNT(*) FROM factures WHERE statut = 'payee'")->fetchColumn(),
    'factures_impayees' => $pdo->query("SELECT COUNT(*) FROM factures WHERE statut = 'emise'")->fetchColumn(),
    'ca_mois' => $pdo->query("SELECT COALESCE(SUM(montant_total), 0) FROM factures WHERE statut = 'payee' AND MONTH(date_facture) = MONTH(NOW()) AND YEAR(date_facture) = YEAR(NOW())")->fetchColumn(),
    'paiements_en_attente' => $pdo->query("SELECT COUNT(*) FROM paiements WHERE statut = 'en_attente'")->fetchColumn()
];

// Dernières factures
$dernieresFactures = $pdo->query("
    SELECT f.*, c.id_commande, u.nom, u.prenom
    FROM factures f
    JOIN commandes c ON f.id_commande = c.id_commande
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    ORDER BY f.date_facture DESC
    LIMIT 5
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-calculator"></i> Espace Comptable</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-file-invoice-dollar"></i> Total Factures</h3>
        <p class="stat-number"><?= $stats['factures'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--success);">
        <h3><i class="fas fa-check-circle"></i> Payées</h3>
        <p class="stat-number"><?= $stats['factures_payees'] ?></p>
    </div>
    <div class="stat-card alert">
        <h3><i class="fas fa-clock"></i> Impayées</h3>
        <p class="stat-number"><?= $stats['factures_impayees'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--info);">
        <h3><i class="fas fa-euro-sign"></i> CA Ce Mois</h3>
        <p class="stat-number"><?= formatPrice($stats['ca_mois']) ?></p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-invoice-dollar"></i> Dernières factures</h3>
        <a href="<?= BASE_URL ?>/comptable/factures.php" class="btn btn-primary">
            <i class="fas fa-list"></i> Voir tout
        </a>
    </div>
    
    <?php if(empty($dernieresFactures)): ?>
    <p style="text-align: center; color: var(--gray); padding: 20px;">Aucune facture</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($dernieresFactures as $f): ?>
            <tr>
                <td>#<?= $f['id_facture'] ?></td>
                <td><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></td>
                <td><?= formatDate($f['date_facture']) ?></td>
                <td><?= formatPrice($f['montant_total']) ?></td>
                <td><?= statusBadge($f['statut']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
    <a href="<?= BASE_URL ?>/comptable/factures.php" class="card" style="text-decoration: none; color: inherit; text-align: center; padding: 30px;">
        <i class="fas fa-file-invoice-dollar" style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
        <h3>Gérer les Factures</h3>
        <p style="color: var(--gray);">Créer et suivre les factures clients</p>
    </a>
    
    <a href="<?= BASE_URL ?>/comptable/paiements.php" class="card" style="text-decoration: none; color: inherit; text-align: center; padding: 30px;">
        <i class="fas fa-credit-card" style="font-size: 3rem; color: var(--success); margin-bottom: 15px;"></i>
        <h3>Gérer les Paiements</h3>
        <p style="color: var(--gray);">Enregistrer et suivre les paiements</p>
    </a>
</div>

<?php include '../includes/footer.php'; ?>