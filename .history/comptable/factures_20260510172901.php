<?php
require_once '../includes/auth.php';
checkRole('comptable');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Factures';

// MARQUER PAYÉ
if (isset($_GET['action']) && $_GET['action'] === 'payer' && isset($_GET['id'])) {

    $idFacture = (int)$_GET['id'];

    $update = $pdo->prepare("
        UPDATE factures
        SET statut = 'payee'
        WHERE id_facture = ?
    ");

    $update->execute([$idFacture]);

    logAction('paiement_facture', "Facture #$idFacture payée");

    setFlash('Facture marquée comme payée !', 'success');

    redirect('/comptable/factures.php');
}

// GÉNÉRER FACTURE
if (isset($_GET['action']) && $_GET['action'] === 'generer' && isset($_GET['id'])) {

    $idCommande = (int)$_GET['id'];

    // Vérifier si existe déjà
    $check = $pdo->prepare("
        SELECT id_facture
        FROM factures
        WHERE id_commande = ?
    ");

    $check->execute([$idCommande]);

    if (!$check->fetch()) {

        // Récupérer montant devis
        $stmt = $pdo->prepare("
            SELECT d.montant_total
            FROM commandes c
            JOIN devis d ON c.id_devis = d.id_devis
            WHERE c.id_commande = ?
        ");

        $stmt->execute([$idCommande]);

        $commande = $stmt->fetch();

        if ($commande) {

            $insert = $pdo->prepare("
                INSERT INTO factures (
                    id_commande,
                    montant_total,
                    statut
                )
                VALUES (?, ?, 'en_attente')
            ");

            $insert->execute([
                $idCommande,
                $commande['montant_total']
            ]);

            logAction('generation_facture', "Facture créée pour commande #$idCommande");

            setFlash('Facture générée avec succès !', 'success');
        }
    }

    redirect('/comptable/factures.php');
}

// FACTURES
$factures = $pdo->query("
    SELECT
        f.*,
        c.id_commande,
        u.nom,
        u.prenom
    FROM factures f

    JOIN commandes c ON f.id_commande = c.id_commande
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur

    ORDER BY f.date_facture DESC
")->fetchAll();

// COMMANDES LIVRÉES SANS FACTURE
$commandesLivrees = $pdo->query("
    SELECT
        c.id_commande,
        u.nom,
        u.prenom,
        d.montant_total
    FROM commandes c

    JOIN devis d ON c.id_devis = d.id_devis
    JOIN clients cl ON c.id_client = cl.id_client
    JOIN utilisateurs u ON cl.id_utilisateur = u.id_utilisateur

    WHERE c.statut = 'livree'

    AND NOT EXISTS (
        SELECT 1
        FROM factures f
        WHERE f.id_commande = c.id_commande
    )
")->fetchAll();

include '../includes/header.php';
?>

<h1>
    <i class="fas fa-file-invoice-dollar"></i>
    Gestion des Factures
</h1>

<!-- COMMANDES À FACTURER -->

<?php if(!empty($commandesLivrees)): ?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">

            <i class="fas fa-plus-circle"></i>
            Commandes à facturer

        </h3>
    </div>

    <table class="data-table">

        <thead>
            <tr>
                <th>Commande</th>
                <th>Client</th>
                <th>Montant</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($commandesLivrees as $c): ?>

            <tr>

                <td>#<?= $c['id_commande'] ?></td>

                <td>
                    <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?>
                </td>

                <td>
                    <?= formatPrice($c['montant_total']) ?>
                </td>

                <td>

                    <a href="<?= BASE_URL ?>/comptable/factures.php?action=generer&id=<?= $c['id_commande'] ?>"
                       class="btn btn-primary"
                       style="padding:5px 10px;font-size:0.8rem;">

                        <i class="fas fa-file-invoice"></i>
                        Générer

                    </a>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php endif; ?>

<!-- FACTURES -->

<div class="card" style="margin-top:20px;">

    <div class="card-header">
        <h3 class="card-title">

            <i class="fas fa-file-invoice-dollar"></i>
            Factures

        </h3>
    </div>

    <?php if(empty($factures)): ?>

        <p style="padding:20px;color:var(--gray);">
            Aucune facture.
        </p>

    <?php else: ?>

    <table class="data-table">

        <thead>
            <tr>
                <th>N°</th>
                <th>Commande</th>
                <th>Client</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($factures as $f): ?>

            <tr>

                <td>#<?= $f['id_facture'] ?></td>

                <td>#<?= $f['id_commande'] ?></td>

                <td>
                    <?= htmlspecialchars($f['prenom'] . ' ' . $f['nom']) ?>
                </td>

                <td>
                    <?= formatPrice($f['montant_total']) ?>
                </td>

                <td>
                    <?= statusBadge($f['statut']) ?>
                </td>

                <td>

                    <?php if($f['statut'] !== 'en_attente'): ?>

                        <a href="<?= BASE_URL ?>/comptable/factures.php?action=payer&id=<?= $f['id_facture'] ?>"
                           class="btn btn-success"
                           style="padding:5px 10px;font-size:0.8rem;">

                            <i class="fas fa-check"></i>
                            Payée

                        </a>

                    <?php else: ?>

                        <span class="badge badge-success">

                            <i class="fas fa-check-double"></i>
                            Réglée

                        </span>

                    <?php endif; ?>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>

    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>