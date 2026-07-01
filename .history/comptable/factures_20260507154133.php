<?php
require_once '../includes/auth.php';
checkRole('comptable');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Factures';

$action = $_GET['action'] ?? 'liste';

// CRÉER une facture
if ($action === 'creer' && isPost()) {
    $idCommande = (int)post('id_commande');
    $montant = (float)post('montant_total');
    
    if ($idCommande <= 0 || $montant <= 0) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        $pdo->prepare("
            INSERT INTO factures (id_commande, montant_total, statut, id_comptable) 
            VALUES (?, ?, 'emise', ?)
        ")->execute([$idCommande, $montant, getUserId()]);
        
        setFlash('Facture créée avec succès !', 'success');
        redirect('/comptable/factures.php');
    }
}

// MARQUER comme payée
if ($action === 'payer' && isset($_GET['id'])) {
    $idFacture = (int)$_GET['id'];
    $pdo->prepare("UPDATE factures SET statut = 'payee' WHERE id_facture = ?")->execute([$idFacture]);
    
    // Créer le paiement associé
    $facture = $pdo->prepare("SELECT * FROM factures WHERE id_facture = ?");
    $facture->execute([$idFacture]);
    $f = $facture->fetch();
    
    $pdo->prepare("
        INSERT INTO paiements (id_facture, date_paiement, montant, mode_paiement, statut) 
        VALUES (?, NOW(), ?, 'virement', 'effectue')
    ")->execute([$idFacture, $f['montant_total']]);
    
    setFlash('Facture marquée comme payée !', 'success');
    redirect('/comptable/factures.php');
}

// Récupérer les factures
$factures = $pdo->query("
    SELECT f.*, c.id_commande, c.date_commande, u.nom, u.prenom, u.email
    FROM factures f
    JOIN commandes c ON f.id_commande = c.id_commande
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    ORDER BY f.date_facture DESC
")->fetchAll();

// Commandes sans facture (pour création)
$commandesSansFacture = $pdo->query("
    SELECT c.*, u.nom, u.prenom, d.montant_total as montant_devis
    FROM commandes c
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    JOIN devis d ON c.id_devis = d.id_devis
    WHERE c.id_commande NOT IN (SELECT id_commande FROM factures)
    AND c.statut IN ('confirmee', 'en_preparation', 'prete', 'livree')
    ORDER BY c.date_commande DESC
")->fetchAll();

include '../includes/header.php';
?>

<?php if ($action === 'creer'): ?>

<h1><i class="fas fa-plus"></i> Créer une facture</h1>

<div class="card" style="max-width: 600px;">
    <?php if (isset($error)): ?>
        <div class="flash-message flash-error" style="position:static;margin-bottom:15px;"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Commande *</label>
            <select name="id_commande" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                <option value="">-- Choisir une commande --</option>
                <?php foreach($commandesSansFacture as $c): ?>
                <option value="<?= $c['id_commande'] ?>">
                    #<?= $c['id_commande'] ?> - <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?> 
                    (<?= formatPrice($c['montant_devis']) ?>)
                </option>
                <?php endforeach; ?>
            </select>
            <?php if(empty($commandesSansFacture)): ?>
            <small style="color: var(--danger);">Aucune commande eligible à la facturation</small>
            <?php endif; ?>
        </div>
        
        <div class="form-group">
            <label>Montant total (€) *</label>
            <input type="number" name="montant_total" step="0.01" min="0" required placeholder="Ex: 2500.00">
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-plus"></i> Créer la facture
        </button>
        <a href="<?= BASE_URL ?>/comptable/factures.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </form>
</div>

<?php else: ?>

<h1><i class="fas fa-file-invoice-dollar"></i> Gestion des Factures</h1>

<div style="margin-bottom: 20px;">
    <a href="<?= BASE_URL ?>/comptable/factures.php?action=creer" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouvelle facture
    </a>
</div>

<?php if(empty($factures)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Aucune facture</h3>
    <p style="color: var(--gray);">Créez votre première facture.</p>
</div>
<?php else: ?>
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Commande</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($factures as $f): ?>
            <tr>
                <td>#<?= $f['id_facture'] ?></td>
                <td><?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?></td>
                <td>#<?= $f['id_commande'] ?></td>
                <td><?= formatDate($f['date_facture']) ?></td>
                <td><?= formatPrice($f['montant_total']) ?></td>
                <td><?= statusBadge($f['statut']) ?></td>
                <td>
                    <?php if($f['statut'] === 'emise'): ?>
                        <a href="<?= BASE_URL ?>/comptable/factures.php?action=payer&id=<?= $f['id_facture'] ?>" 
                           class="btn btn-success" style="padding: 5px 10px; font-size: 0.8rem;"
                           onclick="return confirm('Marquer cette facture comme payée ?')">
                            <i class="fas fa-check"></i> Payée
                        </a>
                    <?php elseif($f['statut'] === 'payee'): ?>
                        <span class="badge badge-success"><i class="fas fa-check-double"></i> Payée</span>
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