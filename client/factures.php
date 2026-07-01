<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Mes Factures';

// ID CLIENT
$stmt = $pdo->prepare("
    SELECT id_client
    FROM clients
    WHERE id_utilisateur = ?
");

$stmt->execute([getUserId()]);

$client = $stmt->fetch();

$idClient = $client['id_client'] ?? 0;

// CHOISIR MODE PAIEMENT
if (
    isset($_GET['action']) &&
    $_GET['action'] === 'payer' &&
    isset($_GET['id']) &&
    isPost()
) {

    $idFacture = (int)$_GET['id'];

    $mode = post('mode_paiement');

    $update = $pdo->prepare("
        UPDATE factures
        SET
            mode_paiement = ?,
            statut = 'en_attente'
        WHERE id_facture = ?
    ");

    $update->execute([$mode, $idFacture]);

    setFlash(
        'Votre demande de paiement a été envoyée au comptable.',
        'success'
    );

    redirect('/client/factures.php');
}

// FACTURES CLIENT
$factures = $pdo->prepare("
    SELECT
        f.*,
        c.id_commande
    FROM factures f

    JOIN commandes c ON f.id_commande = c.id_commande

    WHERE c.id_client = ?

    ORDER BY f.date_facture DESC
");

$factures->execute([$idClient]);

$factures = $factures->fetchAll();

include '../includes/header.php';
?>

<h1>
    <i class="fas fa-file-invoice-dollar"></i>
    Mes Factures
</h1>

<?php if(empty($factures)): ?>

<div class="card" style="text-align:center;padding:40px;">

    <i class="fas fa-inbox"
       style="font-size:3rem;color:var(--gray);margin-bottom:15px;"></i>

    <h3>Aucune facture</h3>

</div>

<?php else: ?>

<div class="card">

<table class="data-table">

    <thead>
        <tr>
            <th>Facture</th>
            <th>Commande</th>
            <th>Montant</th>
            <th>Mode</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($factures as $f): ?>

        <tr>

            <td>#<?= $f['id_facture'] ?></td>

            <td>#<?= $f['id_commande'] ?></td>

            <td><?= formatPrice($f['montant_total']) ?></td>

            <td>
                <?= $f['mode_paiement'] ?: '-' ?>
            </td>

            <td>
                <?= statusBadge($f['statut']) ?>
            </td>

            <td>

                <?php if($f['statut'] !== 'payee'): ?>

                <form method="POST"
                      action="?action=payer&id=<?= $f['id_facture'] ?>">

                    <select name="mode_paiement"
                            required
                            style="padding:8px;border-radius:5px;">

                        <option value="">Paiement</option>

                        <option value="Mobile Money">
                            Mobile Money
                        </option>

                        <option value="Carte Bancaire">
                            Carte Bancaire
                        </option>

                        <option value="Espèces">
                            Espèces
                        </option>

                        <option value="Virement">
                            Virement
                        </option>

                    </select>

                    <button type="submit"
                            class="btn btn-success"
                            style="padding:5px 10px;font-size:0.8rem;">

                        <i class="fas fa-credit-card"></i>
                        Payer

                    </button>

                </form>

                <?php else: ?>

                    <span class="badge badge-success">

                        <i class="fas fa-check-double"></i>
                        Payée

                    </span>

                <?php endif; ?>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

</div>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>