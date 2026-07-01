<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Mon Espace';

// Stats du client
$idClient = $pdo->prepare("SELECT id_client FROM clients WHERE id_utilisateur = ?");
$idClient->execute([getUserId()]);
$client = $idClient->fetch();

$stats = [
    'devis' => 0,
    'commandes' => 0,
    'en_attente' => 0
];

if ($client) {

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM devis WHERE id_client = ?");
    $stmt->execute([$client['id_client']]);
    $stats['devis'] = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM commandes WHERE id_client = ?");
    $stmt->execute([$client['id_client']]);
    $stats['commandes'] = $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM commandes 
        WHERE id_client = ? 
        AND statut IN ('en_attente', 'en_preparation')
    ");
    $stmt->execute([$client['id_client']]);
    $stats['en_attente'] = $stmt->fetchColumn();
}
include '../includes/header.php';
?>

<h1><i class="fas fa-user"></i> Bienvenue, <?= htmlspecialchars($_SESSION['prenom']) ?> !</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-file-invoice"></i> Mes Devis</h3>
        <p class="stat-number"><?= $stats['devis'] ?></p>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-shopping-cart"></i> Commandes</h3>
        <p class="stat-number"><?= $stats['commandes'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--primary);">
        <h3><i class="fas fa-plus-circle"></i> Nouveau</h3>
        <a href="<?= BASE_URL ?>/client/devis.php?action=demander" class="btn btn-primary" style="margin-top:10px;">
            <i class="fas fa-file-signature"></i> Demander un devis
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle"></i> Comment ça marche ?</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div style="text-align: center; padding: 20px;">
            <i class="fas fa-clipboard-list" style="font-size: 2.5rem; color: var(--primary); margin-bottom: 10px;"></i>
            <h4>1. Demandez un devis</h4>
            <p style="color: var(--gray); font-size: 0.9rem;">Décrivez votre événement et vos besoins</p>
        </div>
        <div style="text-align: center; padding: 20px;">
            <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--info); margin-bottom: 10px;"></i>
            <h4>2. Attendez notre réponse</h4>
            <p style="color: var(--gray); font-size: 0.9rem;">Notre commercial vous contactera sous 24h</p>
        </div>
        <div style="text-align: center; padding: 20px;">
            <i class="fas fa-check-circle" style="font-size: 2.5rem; color: var(--success); margin-bottom: 10px;"></i>
            <h4>3. Validez et commandez</h4>
            <p style="color: var(--gray); font-size: 0.9rem;">Acceptez le devis pour confirmer votre commande</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>