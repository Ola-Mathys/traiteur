<?php
require_once '../includes/auth.php';
checkRole('responsable_commercial');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Commandes';

// VALIDER une commande (passer de en_attente à confirmee)
if (isset($_GET['valider']) && is_numeric($_GET['valider'])) {
    $idCmd = (int)$_GET['valider'];
    $pdo->prepare("UPDATE commandes SET statut = 'confirmee' WHERE id_commande = ? AND statut = 'en_attente'")
        ->execute([$idCmd]);
    setFlash('Commande validée ! Le chef cuisinier peut commencer la préparation.', 'success');
    redirect('/commercial/commandes.php');
}

// ANNULER une commande
if (isset($_GET['annuler']) && is_numeric($_GET['annuler'])) {
    $idCmd = (int)$_GET['annuler'];
    $pdo->prepare("UPDATE commandes SET statut = 'annulee' WHERE id_commande = ?")->execute([$idCmd]);
    setFlash('Commande annulée.', 'info');
    redirect('/commercial/commandes.php');
}

// Récupérer toutes les commandes
$commandes = $pdo->query("
    SELECT c.*, u.nom, u.prenom, u.email, u.telephone,
           dd.date_prestation, dd.nb_invite, tp.type_prestation,
           d.montant_total as montant_devis
    FROM commandes c
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    JOIN detail_commandes dd ON c.id_commande = dd.id_commande
    JOIN type_prestations tp ON dd.id_prestation = tp.id_prestation
    JOIN devis d ON c.id_devis = d.id_devis
    ORDER BY c.date_commande DESC
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-shopping-cart"></i> Gestion des Commandes</h1>

<?php if(empty($commandes)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Aucune commande</h3>
    <p style="color: var(--gray);">Pas de commande pour le moment.</p>
</div>
<?php else: ?>
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Événement</th>
                <th>Date</th>
                <th>Invités</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($commandes as $c): ?>
            <tr>
                <td>#<?= $c['id_commande'] ?></td>
                <td>
                    <strong><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></strong><br>
                    <small style="color: var(--gray);">📞 <?= $c['telephone'] ?></small>
                </td>
                <td><?= $c['type_prestation'] ?></td>
                <td><?= formatDate($c['date_prestation']) ?></td>
                <td><?= $c['nb_invite'] ?> pers.</td>
                <td><?= formatPrice($c['montant_devis']) ?></td>
                <td><?= statusBadge($c['statut']) ?></td>
                <td>
                    <?php if($c['statut'] === 'en_attente'): ?>
                        <a href="<?= BASE_URL ?>/commercial/commandes.php?valider=<?= $c['id_commande'] ?>" 
                           class="btn btn-success" style="padding: 5px 10px; font-size: 0.8rem;"
                           onclick="return confirm('Valider cette commande ?')">
                            <i class="fas fa-check"></i> Valider
                        </a>
                        <a href="<?= BASE_URL ?>/commercial/commandes.php?annuler=<?= $c['id_commande'] ?>" 
                           class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;"
                           onclick="return confirm('Annuler cette commande ?')">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    <?php elseif($c['statut'] === 'confirmee'): ?>
                        <span style="color: var(--info); font-size: 0.85rem;">
                            <i class="fas fa-clock"></i> En préparation
                        </span>
                    <?php elseif($c['statut'] === 'livree'): ?>
                        <span class="badge badge-success"><i class="fas fa-check-double"></i> Terminée</span>
                    <?php elseif($c['statut'] === 'annulee'): ?>
                        <span class="badge badge-danger"><i class="fas fa-times"></i> Annulée</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>