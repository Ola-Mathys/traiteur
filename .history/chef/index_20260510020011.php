<?php
require_once '../includes/auth.php';
checkRole('chef_cuisinier');
require_once '../includes/functions.php';

$pageTitle = 'Espace Chef';

// Stats chef
$idPersonnel = $pdo->prepare("SELECT id_personnel FROM personnels WHERE id_utilisateur = ?");
$idPersonnel->execute([getUserId()]);
$chef = $idPersonnel->fetch();
$idChef = $chef['id_personnel'] ?? 0;

$stats = [
    'menus' => $pdo->query("SELECT COUNT(*) FROM menus WHERE id_chef = $idChef")->fetchColumn(),
    'stocks' => $pdo->query("SELECT COUNT(*) FROM stocks WHERE id_chef = $idChef")->fetchColumn(),
    'commandes_en_cours' => $pdo->query("
     SELECT COUNT(*) 
     FROM commandes 
     WHERE statut IN ('en_attente', 'en_preparation')
     ")->fetchColumn(),
    'alertes_stock' => $pdo->query("SELECT COUNT(*) FROM stocks WHERE quantite <= seuil_alerte")->fetchColumn()
];

// Commandes à préparer
$commandes = $pdo->query("
    SELECT c.*, 
           cl.nom, 
           cl.prenom,
           dd.date_prestation,
           dd.nb_invite,
           dd.description_evenement
    FROM commandes c
    JOIN clients cli ON c.id_client = cli.id_client
    JOIN utilisateurs cl ON cli.id_utilisateur = cl.id_utilisateur
    LEFT JOIN devis d ON c.id_devis = d.id_devis
    LEFT JOIN detail_devis dd ON d.id_devis = dd.id_devis
    WHERE c.statut IN ('en_attente', 'en_preparation')
    ORDER BY dd.date_prestation ASC
    LIMIT 5
")->fetchAll();
include '../includes/header.php';
?>

<h1><i class="fas fa-chef-hat"></i> Espace Chef Cuisinier</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3><i class="fas fa-utensils"></i> Mes Menus</h3>
        <p class="stat-number"><?= $stats['menus'] ?></p>
    </div>
    <div class="stat-card">
        <h3><i class="fas fa-boxes"></i> Stocks</h3>
        <p class="stat-number"><?= $stats['stocks'] ?></p>
    </div>
    <div class="stat-card alert">
        <h3><i class="fas fa-exclamation-triangle"></i> Alertes Stock</h3>
        <p class="stat-number"><?= $stats['alertes_stock'] ?></p>
    </div>
    <div class="stat-card" style="border-left-color: var(--info);">
        <h3><i class="fas fa-shopping-cart"></i> À préparer</h3>
        <p class="stat-number"><?= $stats['commandes_en_cours'] ?></p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-tasks"></i> Commandes à préparer</h3>
        <a href="<?= BASE_URL ?>/chef/commandes.php" class="btn btn-primary">
            <i class="fas fa-list"></i> Voir tout
        </a>
    </div>
    
    <?php if(empty($commandes)): ?>
    <p style="text-align: center; color: var(--gray); padding: 20px;">Aucune commande en cours</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Événement</th>
                <th>Date</th>
                <th>Invités</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($commandes as $c): ?>
            <tr>
                <td>#<?= $c['id_commande'] ?></td>
                <td><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                <td><?= htmlspecialchars(substr($c['description_evenement'], 0, 40)) ?>...</td>
                <td><?= formatDate($c['date_prestation']) ?></td>
                <td><?= $c['nb_invite'] ?> pers.</td>
                <td><?= statusBadge($c['statut']) ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/chef/commandes.php?action=preparer&id=<?= $c['id_commande'] ?>" 
                       class="btn btn-success" style="padding: 5px 10px; font-size: 0.8rem;">
                        <i class="fas fa-play"></i> Préparer
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
    <a href="<?= BASE_URL ?>/chef/menus.php" class="card" style="text-decoration: none; color: inherit; text-align: center; padding: 30px;">
        <i class="fas fa-utensils" style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
        <h3>Gérer les Menus</h3>
        <p style="color: var(--gray);">Créer et modifier les menus proposés</p>
    </a>
    
    <a href="<?= BASE_URL ?>/chef/stocks.php" class="card" style="text-decoration: none; color: inherit; text-align: center; padding: 30px;">
        <i class="fas fa-boxes" style="font-size: 3rem; color: var(--warning); margin-bottom: 15px;"></i>
        <h3>Gérer les Stocks</h3>
        <p style="color: var(--gray);">Inventaire et alertes des ingrédients</p>
    </a>
</div>

<?php include '../includes/footer.php'; ?>