<?php
require_once '../includes/auth.php';
checkRole('personnel_service');
require_once '../includes/functions.php';

$pageTitle = 'Espace Personnel';

// Récupérer les prestations assignées à ce personnel
$idPersonnel = $pdo->prepare("SELECT id_personnel FROM personnels WHERE id_utilisateur = ?");
$idPersonnel->execute([getUserId()]);
$p = $idPersonnel->fetch();
$idPers = $p['id_personnel'] ?? 0;

$prestations = $pdo->prepare("
    SELECT a.*, dd.date_prestation, dd.nb_invite, dd.lieu, dd.statut as statut_prestation,
           tp.type_prestation, c.id_commande,
           u.nom as client_nom, u.prenom as client_prenom, u.telephone as client_tel
    FROM affectations a
    JOIN detail_commandes dd ON a.id_detail_commande = dd.id_detail
    JOIN type_prestations tp ON dd.id_prestation = tp.id_prestation
    JOIN commandes c ON dd.id_commande = c.id_commande
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    WHERE a.id_personnel = ?
    ORDER BY dd.date_prestation ASC
");
$prestations->execute([$idPers]);
$mesPrestations = $prestations->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-concierge-bell"></i> Espace Personnel de Service</h1>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tasks"></i> Mes prestations assignées</h3>
    </div>
    
    <?php if(empty($mesPrestations)): ?>
    <div style="text-align: center; padding: 40px;">
        <i class="fas fa-calendar-check" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
        <h3>Aucune prestation</h3>
        <p style="color: var(--gray);">Vous n'avez pas de prestation assignée pour le moment.</p>
    </div>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Commande</th>
                <th>Client</th>
                <th>Événement</th>
                <th>Date</th>
                <th>Lieu</th>
                <th>Invités</th>
                <th>Mon rôle</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($mesPrestations as $p): ?>
            <tr>
                <td>#<?= $p['id_commande'] ?></td>
                <td>
                    <strong><?= htmlspecialchars($p['client_prenom'] . ' ' . $p['client_nom']) ?></strong><br>
                    <small style="color: var(--gray);">📞 <?= $p['client_tel'] ?></small>
                </td>
                <td><?= $p['type_prestation'] ?></td>
                <td><?= formatDate($p['date_prestation']) ?></td>
                <td><?= $p['lieu'] ?: 'Non précisé' ?></td>
                <td><?= $p['nb_invite'] ?> pers.</td>
                <td><?= ucfirst($p['role_prestation']) ?></td>
                <td><?= statusBadge($p['statut_prestation']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>