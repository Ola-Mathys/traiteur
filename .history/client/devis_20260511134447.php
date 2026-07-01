<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Mes Devis';

// Récupérer l'ID client
$idClientStmt = $pdo->prepare("SELECT id_client FROM clients WHERE id_utilisateur = ?");
$idClientStmt->execute([getUserId()]);
$client = $idClientStmt->fetch();
$idClient = $client['id_client'] ?? 0;

$action = $_GET['action'] ?? 'liste';

// TRAITEMENT : Soumettre une demande de devis
if ($action === 'demander' && isPost()) {

    $nbInvite = (int)post('nb_invite');
    $datePrestation = post('date_prestation');
    $lieu = post('lieu');
    $description = post('description_evenement');

   
    if (
        $nbInvite <= 0 ||
        empty($datePrestation) ||
        empty($description)
    ) {

        $error = 'Veuillez remplir tous les champs obligatoires';

    } else {

        // Création du devis
        $stmt = $pdo->prepare("
            INSERT INTO devis (
                id_client,
                date_validite,
                montant_total,
                statut
            )
            VALUES (
                ?,
                DATE_ADD(NOW(), INTERVAL 30 DAY),
                0,
                'brouillon'
            )
        ");

        $stmt->execute([$idClient]);

        $idDevis = $pdo->lastInsertId();
        $menusChoisis = $_POST['menus'] ?? [];
$quantites = $_POST['quantites'] ?? [];

foreach ($menusChoisis as $idMenu) {

    $qte = (int)($quantites[$idMenu] ?? 1);

    $pdo->prepare("
        INSERT INTO devis_menus (
            id_devis,
            id_menu,
            quantite
        )
        VALUES (?, ?, ?)
    ")->execute([
        $idDevis,
        $idMenu,
        $qte
    ]);
}

        // Sauvegarde détails devis
        $pdo->prepare("
            INSERT INTO detail_devis (
                id_devis,
                nb_invite,
                date_prestation,
                lieu,
                description_evenement
            )
            VALUES (?, ?, ?, ?, ?)
        ")->execute([
            $idDevis,
            $nbInvite,
            $datePrestation,
            $lieu,
            $description
        ]);

        
            foreach ($menusChoisis as $idMenu) {

                $stmtMenu = $pdo->prepare("
                    INSERT INTO devis_menus (
                        id_devis,
                        id_menu
                    )
                    VALUES (?, ?)
                ");

                $stmtMenu->execute([$idDevis, $idMenu]);
            }
        }

        logAction(
            'demande_devis',
            "Client $idClient a demandé un devis #$idDevis"
        );

        setFlash(
            'Votre demande a été envoyée ! Notre commercial vous répondra sous 24h.',
            'success'
        );

        redirect('/client/devis.php');
    }


