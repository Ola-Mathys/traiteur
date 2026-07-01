<?php
require_once '../includes/auth.php';
checkRole('administrateur');
require_once '../includes/functions.php';

$pageTitle = 'Paramètres Système';

// Récupérer tous les paramètres
$stmt = $pdo->query("SELECT * FROM parametres ORDER BY id_parametre");
$parametres = [];
foreach ($stmt->fetchAll() as $p) {
    $parametres[$p['cle']] = $p['valeur'];
}

// ENREGISTREMENT
if (isPost()) {
    foreach ($_POST as $cle => $valeur) {
        if (strpos($cle, 'param_') === 0) {
            $cleReelle = substr($cle, 6); // enlève "param_"
            $pdo->prepare("UPDATE parametres SET valeur = ? WHERE cle = ?")
                ->execute([$valeur, $cleReelle]);
        }
    }
    
    logAction('modif_parametres', 'Admin a modifié les paramètres système');
    setFlash('Paramètres enregistrés avec succès !', 'success');
    redirect('/admin/parametres.php');
}

include '../includes/header.php';
?>

<h1><i class="fas fa-cog"></i> Paramètres Système</h1>

<div class="card" style="max-width: 700px;">
    <form method="POST" action="">
        
        <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-building"></i> Informations entreprise</h3>
        
        <div class="form-group">
            <label>Nom de l'entreprise</label>
            <input type="text" name="param_nom_entreprise" value="<?= htmlspecialchars($parametres['nom_entreprise'] ?? '') ?>">
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>Email de contact</label>
                <input type="email" name="param_email_contact" value="<?= htmlspecialchars($parametres['email_contact'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="param_telephone" value="<?= htmlspecialchars($parametres['telephone'] ?? '') ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label>Adresse</label>
            <textarea name="param_adresse" rows="2"><?= htmlspecialchars($parametres['adresse'] ?? '') ?></textarea>
        </div>
        
        <hr style="margin: 25px 0; border: none; border-top: 1px solid #eee;">
        
        <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-euro-sign"></i> Paramètres financiers</h3>
        
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>TVA (%)</label>
                <input type="number" name="param_tva" value="<?= $parametres['tva'] ?? '20' ?>" min="0" max="100">
            </div>
            <div class="form-group">
                <label>Devise</label>
                <select name="param_devise" style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                    <option value="€" <?= ($parametres['devise'] ?? '') === '€' ? 'selected' : '' ?>>€ (Euro)</option>
                    <option value="FCFA" <?= ($parametres['devise'] ?? '') === 'FCFA' ? 'selected' : '' ?>>FCFA (Franc CFA)</option>
                    <option value="$" <?= ($parametres['devise'] ?? '') === '$' ? 'selected' : '' ?>>$ (Dollar)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Validité devis (jours)</label>
                <input type="number" name="param_delai_devis" value="<?= $parametres['delai_devis'] ?? '30' ?>" min="1">
            </div>
        </div>
        
        <hr style="margin: 25px 0; border: none; border-top: 1px solid #eee;">
        
        <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-clock"></i> Horaires</h3>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>Heure d'ouverture</label>
                <input type="time" name="param_heure_ouverture" value="<?= $parametres['heure_ouverture'] ?? '09:00' ?>">
            </div>
            <div class="form-group">
                <label>Heure de fermeture</label>
                <input type="time" name="param_heure_fermeture" value="<?= $parametres['heure_fermeture'] ?? '18:00' ?>">
            </div>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Enregistrer les paramètres
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>