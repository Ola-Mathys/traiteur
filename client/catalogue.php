<?php
require_once '../includes/auth.php';
checkRole('client');
require_once '../includes/functions.php';

$pageTitle = 'Catalogue des Menus';

// Récupérer la devise configurée
$devise = getParametre('devise', '€');

// Récupérer tous les menus disponibles
$menus = $pdo->query("
    SELECT m.*, u.nom as chef_nom, u.prenom as chef_prenom
    FROM menus m
    JOIN personnels p ON m.id_chef = p.id_personnel
    JOIN utilisateurs u ON p.id_utilisateur = u.id_utilisateur
    WHERE m.disponible = TRUE
    ORDER BY m.categorie, m.prix_unitaire
")->fetchAll();

// Grouper par catégorie
$menusParCategorie = [];
foreach ($menus as $m) {
    $cat = $m['categorie'];
    if (!isset($menusParCategorie[$cat])) {
        $menusParCategorie[$cat] = [];
    }
    $menusParCategorie[$cat][] = $m;
}

// Récupérer les types de prestations
$prestations = $pdo->query("SELECT * FROM type_prestations ORDER BY tarif_base")->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-book-open"></i> Notre Catalogue</h1>

<div style="text-align: right; margin-bottom: 10px;">
    <span style="color: var(--gray); font-size: 0.9rem;">
        <i class="fas fa-coins"></i> Prix en <strong><?= $devise ?></strong>
    </span>
</div>

<!-- Types de prestations -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-star"></i> Nos Prestations</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px; padding: 20px;">
        <?php foreach($prestations as $p): ?>
        <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: center; border-left: 4px solid var(--primary);">
            <h4 style="color: var(--secondary); margin-bottom: 10px;"><?= htmlspecialchars($p['type_prestation']) ?></h4>
            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 10px;">
                <?= htmlspecialchars(substr($p['description'], 0, 60)) ?>...
            </p>
            <p style="font-weight: bold; color: var(--primary); font-size: 1.2rem;">
                À partir de <?= formatPrice($p['tarif_base']) ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Menus par catégorie -->
<?php foreach($menusParCategorie as $categorie => $liste): 
    $icons = [
        'entree' => 'fa-leaf',
        'plat' => 'fa-drumstick-bite',
        'dessert' => 'fa-ice-cream',
        'boisson' => 'fa-wine-glass',
        'buffet' => 'fa-utensils'
    ];
    $icon = $icons[$categorie] ?? 'fa-utensils';
?>

<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas <?= $icon ?>"></i> <?= ucfirst($categorie) ?>s</h3>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; padding: 20px;">
        <?php foreach($liste as $m): ?>
        <div style="background: white; border: 1px solid #eee; border-radius: 10px; padding: 20px; position: relative;">
            <div style="position: absolute; top: 15px; right: 15px;">
                <span style="font-size: 1.3rem; font-weight: bold; color: var(--primary);">
                    <?= formatPrice($m['prix_unitaire']) ?>
                </span>
            </div>
            
            <h4 style="color: var(--secondary); margin-bottom: 8px; padding-right: 100px;">
                <?= htmlspecialchars($m['nom']) ?>
            </h4>
            
            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 15px; min-height: 40px;">
                <?= htmlspecialchars(substr($m['description'], 0, 80)) ?>
                <?= strlen($m['description']) > 80 ? '...' : '' ?>
            </p>
            
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <small style="color: var(--gray);">
                    <i class="fas fa-user"></i> Chef <?= htmlspecialchars($m['chef_prenom'] . ' ' . $m['chef_nom']) ?>
                </small>
                <span class="badge badge-success"><i class="fas fa-check"></i> Disponible</span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php endforeach; ?>

<div style="text-align: center; padding: 30px;">
    <a href="<?= BASE_URL ?>/client/devis.php?action=demander" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;">
        <i class="fas fa-file-signature"></i> Demander un devis personnalisé
    </a>
</div>

<?php include '../includes/footer.php'; ?>