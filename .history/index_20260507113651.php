<?php
require_once '../includes/auth.php';
checkAuth('administrateur');
require_once '../includes/db.php';

// Stats globales
$stats = [
    'clients' => $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn(),
    'commandes' => $pdo->query("SELECT COUNT(*) FROM commandes")->fetchColumn(),
    'ca_total' => $pdo->query("SELECT COALESCE(SUM(montant_total),0) FROM factures WHERE statut='payee'")->fetchColumn(),
    'en_attente' => $pdo->query("SELECT COUNT(*) FROM commandes WHERE statut='en_attente'")->fetchColumn()
];

// Dernières connexions
$recent_users = $pdo->query("
    SELECT nom, prenom, nom_role, derniere_connexion 
    FROM utilisateurs u 
    JOIN roles r ON u.id_role = r.id_role 
    WHERE derniere_connexion IS NOT NULL 
    ORDER BY derniere_connexion DESC 
    LIMIT 5
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Tableau de bord</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <main class="admin-dashboard">
        <h1>🔴 Espace Administrateur</h1>
        
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Clients</h3>
                <p class="stat-number"><?= $stats['clients'] ?></p>
            </div>
            <div class="stat-card">
                <h3>Commandes</h3>
                <p class="stat-number"><?= $stats['commandes'] ?></p>
            </div>
            <div class="stat-card">
                <h3>CA Total</h3>
                <p class="stat-number"><?= number_format($stats['ca_total'], 2, ',', ' ') ?> €</p>
            </div>
            <div class="stat-card alert">
                <h3>En attente</h3>
                <p class="stat-number"><?= $stats['en_attente'] ?></p>
            </div>
        </div>
        
        <div class="admin-menu">
            <a href="utilisateurs.php" class="btn-admin">👥 Gérer les utilisateurs</a>
            <a href="stats.php" class="btn-admin">📊 Statistiques détaillées</a>
            <a href="logs.php" class="btn-admin">📜 Logs système</a>
            <a href="parametres.php" class="btn-admin">⚙️ Paramètres</a>
        </div>
        
        <h2>Connexions récentes</h2>
        <table>
            <tr>
                <th>Utilisateur</th>
                <th>Rôle</th>
                <th>Dernière connexion</th>
            </tr>
            <?php foreach($recent_users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                <td><?= $u['nom_role'] ?></td>
                <td><?= $u['derniere_connexion'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>