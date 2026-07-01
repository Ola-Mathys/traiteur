<?php
require_once '../includes/auth.php';
checkRole('comptable');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Paiements';

// Récupérer tous les paiements
$paiements = $pdo->query("
    SELECT p.*, f.id_facture, f.montant_total as montant_facture, u.nom, u.prenom
    FROM paiements p
    JOIN factures f ON p.id_facture = f.id_facture
    JOIN commandes c ON f.id_commande = c.id_commande
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    ORDER BY p.date_paiement DESC
")->fetchAll();

// Stats par mode de paiement
$statsPaiement = $pdo->query("
    SELECT mode_paiement, COUNT(*) as nb, SUM(montant) as total
    FROM paiements
    WHERE statut = 'effectue'
    GROUP BY mode_paiement
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-credit-card"></i> Gestion des Paiements</h1>

<div class="stats-grid" style="margin-bottom: 20px;">
    <?php foreach($statsPaiement as $s): ?>
    <div class="stat-card">
        <h3><?= ucfirst($s['mode_paiement']) ?></h3>
        <p class="stat-number"><?= $s['nb'] ?> paiements</p>
        <p style="color: var(--primary); font-weight: bold;"><?= formatPrice($s['total']) ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-history"></i> Historique des paiements</h3>
    </div>
    
    <?php if(empty($paiements)): ?>
    <p style="text-align: center; color: var(--gray); padding: 20px;">Aucun paiement enregistré</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Facture</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Mode</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($paiements as $p): ?>
            <tr>
                <td>#<?= $p['id_paiement'] ?></td>
                <td><?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?></td>
                <td>#<?= $p['id_facture'] ?></td>
                <td><?= formatDate($p['date_paiement'], true) ?></td>
                <td><?= formatPrice($p['montant']) ?></td>
                <td><?= ucfirst($p['mode_paiement']) ?></td>
                <td><?= statusBadge($p['statut']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>