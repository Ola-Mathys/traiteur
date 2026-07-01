<?php
require_once '../includes/auth.php';
checkRole('administrateur');
require_once '../includes/functions.php';

$pageTitle = 'Paramètres Système';

$parametres = [
    'nom_entreprise' => 'PrestigeTraiteur',
    'email_contact' => 'contact@prestigetraiteur.fr',
    'telephone' => '01 23 45 67 89',
    'adresse' => '123 Rue de la Gastronomie, 75000 Paris',
    'tva' => '20',
    'devise' => '€',
    'delai_devis' => '30',
    'heure_ouverture' => '09:00',
    'heure_fermeture' => '18:00'
];

if (isPost()) {
    // En vrai, on stockerait en BDD. Ici on simule avec session
    setFlash('Paramètres mis à jour !', 'success');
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
            <input type="text" name="nom_entreprise" value="<?= $parametres['nom_entreprise'] ?>">
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>Email de contact</label>
                <input type="email" name="email_contact" value="<?= $parametres['email_contact'] ?>">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="telephone" value="<?= $parametres['telephone'] ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label>Adresse</label>
            <textarea name="adresse" rows="2"><?= $parametres['adresse'] ?></textarea>
        </div>
        
        <hr style="margin: 25px 0; border: none; border-top: 1px solid #eee;">
        
        <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-euro-sign"></i> Paramètres financiers</h3>
        
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>TVA (%)</label>
                <input type="number" name="tva" value="<?= $parametres['tva'] ?>" min="0" max="100">
            </div>
            <div class="form-group">
                <label>Devise</label>
                <input type="text" name="devise" value="<?= $parametres['devise'] ?>" readonly style="background: #f5f5f5;">
            </div>
            <div class="form-group">
                <label>Validité devis (jours)</label>
                <input type="number" name="delai_devis" value="<?= $parametres['delai_devis'] ?>" min="1">
            </div>
        </div>
        
        <hr style="margin: 25px 0; border: none; border-top: 1px solid #eee;">
        
        <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-clock"></i> Horaires</h3>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
                <label>Heure d'ouverture</label>
                <input type="time" name="heure_ouverture" value="<?= $parametres['heure_ouverture'] ?>">
            </div>
            <div class="form-group">
                <label>Heure de fermeture</label>
                <input type="time" name="heure_fermeture" value="<?= $parametres['heure_fermeture'] ?>">
            </div>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Enregistrer les paramètres
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>