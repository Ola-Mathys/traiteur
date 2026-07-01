<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Mes Devis';

// Récupérer l'ID client
$idClientStmt = $pdo->prepare("SELECT id_client FROM clients WHERE id_utilisateur = ?");
$idClientStmt->execute([getUserId()]);
$client = $idClientStmt->fetch();
$idClient = $client['id_client'] ?? 0;

$action = $_GET['action'] ?? 'liste';

// TRAITEMENT : Soumettre une demande de devis
if ($action === 'demander' && isPost()) {
    $idPrestation = (int)post('id_prestation');
    $nbInvite = (int)post('nb_invite');
    $datePrestation = post('date_prestation');
    $lieu = post('lieu');
    $precisions = post('precisions');
    
    if ($idPrestation <= 0 || $nbInvite <= 0 || empty($datePrestation)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } else {
        // Créer le devis en statut "brouillon" (en attente de réponse commercial)
        $stmt = $pdo->prepare("
            INSERT INTO devis (id_client, date_validite, montant_total, statut) 
            VALUES (?, DATE_ADD(NOW(), INTERVAL 30 DAY), 0, 'brouillon')
        ");
        $stmt->execute([$idClient]);
        $idDevis = $pdo->lastInsertId();
        
        // Ajouter le détail
        $pdo->prepare("
            INSERT INTO detail_devis (id_devis, id_prestation, nb_invite, date_prestation, lieu) 
            VALUES (?, ?, ?, ?, ?)
        ")->execute([$idDevis, $idPrestation, $nbInvite, $datePrestation, $lieu]);
        
        logAction('demande_devis', "Client $idClient a demandé un devis #$idDevis");
        setFlash('Votre demande de devis a été envoyée ! Notre commercial vous répondra sous 24h.', 'success');
        redirect('/client/devis.php');
    }
}

// TRAITEMENT : Accepter ou refuser un devis
if ($action === 'repondre' && isset($_GET['id']) && isset($_GET['reponse'])) {
    $idDevis = (int)$_GET['id'];
    $reponse = $_GET['reponse']; // 'accepte' ou 'refuse'
    
    // Vérifier que le devis appartient bien au client
    $check = $pdo->prepare("SELECT id_devis FROM devis WHERE id_devis = ? AND id_client = ?");
    $check->execute([$idDevis, $idClient]);
    
    if ($check->fetch()) {
        $nouveauStatut = ($reponse === 'accepte') ? 'accepte' : 'refuse';
        $pdo->prepare("UPDATE devis SET statut = ? WHERE id_devis = ?")->execute([$nouveauStatut, $idDevis]);
        
        if ($reponse === 'accepte') {
            // Créer une commande automatiquement
            $pdo->prepare("INSERT INTO commandes (id_client, id_devis, statut) VALUES (?, ?, 'en_attente')")
                ->execute([$idClient, $idDevis]);
            setFlash('Devis accepté ! Votre commande a été créée.', 'success');
        } else {
            setFlash('Devis refusé.', 'info');
        }
        redirect('/client/devis.php');
    }
}

// Récupérer les types de prestations pour le formulaire
$prestations = $pdo->query("SELECT * FROM type_prestations ORDER BY type_prestation")->fetchAll();

// Récupérer les devis du client
$devisList = $pdo->prepare("
    SELECT d.*, dd.nb_invite, dd.date_prestation, dd.lieu,
           tp.type_prestation, tp.tarif_base
    FROM devis d
    JOIN detail_devis dd ON d.id_devis = dd.id_devis
    JOIN type_prestations tp ON dd.id_prestation = tp.id_prestation
    WHERE d.id_client = ?
    ORDER BY d.date_creation DESC
");
$devisList->execute([$idClient]);
$mesDevis = $devisList->fetchAll();

include '../includes/header.php';
?>

<?php if ($action === 'demander'): ?>

<h1><i class="fas fa-file-signature"></i> Demander un devis</h1>

<div class="card" style="max-width: 700px;">
    <?php if (isset($error)): ?>
        <div class="flash-message flash-error" style="position:static;margin-bottom:15px;"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Type de prestation *</label>
            <select name="id_prestation" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                <option value="">-- Choisir --</option>
                <?php foreach($prestations as $p): ?>
                <option value="<?= $p['id_prestation'] ?>">
                    <?= htmlspecialchars($p['type_prestation']) ?> 
                    (à partir de <?= formatPrice($p['tarif_base']) ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-top:15px;">
            <div class="form-group">
                <label>Nombre d'invités *</label>
                <input type="number" name="nb_invite" min="1" required placeholder="Ex: 50">
            </div>
            <div class="form-group">
                <label>Date de l'événement *</label>
                <input type="date" name="date_prestation" required>
            </div>
        </div>
        
        <div class="form-group">
            <label>Lieu de l'événement</label>
            <input type="text" name="lieu" placeholder="Adresse ou nom du lieu">
        </div>
        
        <div class="form-group">
            <label>Précisions / Souhaits particuliers</label>
            <textarea name="precisions" rows="4" placeholder="Allergies, thème, préférences..."></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i> Envoyer ma demande
        </button>
        <a href="<?= BASE_URL ?>/client/devis.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </form>
</div>

<?php else: ?>

<h1><i class="fas fa-file-invoice"></i> Mes Devis</h1>

<div style="margin-bottom: 20px;">
    <a href="<?= BASE_URL ?>/client/devis.php?action=demander" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau devis
    </a>
</div>

<?php if(empty($mesDevis)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-inbox" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Aucun devis</h3>
    <p style="color: var(--gray);">Vous n'avez pas encore demandé de devis.</p>
    <a href="<?= BASE_URL ?>/client/devis.php?action=demander" class="btn btn-primary">
        <i class="fas fa-plus"></i> Faire une demande
    </a>
</div>
<?php else: ?>
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Prestation</th>
                <th>Date événement</th>
                <th>Invités</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($mesDevis as $d): ?>
            <tr>
                <td>#<?= $d['id_devis'] ?></td>
                <td><?= htmlspecialchars($d['type_prestation']) ?></td>
                <td><?= formatDate($d['date_prestation']) ?></td>
                <td><?= $d['nb_invite'] ?> pers.</td>
                <td>
                    <?php if($d['montant_total'] > 0): ?>
                        <?= formatPrice($d['montant_total']) ?>
                    <?php else: ?>
                        <span style="color: var(--gray);">En attente de prix</span>
                    <?php endif; ?>
                </td>
                <td><?= statusBadge($d['statut']) ?></td>
                <td>
                    <?php if($d['statut'] === 'envoye'): ?>
                        <a href="<?= BASE_URL ?>/client/devis.php?action=repondre&id=<?= $d['id_devis'] ?>&reponse=accepte" 
                           class="btn btn-success" style="padding: 5px 10px; font-size: 0.8rem;"
                           onclick="return confirm('Accepter ce devis ? Une commande sera créée.')">
                            <i class="fas fa-check"></i> Accepter
                        </a>
                        <a href="<?= BASE_URL ?>/client/devis.php?action=repondre&id=<?= $d['id_devis'] ?>&reponse=refuse" 
                           class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;"
                           onclick="return confirm('Refuser ce devis ?')">
                            <i class="fas fa-times"></i> Refuser
                        </a>
                    <?php elseif($d['statut'] === 'accepte'): ?>
                        <span class="badge badge-success"><i class="fas fa-check"></i> Accepté</span>
                    <?php elseif($d['statut'] === 'refuse'): ?>
                        <span class="badge badge-danger"><i class="fas fa-times"></i> Refusé</span>
                    <?php else: ?>
                        <span style="color: var(--gray); font-size: 0.85rem;"><i class="fas fa-clock"></i> En cours d'étude</span>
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