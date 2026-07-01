<?php
require_once '../includes/auth.php';
checkRole('responsable_commercial');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Devis';

$action = $_GET['action'] ?? 'liste';

// TRAITEMENT : Répondre à un devis
if ($action === 'repondre' && isPost()) {
    $idDevis = (int)post('id_devis');
    $montantTotal = (float)post('montant_total');
    $detailsReponse = post('details_reponse');
    
    if ($montantTotal <= 0) {
        $error = 'Veuillez indiquer un montant valide';
    } else {
        $pdo->prepare("UPDATE devis SET montant_total = ?, statut = 'envoye' WHERE id_devis = ?")
            ->execute([$montantTotal, $idDevis]);
        
        logAction('reponse_devis', "Commercial a répondu au devis #$idDevis - Montant: $montantTotal €");
        setFlash('Devis envoyé au client !', 'success');
        redirect('/commercial/devis.php');
    }
}

// Récupérer tous les devis avec infos client
$devisList = $pdo->query("
    SELECT d.*, dd.nb_invite, dd.date_prestation, dd.lieu, dd.plats_demandes,
           dd.description_evenement,
           u.nom as client_nom, u.prenom as client_prenom, u.email as client_email, u.telephone as client_tel
    FROM devis d
    JOIN detail_devis dd ON d.id_devis = dd.id_devis
    JOIN clients c ON d.id_client = c.id_client
    JOIN utilisateurs u ON c.id_utilisateur = u.id_utilisateur
    ORDER BY d.date_creation DESC
")->fetchAll();

include '../includes/header.php';
?>

<?php if ($action === 'repondre' && isset($_GET['id'])): 
    $idDevis = (int)$_GET['id'];
    
    $stmt = $pdo->prepare("
        SELECT d.*, dd.nb_invite, dd.date_prestation, dd.lieu, 
               dd.description_evenement,
               u.nom, u.prenom, u.email, u.telephone
        FROM devis d
        JOIN detail_devis dd ON d.id_devis = dd.id_devis
        JOIN clients c ON d.id_client = c.id_client
        JOIN utilisateurs u ON c.id_utilisateur = u.id_utilisateur
        WHERE d.id_devis = ?
    ");
    $stmt->execute([$idDevis]);
    $devis = $stmt->fetch();
    
    if (!$devis): 
        setFlash('Devis non trouvé', 'error');
        redirect('/commercial/devis.php');
    endif;
?>

<h1><i class="fas fa-reply"></i> Répondre au devis #<?= $idDevis ?></h1>

<div class="card" style="max-width: 800px;">
    <?php if (isset($error)): ?>
        <div class="flash-message flash-error" style="position:static;margin-bottom:15px;"><?= $error ?></div>
    <?php endif; ?>
    
    <!-- INFOS CLIENT -->
    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <h4 style="margin-bottom: 10px;"><i class="fas fa-user"></i> Client</h4>
        <p><strong><?= htmlspecialchars($devis['prenom'] . ' ' . $devis['nom']) ?></strong><br>
        📧 <?= $devis['email'] ?><br>
        📞 <?= $devis['telephone'] ?: 'Non renseigné' ?></p>
    </div>
    
    <!-- DESCRIPTION DE L'ÉVÉNEMENT -->
    <div style="background: #fff5eb; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid var(--primary);">
        <h4 style="margin-bottom: 10px;"><i class="fas fa-pen"></i> Description de l'événement</h4>
        <p style="white-space: pre-wrap;"><?= nl2br(htmlspecialchars($devis['description_evenement'])) ?></p>
    </div>
    
    <!-- DÉTAILS -->
    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div><strong><i class="fas fa-calendar"></i> Date :</strong> <?= formatDate($devis['date_prestation']) ?></div>
            <div><strong><i class="fas fa-users"></i> Invités :</strong> <?= $devis['nb_invite'] ?> personnes</div>
            <div><strong><i class="fas fa-map-marker-alt"></i> Lieu :</strong> <?= $devis['lieu'] ?: 'Non précisé' ?></div>
        </div>
    </div>
    <div style="margin-top:15px;">
    <strong>
        <i class="fas fa-utensils"></i>
        Plats demandés :
    </strong>

    <p style="white-space: pre-wrap;">
        <?= !empty($devis['plats_demandes'])
            ? htmlspecialchars_decode($devis['plats_demandes'])
            : 'Aucun plat précisé'
        ?>
    </p>
</div>
    
    <!-- FORMULAIRE RÉPONSE -->
    <form method="POST" action="">
        <input type="hidden" name="id_devis" value="<?= $idDevis ?>">
        
        <div class="form-group">
            <label><i class="fas fa-euro-sign"></i> Montant total du devis *</label>
            <input type="number" name="montant_total" step="0.01" min="0" required 
                   placeholder="Ex: 2500.00" style="font-size: 1.2rem; padding: 15px;">
        </div>
        
        <div class="form-group">
            <label><i class="fas fa-comment"></i> Détails de la proposition (visible par le client)</label>
            <textarea name="details_reponse" rows="4" 
                placeholder="Décrivez ce qui est inclus dans ce prix (menus, service, boissons, etc.)"></textarea>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-paper-plane"></i> Envoyer le devis au client
        </button>
        <a href="<?= BASE_URL ?>/commercial/devis.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </form>
</div>

<?php else: ?>

<h1><i class="fas fa-file-invoice"></i> Gestion des Devis</h1>

<?php if(empty($devisList)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Aucun devis</h3>
    <p style="color: var(--gray);">Aucune demande pour le moment.</p>
</div>
<?php else: ?>
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Description</th>
                <th>Date</th>
                <th>Invités</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($devisList as $d): ?>
            <tr>
                <td>#<?= $d['id_devis'] ?></td>
                <td>
                    <strong><?= htmlspecialchars($d['client_prenom'] . ' ' . $d['client_nom']) ?></strong><br>
                    <small style="color: var(--gray);"><?= $d['client_tel'] ?></small>
                </td>
                <td>
                    <span style="font-size: 0.85rem; color: var(--gray);">
                        <?= substr(htmlspecialchars($d['description_evenement']), 0, 50) ?>...
                    </span>
                </td>
                <td><?= formatDate($d['date_prestation']) ?></td>
                <td><?= $d['nb_invite'] ?> pers.</td>
                <td>
                    <?php if($d['montant_total'] > 0): ?>
                        <?= formatPrice($d['montant_total']) ?>
                    <?php else: ?>
                        <span style="color: var(--gray);">À définir</span>
                    <?php endif; ?>
                </td>
                <td><?= statusBadge($d['statut']) ?></td>
                <td>
                    <?php if($d['statut'] === 'brouillon'): ?>
                        <a href="<?= BASE_URL ?>/commercial/devis.php?action=repondre&id=<?= $d['id_devis'] ?>" 
                           class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                            <i class="fas fa-reply"></i> Répondre
                        </a>
                    <?php elseif($d['statut'] === 'envoye'): ?>
                        <span style="color: var(--info); font-size: 0.85rem;">
                            <i class="fas fa-clock"></i> En attente client
                        </span>
                    <?php elseif($d['statut'] === 'accepte'): ?>
                        <span class="badge badge-success"><i class="fas fa-check"></i> Accepté</span>
                    <?php elseif($d['statut'] === 'refuse'): ?>
                        <span class="badge badge-danger"><i class="fas fa-times"></i> Refusé</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>