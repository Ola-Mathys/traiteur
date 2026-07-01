<?php
require_once '../includes/auth.php';
checkRole('personnel_service');
require_once '../includes/functions.php';

$pageTitle = 'Mes Prestations';

// CHANGER STATUT → LIVRÉE
if (isset($_GET['action']) && $_GET['action'] === 'livrer' && isset($_GET['id'])) {

    $idCommande = (int)$_GET['id'];

    $update = $pdo->prepare("
        UPDATE commandes
        SET statut = 'livree'
        WHERE id_commande = ?
    ");

    $update->execute([$idCommande]);

    logAction('livraison_commande', "Commande #$idCommande livrée");

    setFlash('Commande marquée comme livrée !', 'success');

    redirect('/personnel/prestations.php');
}

// COMMANDES À LIVRER
$prestations = $pdo->query("
    SELECT
        c.id_commande,
        c.statut,
        c.details_menu,
        cl.nom,
        cl.prenom,
        dd.date_prestation,
        dd.lieu,
        dd.nb_invite
    FROM commandes c

    JOIN clients cli ON c.id_client = cli.id_client
    JOIN utilisateurs cl ON cli.id_utilisateur = cl.id_utilisateur

    LEFT JOIN detail_devis dd
        ON c.id_devis = dd.id_devis

    WHERE c.statut IN ('prete', 'livree')

    ORDER BY dd.date_prestation ASC
")->fetchAll();

include '../includes/header.php';
?>

<h1>
    <i class="fas fa-truck"></i>
    Prestations & Livraisons
</h1>

<?php if(empty($prestations)): ?>

<div class="card" style="text-align:center;padding:40px;">

    <i class="fas fa-inbox"
       style="font-size:3rem;color:var(--gray);margin-bottom:15px;"></i>

    <h3>Aucune prestation</h3>

    <p style="color:var(--gray);">
        Aucun événement à gérer actuellement.
    </p>

</div>

<?php else: ?>

<div class="card">

    <table class="data-table">

        <thead>
            <tr>
                <th>N°</th>
                <th>Client</th>
                <th>Date</th>
                <th>Lieu</th>
                <th>Invités</th>
                <th>Menu</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach($prestations as $p): ?>

            <tr>

                <td>
                    #<?= $p['id_commande'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?>
                </td>

                <td>
                    <?= formatDate($p['date_prestation']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($p['lieu']) ?>
                </td>

                <td>
                    <?= $p['nb_invite'] ?> pers.
                </td>

                <td style="max-width:350px;">

                    <div style="
                        max-height:180px;
                        overflow:auto;
                        white-space:pre-wrap;
                        font-size:0.85rem;
                    ">

                        <?= nl2br(htmlspecialchars($p['details_menu'])) ?>

                    </div>

                </td>

                <td>
                    <?= statusBadge($p['statut']) ?>
                </td>

                <td>

                    <?php if($p['statut'] === 'prete'): ?>

                        <a href="<?= BASE_URL ?>/personnel/prestations.php?action=livrer&id=<?= $p['id_commande'] ?>"
                           class="btn btn-success"
                           style="padding:5px 10px;font-size:0.8rem;"
                           onclick="return confirm('Marquer cette commande comme livrée ?')">

                            <i class="fas fa-check"></i>
                            Livrée

                        </a>

                    <?php else: ?>

                        <span class="badge badge-success">

                            <i class="fas fa-check-double"></i>
                            Terminée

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