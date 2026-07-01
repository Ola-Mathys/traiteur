<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Mes Commandes';

// Récupérer l'ID client
$idClientStmt = $pdo->prepare("SELECT id_client FROM clients WHERE id_utilisateur = ?");
$idClientStmt->execute([getUserId()]);
$client = $idClientStmt->fetch();
$idClient = $client['id_client'] ?? 0;

// Récupérer les commandes du client
$commandes = $pdo->prepare("
    SELECT c.*, dd.date_prestation, dd.nb_invite, dd.statut as statut_detail,dd.plats_demandes,
           tp.type_prestation,
           d.montant_total as montant_devis,
           f.id_facture, f.statut as statut_facture
    FROM commandes c
    LEFT JOIN detail_commandes dd ON c.id_commande = dd.id_commande
    LEFT JOIN type_prestations tp ON dd.id_prestation = tp.id_prestation
    LEFT JOIN devis d ON c.id_devis = d.id_devis
    LEFT JOIN factures f ON c.id_commande = f.id_commande
    WHERE c.id_client = ?
    ORDER BY c.date_commande DESC
");
$commandes->execute([$idClient]);
$mesCommandes = $commandes->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-shopping-cart"></i> Mes Commandes</h1>

<?php if(empty($mesCommandes)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Aucune commande</h3>
    <p style="color: var(--gray);">Vous n'avez pas encore de commande.</p>
    <a href="<?= BASE_URL ?>/client/devis.php?action=demander" class="btn btn-primary">
        <i class="fas fa-plus"></i> Faire une demande de devis
    </a>
</div>
<?php else: ?>
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Date commande</th>
                <th>Événement</th>
                <th>Date événement</th>
                <th>Invités</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Facture</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($mesCommandes as $cmd): ?>
            <tr>
                <td>#<?= $cmd['id_commande'] ?></td>
                <td><?= formatDate($cmd['date_commande']) ?></td>
                <td><?= $cmd['type_prestation'] ?: 'Personnalisé' ?></td>
                <td><?= formatDate($cmd['date_prestation']) ?></td>
                <td><?= $cmd['nb_invite'] ?> pers.</td>
                <td>
                    <?php if($cmd['montant_devis'] > 0): ?>
                        <?= formatPrice($cmd['montant_devis']) ?>
                    <?php else: ?>
                        <span style="color: var(--gray);">-</span>
                    <?php endif; ?>
                </td>
                <td><?= statusBadge($cmd['statut']) ?></td>
                <td>
                    <?php if($cmd['id_facture']): ?>
                        <?php if($cmd['statut_facture'] === 'payee'): ?>
                            <span class="badge badge-success"><i class="fas fa-check"></i> Payée</span>
                        <?php else: ?>
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> À payer</span>
                        <?php endif; ?>
                    <?php else: ?>
                        <span style="color: var(--gray); font-size: 0.85rem;">En attente</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>