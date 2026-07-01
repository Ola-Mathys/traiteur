<?php
require_once '../includes/auth.php';
checkRole('responsable_commercial');
require_once '../includes/functions.php';

$pageTitle = 'Espace Commercial';

// Stats
$stats = [
    'devis_en_attente' => $pdo->query("SELECT COUNT(*) FROM devis WHERE statut = 'brouillon'")->fetchColumn(),
    'devis_envoyes' => $pdo->query("SELECT COUNT(*) FROM devis WHERE statut = 'envoye'")->fetchColumn(),
    'commandes' => $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn(),
    'clients' => $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn()
];

// Derniers devis
$derniersDevis = $pdo->query("
    SELECT d.*, dd.nb_invite, dd.date_prestation, u.nom, u.prenom
    FROM devis d
    JOIN detail_devis dd ON d.id_devis = dd.id_devis
    JOIN clients c ON d.id_client = c.id_client
    JOIN utilisateurs u ON c.id_utilisateur = u.id_utilisateur
    ORDER BY d.date_creation DESC
    LIMIT 5
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-briefcase"></i> Espace Responsable Commercial</h1>

<div class="stats-grid">
    <div class="stat-card alert">
        <h3><i class="fas fa-clock"></i> Devis à traiter</h3>
        <p class="stat-number"><?= $stats['devis_en_attente'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--info);">
        <h3><i class="fas fa-paper-plane"></i> Devis envoyés</h3>
        <p class="stat-number"><?= $stats['devis_envoyes'] ?></p>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-shopping-cart"></i> Commandes</h3>
        <p class="stat-number"><?= $stats['commandes'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--success);">
        <h3><i class="fas fa-users"></i> Clients</h3>
        <p class="stat-number"><?= $stats['clients'] ?></p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-invoice"></i> Derniers devis</h3>
        <a href="<?= BASE_URL ?>/commercial/devis.php" class="btn btn-primary">
            <i class="fas fa-list"></i> Voir tout
        </a>
    </div>
    
    <?php if(empty($derniersDevis)): ?>
    <p style="text-align: center; color: var(--gray); padding: 20px;">Aucun devis</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Date événement</th>
                <th>Invités</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($derniersDevis as $d): ?>
            <tr>
                <td>#<?= $d['id_devis'] ?></td>
                <td><?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?></td>
                <td><?= formatDate($d['date_prestation']) ?></td>
                <td><?= $d['nb_invite'] ?> pers.</td>
                <td><?= statusBadge($d['statut']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
    <a href="<?= BASE_URL ?>/commercial/devis.php" class="card" style="text-decoration: none; color: inherit; text-align: center; padding: 30px;">
        <i class="fas fa-file-invoice" style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
        <h3>Gérer les Devis</h3>
        <p style="color: var(--gray);">Répondre aux demandes de devis</p>
    </a>
    
    <a href="<?= BASE_URL ?>/commercial/commandes.php" class="card" style="text-decoration: none; color: inherit; text-align: center; padding: 30px;">
        <i class="fas fa-shopping-cart" style="font-size: 3rem; color: var(--info); margin-bottom: 15px;"></i>
        <h3>Gérer les Commandes</h3>
        <p style="color: var(--gray);">Suivre et valider les commandes</p>
    </a>
</div>

<?php include '../includes/footer.php'; ?>