<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Composer mon menu';

$idCommande = (int)($_GET['id'] ?? 0);

if (!$idCommande) {
    setFlash('Commande invalide', 'error');
    redirect('/client/');
}

// Vérifier que la commande appartient au client
$stmt = $pdo->prepare("
    SELECT c.*, d.montant_total
    FROM commandes c
    LEFT JOIN devis d ON c.id_devis = d.id_devis
    JOIN clients cl ON c.id_client = cl.id_client
    WHERE c.id_commande = ?
    AND cl.id_utilisateur = ?
");

$stmt->execute([$idCommande, getUserId()]);
$commande = $stmt->fetch();

if (!$commande) {
    setFlash('Commande introuvable', 'error');
    redirect('/client/');
}

// ENREGISTREMENT MENU
if (isPost()) {

    $entrees = trim(post('entrees'));
    $plats = trim(post('plats'));
    $desserts = trim(post('desserts'));
    $boissons = trim(post('boissons'));

    $detailsMenu = "

=====================
ENTRÉES
=====================

$entrees


=====================
PLATS
=====================

$plats


=====================
DESSERTS
=====================

$desserts


=====================
BOISSONS
=====================

$boissons
";

    $update = $pdo->prepare("
        UPDATE commandes
        SET details_menu = ?
        WHERE id_commande = ?
    ");

    $update->execute([$detailsMenu, $idCommande]);

    logAction('composition_menu', "Client a composé le menu de la commande #$idCommande");

    setFlash('Menu enregistré avec succès !', 'success');

    redirect('/client/mes-commandes.php');
}

include '../includes/header.php';
?>

<h1><i class="fas fa-utensils"></i> Composer mon menu</h1>

<div class="card" style="max-width: 900px;">

    <div style="background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px;">
        <h3>Commande #<?= $commande['id_commande'] ?></h3>
        <p>
            <strong>Montant du devis :</strong>
            <?= formatPrice($commande['montant_total']) ?>
        </p>
    </div>

    <form method="POST">

        <div class="form-group">
            <label><i class="fas fa-leaf"></i> Entrées</label>
            <textarea name="entrees" rows="4"
                placeholder="- Salade César&#10;- Mini pizzas&#10;- Verrines"></textarea>
        </div>

        <div class="form-group">
            <label><i class="fas fa-drumstick-bite"></i> Plats principaux *</label>
            <textarea name="plats" rows="6" required
                placeholder="- Riz gras&#10;- Poulet braisé&#10;- Poisson frit"></textarea>
        </div>

        <div class="form-group">
            <label><i class="fas fa-ice-cream"></i> Desserts</label>
            <textarea name="desserts" rows="4"
                placeholder="- Gâteau chocolat&#10;- Salade de fruits"></textarea>
        </div>

        <div class="form-group">
            <label><i class="fas fa-wine-bottle"></i> Boissons</label>
            <textarea name="boissons" rows="4"
                placeholder="- Coca-Cola&#10;- Jus d'orange&#10;- Eau minérale"></textarea>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Enregistrer mon menu
        </button>

        <a href="<?= BASE_URL ?>/client/" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

    </form>
</div>

<?php include '../includes/footer.php'; ?>