// TRAITEMENT : Accepter ou refuser un devis
if (
    $action === 'repondre' &&
    isset($_GET['id']) &&
    isset($_GET['reponse'])
) {

    $idDevis = (int)$_GET['id'];
    $reponse = $_GET['reponse'];

    $check = $pdo->prepare("
        SELECT id_devis
        FROM devis
        WHERE id_devis = ?
        AND id_client = ?
    ");

    $check->execute([$idDevis, $idClient]);

    if ($check->fetch()) {

        $nouveauStatut =
            ($reponse === 'accepte')
            ? 'accepte'
            : 'refuse';

        $pdo->prepare("
            UPDATE devis
            SET statut = ?
            WHERE id_devis = ?
        ")->execute([$nouveauStatut, $idDevis]);

        // Création commande
        if ($reponse === 'accepte') {

            $pdo->prepare("
                INSERT INTO commandes (
                    id_client,
                    id_devis,
                    statut
                )
                VALUES (?, ?, 'en_attente')
            ")->execute([$idClient, $idDevis]);
            $menus = $pdo->prepare("
    SELECT *
    FROM devis_menus
    WHERE id_devis = ?
");

$menus->execute([$idDevis]);

foreach ($menus->fetchAll() as $menu) {

    $pdo->prepare("
        INSERT INTO commande_menus (
            id_commande,
            id_menu,
            quantite
        )
        VALUES (?, ?, ?)
    ")->execute([
        $idCommande,
        $menu['id_menu'],
        $menu['quantite']
    ]);
}

            setFlash(
                'Devis accepté ! Votre commande a été créée.',
                'success'
            );

        } else {

            setFlash('Devis refusé.', 'info');
        }

        redirect('/client/devis.php');
    }
}

// Récupération devis
$devisList = $pdo->prepare("
    SELECT
        d.*,
        dd.nb_invite,
        dd.date_prestation,
        dd.lieu,
        dd.description_evenement
    FROM devis d
    LEFT JOIN detail_devis dd
        ON d.id_devis = dd.id_devis
    WHERE d.id_client = ?
    ORDER BY d.date_creation DESC
");

$devisList->execute([$idClient]);
$mesDevis = $devisList->fetchAll();

// Menus disponibles

include '../includes/header.php';
?>

<?php if ($action === 'demander'): ?>

<h1>
    <i class="fas fa-file-signature"></i>
    Demander un devis
</h1>

<div class="card" style="max-width: 900px;">

    <?php if (isset($error)): ?>
        <div class="flash-message flash-error"
             style="position:static;margin-bottom:15px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:15px;
        ">

            <div class="form-group">
                <label>Nombre d'invités *</label>

                <input
                    type="number"
                    name="nb_invite"
                    min="1"
                    required
                >
            </div>

            <div class="form-group">
                <label>Date de l'événement *</label>

                <input
                    type="date"
                    name="date_prestation"
                    required
                >
            </div>
        </div>

        <div class="form-group">
            <label>Lieu</label>

            <input
                type="text"
                name="lieu"
                placeholder="Adresse ou nom du lieu"
            >
        </div>

        <div class="form-group">
            <label>
                <i class="fas fa-pen"></i>
                Description de l'événement *
            </label>

            <textarea
                name="description_evenement"
                <textarea
    name="description_evenement"
    rows="8"
    required
    placeholder="Décrivez votre événement et les plats souhaités...

Exemple :
- Type d'événement : anniversaire
- Nombre d'invités : 50
- Plats souhaités :
    • Riz gras
    • Poulet braisé
    • Jus de bissap
    • Gâteau chocolat
- Allergies éventuelles
- Décoration souhaitée
- Autres détails..."
></textarea>
<div class="form-group">
    <label>
        <i class="fas fa-utensils"></i>
        Plats souhaités
    </label>

    <textarea
        name="plats_demandes"
        rows="5"
        placeholder="Exemple :
- Riz gras
- Poulet braisé
- Salade
- Jus naturel
- Gâteau anniversaire"
    ></textarea>

    <small style="color: var(--gray);">
        Facultatif : indiquez les plats ou boissons souhaités.
    </small>
</div>
        </div>

        <hr style="margin:25px 0;">

        <h3 style="margin-bottom:15px;">
            <i class="fas fa-utensils"></i>
            Choix des menus
        </h3>

        <div class="form-group" style="margin-bottom:20px;">
            <label>
                <input
                    type="checkbox"
                    name="pas_de_menu"
                    id="pasDeMenu"
                >
                Aucun menu nécessaire
            </label>
        </div>

        <div id="zoneMenus">

            <?php if(empty($menusDisponibles)): ?>

                <p style="color: var(--gray);">
                    Aucun menu disponible
                </p>

            <?php else: ?>

                <div style="
                    display:grid;
                    grid-template-columns:
                    repeat(auto-fit,minmax(250px,1fr));
                    gap:15px;
                ">

                    <?php foreach($menusDisponibles as $menu): ?>

                        <label
                            class="card"
                            style="cursor:pointer;"
                        >

                           <div class="menu-selection">
    <label style="display:flex;gap:10px;align-items:center;">
        <input type="checkbox" name="menus[]" value="<?= $menu['id_menu'] ?>">

        <div>
            <strong><?= htmlspecialchars_decode($menu['nom_menu']) ?></strong><br>

            <small>
                <?= htmlspecialchars_decode($menu['description']) ?>
            </small><br>

            <span style="color:var(--primary);font-weight:bold;">
                <?= formatPrice($menu['prix_menu']) ?>
            </span>
        </div>
    </label>

    <div style="margin-top:10px;">
        <label>Quantité :</label>

        <input
            type="number"
            name="quantites[<?= $menu['id_menu'] ?>]"
            min="1"
            value="1"
            style="width:80px;"
        >
    </div>
</div>

                            <h4>
                                <?= htmlspecialchars($menu['nom']) ?>
                            </h4>

                            <p style="
                                color:var(--gray);
                                font-size:0.9rem;
                            ">
                                <?= htmlspecialchars($menu['description']) ?>
                            </p>

                            <strong style="color:var(--primary);">
                                <?= formatPrice($menu['prix']) ?>
                            </strong>

                        </label>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-paper-plane"></i>
            Envoyer ma demande
        </button>

        <a
            href="<?= BASE_URL ?>/client/devis.php"
            class="btn btn-secondary"
        >
            <i class="fas fa-arrow-left"></i>
            Retour
        </a>

    </form>
</div>

<?php else: ?>

<h1>
    <i class="fas fa-file-invoice"></i>
    Mes Devis
</h1>

<div style="margin-bottom:20px;">
    <a
        href="<?= BASE_URL ?>/client/devis.php?action=demander"
        class="btn btn-primary"
    >
        <i class="fas fa-plus"></i>
        Nouvelle demande
    </a>
</div>

<?php if(empty($mesDevis)): ?>

<div class="card" style="text-align:center;padding:40px;">

    <i class="fas fa-inbox"
       style="
        font-size:3rem;
        color:var(--gray);
        margin-bottom:15px;
       ">
    </i>

    <h3>Aucun devis</h3>

    <p style="color:var(--gray);">
        Vous n'avez pas encore demandé de devis.
    </p>

</div>

<?php else: ?>

<div class="card">

    <table class="data-table">

        <thead>
            <tr>
                <th>N°</th>
                <th>Date</th>
                <th>Invités</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($mesDevis as $d): ?>

            <tr>

                <td>#<?= $d['id_devis'] ?></td>

                <td>
                    <?= formatDate($d['date_prestation']) ?>
                </td>

                <td>
                    <?= $d['nb_invite'] ?> pers.
                </td>

                <td>

                    <?php if($d['montant_total'] > 0): ?>

                        <?= formatPrice($d['montant_total']) ?>

                    <?php else: ?>

                        <span style="color:var(--gray);">
                            En attente
                        </span>

                    <?php endif; ?>

                </td>

                <td>
                    <?= statusBadge($d['statut']) ?>
                </td>

                <td>

                    <?php if($d['statut'] === 'envoye'): ?>

                        <a
                            href="<?= BASE_URL ?>/client/devis.php?action=repondre&id=<?= $d['id_devis'] ?>&reponse=accepte"
                            class="btn btn-success"
                            style="padding:5px 10px;font-size:0.8rem;"
                        >
                            <i class="fas fa-check"></i>
                            Accepter
                        </a>

                        <a
                            href="<?= BASE_URL ?>/client/devis.php?action=repondre&id=<?= $d['id_devis'] ?>&reponse=refuse"
                            class="btn btn-danger"
                            style="padding:5px 10px;font-size:0.8rem;"
                        >
                            <i class="fas fa-times"></i>
                            Refuser
                        </a>

                    <?php else: ?>

                        <span style="
                            color:var(--gray);
                            font-size:0.85rem;
                        ">
                            En cours
                        </span>

                    <?php endif; ?>

                </td>

            </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?php endif; ?>

<?php endif; ?>

<script>
const checkPasMenu = document.getElementById('pasDeMenu');
const zoneMenus = document.getElementById('zoneMenus');

if(checkPasMenu){

    checkPasMenu.addEventListener('change', function(){

        if(this.checked){
            zoneMenus.style.display = 'none';
        } else {
            zoneMenus.style.display = 'block';
        }

    });

}
</script>

<?php include '../includes/footer.php'; ?>