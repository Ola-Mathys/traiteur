<?php
require_once '../includes/auth.php';
checkRole('responsable_commercial');
require_once '../includes/functions.php';

$pageTitle = 'Liste des Clients';

$clients = $pdo->query("
    SELECT c.*, u.nom, u.prenom, u.email, u.telephone, u.adresse, u.date_creation
    FROM clients c
    JOIN utilisateurs u ON c.id_utilisateur = u.id_utilisateur
    WHERE u.actif = TRUE
    ORDER BY u.date_creation DESC
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-users"></i> Liste des Clients</h1>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th>Inscription</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($clients as $c): ?>
            <tr>
                <td>#<?= $c['id_client'] ?></td>
                <td><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                <td><?= $c['email'] ?></td>
                <td><?= $c['telephone'] ?: '-' ?></td>
                <td><?= $c['adresse'] ?: '-' ?></td>
                <td><?= formatDate($c['date_creation']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($clients)): ?>
            <tr><td colspan="6" style="text-align:center;color:var(--gray);padding:20px;">Aucun client</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>