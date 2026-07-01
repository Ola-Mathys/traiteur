<?php
require_once '../includes/auth.php';
checkRole('administrateur');
require_once '../includes/functions.php';

$pageTitle = 'Logs Système';

// Pagination
$page = (int)($_GET['page'] ?? 1);
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Total
$total = $pdo->query("SELECT COUNT(*) FROM logs_systeme")->fetchColumn();
$totalPages = ceil($total / $perPage);

// Logs
$logs = $pdo->prepare("
    SELECT l.*, u.nom, u.prenom, u.email
    FROM logs_systeme l
    LEFT JOIN utilisateurs u ON l.id_utilisateur = u.id_utilisateur
    ORDER BY l.date_action DESC
    LIMIT ? OFFSET ?
");
$logs->execute([$perPage, $offset]);
$listeLogs = $logs->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-history"></i> Logs Système</h1>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list"></i> Historique des actions (<?= $total ?> total)</h3>
    </div>
    
    <?php if(empty($listeLogs)): ?>
    <p style="text-align: center; color: var(--gray); padding: 20px;">Aucun log</p>
    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Utilisateur</th>
                <th>Action</th>
                <th>Détails</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($listeLogs as $l): ?>
            <tr>
                <td><?= formatDate($l['date_action'], true) ?></td>
                <td>
                    <?php if($l['id_utilisateur']): ?>
                        <?= htmlspecialchars(($l['prenom'] ?? 'Inconnu') . ' ' . ($l['nom'] ?? '')) ?>
                        <br><small style="color: var(--gray);"><?= $l['email'] ?? '' ?></small>
                    <?php else: ?>
                        <span style="color: var(--gray);">Système / Visiteur</span>
                    <?php endif; ?>
                </td>
                <td><span class="badge badge-info"><?= $l['action'] ?></span></td>
                <td style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                    <?= htmlspecialchars($l['details'] ?? '-') ?>
                </td>
                <td><small style="color: var(--gray);"><?= $l['ip_address'] ?></small></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <!-- Pagination -->
    <?php if($totalPages > 1): ?>
    <div style="display: flex; justify-content: center; gap: 10px; padding: 20px;">
        <?php if($page > 1): ?>
        <a href="?page=<?= $page-1 ?>" class="btn btn-secondary"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>
        
        <span style="padding: 10px;">Page <?= $page ?> / <?= $totalPages ?></span>
        
        <?php if($page < $totalPages): ?>
        <a href="?page=<?= $page+1 ?>" class="btn btn-secondary"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>