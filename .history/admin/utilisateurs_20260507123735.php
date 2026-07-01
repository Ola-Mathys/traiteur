<?php
require_once '../includes/auth.php';
checkRole('administrateur');
require_once '../includes/functions.php';

$pageTitle = 'Ajouter un utilisateur';

$error = '';
$success = '';

if (isPost()) {
    $nom = post('nom');
    $prenom = post('prenom');
    $email = post('email');
    $telephone = post('telephone');
    $adresse = post('adresse');
    $role = post('role');
    $password = $_POST['password'] ?? '';
    
    if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($role)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } else {
        // Vérifier email unique
        $check = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->fetch()) {
            $error = 'Cet email est déjà utilisé';
        } else {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            // Récupérer l'ID du rôle
            $stmtRole = $pdo->prepare("SELECT id_role FROM roles WHERE nom_role = ?");
            $stmtRole->execute([$role]);
            $roleData = $stmtRole->fetch();
            
            if (!$roleData) {
                $error = 'Rôle invalide';
            } else {
                $idRole = $roleData['id_role'];
                
                $stmt = $pdo->prepare("
                    INSERT INTO utilisateurs (id_role, email, password_hash, nom, prenom, telephone, adresse, actif) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, TRUE)
                ");
                $stmt->execute([$idRole, $email, $passwordHash, $nom, $prenom, $telephone, $adresse]);
                
                $newUserId = $pdo->lastInsertId();
                
                // Créer le profil personnel (pas client)
                $pdo->prepare("INSERT INTO personnels (id_utilisateur, role_metier, disponibilite) VALUES (?, ?, TRUE)")
                    ->execute([$newUserId, $role]);
                
                logAction('creation_utilisateur', "Admin a créé un compte $role: $email");
                setFlash("Compte $role créé avec succès !", 'success');
                redirect('/admin/utilisateurs.php');
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="fas fa-user-plus"></i> Ajouter un membre du staff</h2>
        <a href="<?= BASE_URL ?>/admin/utilisateurs.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>
    
    <?php if ($error): ?>
        <div class="flash-message flash-error" style="position:static;margin-bottom:15px;">
            <?= $error ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label><i class="fas fa-user-tag"></i> Rôle *</label>
            <select name="role" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                <option value="">-- Choisir un rôle --</option>
                <option value="responsable_commercial">Responsable Commercial</option>
                <option value="chef_cuisinier">Chef Cuisinier</option>
                <option value="personnel_service">Personnel de Service</option>
                <option value="comptable">Comptable</option>
                <option value="administrateur">Administrateur</option>
            </select>
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-top:15px;">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" required value="<?= post('nom') ?>">
            </div>
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" required value="<?= post('prenom') ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label>Email *</label>
            <input type="email" name="email" required value="<?= post('email') ?>">
        </div>
        
        <div class="form-group">
            <label>Téléphone</label>
            <input type="tel" name="telephone" value="<?= post('telephone') ?>">
        </div>
        
        <div class="form-group">
            <label>Adresse</label>
            <textarea name="adresse" rows="2"><?= post('adresse') ?></textarea>
        </div>
        
        <div class="form-group">
            <label>Mot de passe temporaire *</label>
            <input type="text" name="password" required placeholder="Min. 6 caractères">
            <small style="color:var(--gray);">Le membre devra le changer à sa première connexion</small>
        </div>
        
        <button type="submit" class="btn btn-success">
            <i class="fas fa-plus"></i> Créer le compte
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>