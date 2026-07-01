<?php
require_once '../includes/auth.php';
checkRole('responsable_commercial');
require_once '../includes/functions.php';

$pageTitle = 'Planning';

// Commandes à venir
$evenements = $pdo->query("
    SELECT c.id_commande, dd.date_prestation, dd.nb_invite, tp.type_prestation,
           u.nom, u.prenom, u.telephone
    FROM commandes c
    JOIN detail_commandes dd ON c.id_commande = dd.id_commande
    JOIN type_prestations tp ON dd.id_prestation = tp.id_prestation
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur
    WHERE c.statut IN ('confirmee', 'en_preparation', 'prete')
    AND dd.date_prestation >= CURDATE()
    ORDER BY dd.date_prestation ASC
")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-calendar-alt"></i> Planning des Événements</h1>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Client</th>
                <th>Événement</th>
                <th>Invités</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($evenements as $e): ?>
            <tr>
                <td><?= formatDate($e['date_prestation']) ?></td>
                <td><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></td>
                <td><?= $e['type_prestation'] ?></td>
                <td><?= $e['nb_invite'] ?> pers.</td>
                <td><?= $e['telephone'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($evenements)): ?>
            <tr><td colspan="5" style="text-align:center;color:var(--gray);padding:20px;">Aucun événement à venir</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>