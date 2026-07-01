<?php
require_once '../includes/auth.php';
checkRole('chef_cuisinier');
require_once '../includes/functions.php';

$pageTitle = 'Commandes à préparer';

// TRAITEMENT : changer statut commande
if (isset($_GET['action']) && isset($_GET['id'])) {

    $idCommande = (int)$_GET['id'];
    $action = $_GET['action'];

    $nouveauStatut = '';

    if ($action === 'preparer') {
        $nouveauStatut = 'en_preparation';
    }
    elseif ($action === 'prete') {
        $nouveauStatut = 'prete';
    }
    elseif ($action === 'livree') {
        $nouveauStatut = 'livree';
    }

    if ($nouveauStatut) {

        $pdo->prepare("
            UPDATE commandes
            SET statut = ?
            WHERE id_commande = ?
        ")->execute([
            $nouveauStatut,
            $idCommande
        ]);

        logAction(
            'maj_commande',
            "Chef a mis commande #$idCommande en '$nouveauStatut'"
        );

        setFlash('Statut mis à jour !', 'success');

        redirect('/chef/commandes.php');
    }
}

// RÉCUPÉRATION COMMANDES
$commandes = $pdo->query("
    SELECT
        c.id_commande,
        c.statut,

        u.nom,
        u.prenom,

        dd.date_prestation,
        dd.nb_invite,
        dd.description_evenement,
        dd.plats_demandes

    FROM commandes c

    JOIN clients cl
    ON c.id_client = cl.id_client

    JOIN utilisateurs u
    ON cl.id_utilisateur = u.id_utilisateur

    LEFT JOIN detail_devis dd
    ON c.id_devis = dd.id_devis

    ORDER BY dd.date_prestation ASC
")->fetchAll();

include '../includes/header.php';
?>

<h1>
    <i class="fas fa-utensils"></i>
    Commandes à préparer
</h1>

<?php if(empty($commandes)): ?>

<div class="card" style="text-align:center;padding:40px;">

    <i class="fas fa-inbox"
       style="font-size:3rem;color:var(--gray);margin-bottom:15px;">
    </i>

    <h3>Aucune commande</h3>

    <p style="color:var(--gray);">
        Aucune commande à préparer pour le moment.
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
                <th>Invités</th>
                <th>Événement</th>
                <th>Plats demandés</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($commandes as $c): ?>

            <tr>

                <td>
                    #<?= $c['id_commande'] ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $c['prenom'] . ' ' . $c['nom']
                    ) ?>
                </td>

                <td>
                    <?= formatDate($c['date_prestation']) ?>
                </td>

                <td>
                    <?= $c['nb_invite'] ?> pers.
                </td>

                <td style="min-width:250px;">

                    <?= !empty($c['description_evenement'])
                        ? nl2br(
                            htmlspecialchars_decode(
                                $c['description_evenement']
                            )
                        )
                        : '<span style="color:gray;">Aucune description</span>'
                    ?>

                </td>

                <td style="min-width:250px;">

                    <?= !empty($c['plats_demandes'])
                        ? nl2br(
                            htmlspecialchars_decode(
                                $c['plats_demandes']
                            )
                        )
                        : '<span style="color:gray;">Aucun menu demandé</span>'
                    ?>

                </td>

                <td>
                    <?= statusBadge($c['statut']) ?>
                </td>

                <td>

                    <?php if($c['statut'] === 'en_attente'): ?>

                        <a href="<?= BASE_URL ?>/chef/commandes.php?action=preparer&id=<?= $c['id_commande'] ?>"
                           class="btn btn-primary"
                           style="padding:5px 10px;font-size:0.8rem;">

                            <i class="fas fa-play"></i>
                            Préparer

                        </a>

                    <?php elseif($c['statut'] === 'en_preparation'): ?>

                        <a href="<?= BASE_URL ?>/chef/commandes.php?action=prete&id=<?= $c['id_commande'] ?>"
                           class="btn btn-success"
                           style="padding:5px 10px;font-size:0.8rem;">

                            <i class="fas fa-check"></i>
                            Prête

                        </a>

                    <?php elseif($c['statut'] === 'prete'): ?>

                        <a href="<?= BASE_URL ?>/chef/commandes.php?action=livree&id=<?= $c['id_commande'] ?>"
                           class="btn btn-info"
                           style="padding:5px 10px;font-size:0.8rem;">

                            <i class="fas fa-truck"></i>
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