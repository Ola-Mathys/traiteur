<?php
require_once '../includes/auth.php';
checkRole('chef_cuisinier');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Menus';

$idPersonnel = $pdo->prepare("SELECT id_personnel FROM personnels WHERE id_utilisateur = ?");
$idPersonnel->execute([getUserId()]);
$chef = $idPersonnel->fetch();
$idChef = $chef['id_personnel'] ?? 0;

$action = $_GET['action'] ?? 'liste';

// AJOUTER un menu
if ($action === 'ajouter' && isPost()) {
    $nom = post('nom');
    $description = post('description');
    $categorie = post('categorie');
    $prix = (float)post('prix_unitaire');
    
    if (empty($nom) || $prix <= 0) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } else {
        $pdo->prepare("
            INSERT INTO menus (nom, description, categorie, prix_unitaire, disponible, id_chef) 
            VALUES (?, ?, ?, ?, TRUE, ?)
        ")->execute([$nom, $description, $categorie, $prix, $idChef]);
        
        setFlash('Menu ajouté avec succès !', 'success');
        redirect('/chef/menus.php');
    }
}

// SUPPRIMER un menu
if ($action === 'supprimer' && isset($_GET['id'])) {
    $idMenu = (int)$_GET['id'];
    $pdo->prepare("UPDATE menus SET disponible = FALSE WHERE id_menu = ? AND id_chef = ?")
        ->execute([$idMenu, $idChef]);
    setFlash('Menu supprimé', 'info');
    redirect('/chef/menus.php');
}

// Récupérer les menus du chef
$menus = $pdo->prepare("SELECT * FROM menus WHERE id_chef = ? ORDER BY categorie, nom");
$menus->execute([$idChef]);
$listeMenus = $menus->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-utensils"></i> Gestion des Menus</h1>

<?php if ($action === 'ajouter'): ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus"></i> Nouveau Menu</h3>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="flash-message flash-error" style="position:static;margin-bottom:15px;"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Nom du plat *</label>
            <input type="text" name="nom" required placeholder="Ex: Filet de bœuf sauce au poivre">
        </div>
        
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3" placeholder="Ingrédients, présentation..."></textarea>
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>Catégorie *</label>
                <select name="categorie" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                    <option value="entree">Entrée</option>
                    <option value="plat">Plat principal</option>
                    <option value="dessert">Dessert</option>
                    <option value="boisson">Boisson</option>
                    <option value="buffet">Buffet</option>
                </select>
            </div>
            <div class="form-group">
                <label>Prix unitaire (€) *</label>
                <input type="number" name="prix_unitaire" step="0.01" min="0" required placeholder="Ex: 25.50">
            </div>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-plus"></i> Ajouter le menu
        </button>
        <a href="<?= BASE_URL ?>/chef/menus.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </form>
</div>

<?php else: ?>

<div style="margin-bottom: 20px;">
    <a href="<?= BASE_URL ?>/chef/menus.php?action=ajouter" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nouveau menu
    </a>
</div>

<?php if(empty($listeMenus)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-utensils" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Aucun menu</h3>
    <p style="color: var(--gray);">Commencez par créer votre premier plat.</p>
</div>
<?php else: ?>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
    <?php foreach($listeMenus as $m): ?>
    <div class="card" style="position: relative;">
        <div style="position: absolute; top: 15px; right: 15px;">
            <span class="badge badge-<?= $m['categorie'] === 'plat' ? 'primary' : ($m['categorie'] === 'dessert' ? 'success' : 'info') ?>">
                <?= ucfirst($m['categorie']) ?>
            </span>
        </div>
        
        <h3 style="margin-bottom: 10px; color: var(--secondary);"><?= htmlspecialchars($m['nom']) ?></h3>
        <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 15px;">
            <?= htmlspecialchars(substr($m['description'], 0, 100)) ?><?= strlen($m['description']) > 100 ? '...' : '' ?>
        </p>
        
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <span style="font-size: 1.3rem; font-weight: bold; color: var(--primary);">
                <?= formatPrice($m['prix_unitaire']) ?>
            </span>
            <a href="<?= BASE_URL ?>/chef/menus.php?action=supprimer&id=<?= $m['id_menu'] ?>" 
               class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;"
               onclick="return confirm('Supprimer ce menu ?')">
                <i class="fas fa-trash"></i>
            </a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>