<?php
require_once '../includes/auth.php';
checkRole('chef_cuisinier');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des Stocks';

$idPersonnel = $pdo->prepare("SELECT id_personnel FROM personnels WHERE id_utilisateur = ?");
$idPersonnel->execute([getUserId()]);
$chef = $idPersonnel->fetch();
$idChef = $chef['id_personnel'] ?? 0;

$action = $_GET['action'] ?? 'liste';

// AJOUTER un ingrédient
if ($action === 'ajouter' && isPost()) {
    $nom = post('nom_ingredient');
    $quantite = (float)post('quantite');
    $unite = post('unite');
    $seuil = (float)post('seuil_alerte');
    
    if (empty($nom) || $quantite < 0) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } else {
        $pdo->prepare("
            INSERT INTO stocks (nom_ingredient, quantite, unite, seuil_alerte, id_chef) 
            VALUES (?, ?, ?, ?, ?)
        ")->execute([$nom, $quantite, $unite, $seuil, $idChef]);
        
        setFlash('Ingrédient ajouté au stock !', 'success');
        redirect('/chef/stocks.php');
    }
}

// MODIFIER quantité
if ($action === 'modifier' && isPost()) {
    $idStock = (int)post('id_stock');
    $nouvelleQte = (float)post('nouvelle_quantite');
    
    $pdo->prepare("UPDATE stocks SET quantite = ? WHERE id_stock = ? AND id_chef = ?")
        ->execute([$nouvelleQte, $idStock, $idChef]);
    
    setFlash('Stock mis à jour', 'success');
    redirect('/chef/stocks.php');
}

// Récupérer les stocks
$stocks = $pdo->prepare("SELECT * FROM stocks WHERE id_chef = ? ORDER BY nom_ingredient");
$stocks->execute([$idChef]);
$listeStocks = $stocks->fetchAll();

include '../includes/header.php';
?>

<h1><i class="fas fa-boxes"></i> Gestion des Stocks</h1>

<?php if ($action === 'ajouter'): ?>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus"></i> Nouvel Ingrédient</h3>
    </div>
    
    <?php if (isset($error)): ?>
        <div class="flash-message flash-error" style="position:static;margin-bottom:15px;"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Nom de l'ingrédient *</label>
            <input type="text" name="nom_ingredient" required placeholder="Ex: Filet de bœuf">
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>Quantité *</label>
                <input type="number" name="quantite" step="0.01" min="0" required placeholder="Ex: 25.5">
            </div>
            <div class="form-group">
                <label>Unité *</label>
                <select name="unite" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                    <option value="kg">kg</option>
                    <option value="g">g</option>
                    <option value="l">litre</option>
                    <option value="unite">unité</option>
                    <option value="botte">botte</option>
                    <option value="paquet">paquet</option>
                </select>
            </div>
            <div class="form-group">
                <label>Seuil alerte</label>
                <input type="number" name="seuil_alerte" step="0.01" min="0" value="10" placeholder="Alerte si stock bas">
            </div>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-plus"></i> Ajouter au stock
        </button>
        <a href="<?= BASE_URL ?>/chef/stocks.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </form>
</div>

<?php else: ?>

<div style="margin-bottom: 20px;">
    <a href="<?= BASE_URL ?>/chef/stocks.php?action=ajouter" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter un ingrédient
    </a>
</div>

<?php if(empty($listeStocks)): ?>
<div class="card" style="text-align: center; padding: 40px;">
    <i class="fas fa-boxes" style="font-size: 3rem; color: var(--gray); margin-bottom: 15px;"></i>
    <h3>Stock vide</h3>
    <p style="color: var(--gray);">Commencez par ajouter des ingrédients.</p>
</div>
<?php else: ?>
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Ingrédient</th>
                <th>Quantité</th>
                <th>Unité</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($listeStocks as $s): 
                $alerte = $s['quantite'] <= $s['seuil_alerte'];
            ?>
            <tr style="<?= $alerte ? 'background: #fff5f5;' : '' ?>">
                <td><strong><?= htmlspecialchars($s['nom_ingredient']) ?></strong></td>
                <td><?= $s['quantite'] ?></td>
                <td><?= $s['unite'] ?></td>
                <td>
                    <?php if($alerte): ?>
                        <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Stock bas</span>
                    <?php else: ?>
                        <span class="badge badge-success"><i class="fas fa-check"></i> OK</span>
                    <?php endif; ?>
                </td>
                <td>
                    <form method="POST" action="<?= BASE_URL ?>/chef/stocks.php?action=modifier" style="display: flex; gap: 5px; align-items: center;">
                        <input type="hidden" name="id_stock" value="<?= $s['id_stock'] ?>">
                        <input type="number" name="nouvelle_quantite" step="0.01" value="<?= $s['quantite'] ?>" 
                               style="width: 80px; padding: 5px; border: 1px solid #ddd; border-radius: 4px;">
                        <button type="submit" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                            <i class="fas fa-save"></i>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php endif; ?>

<?php include '../includes/footer.php'; ?>