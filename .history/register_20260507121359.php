<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect('/dashboard/');
}

$error = '';
$success = '';

if (isPost()) {
    $nom = post('nom');
    $prenom = post('prenom');
    $email = post('email');
    $telephone = post('telephone');
    $adresse = post('adresse');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';
    $role = post('role');
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } elseif ($password !== $passwordConfirm) {
        $error = 'Les mots de passe ne correspondent pas';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email invalide';
    } else {
        // Vérifier si email existe déjà
        $check = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->fetch()) {
            $error = 'Cet email est déjà utilisé';
        } else {
            // Hash du mot de passe
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            
            // Récupérer l'ID du rôle
            $stmtRole = $pdo->prepare("SELECT id_role FROM roles WHERE nom_role = ?");
            $stmtRole->execute([$role]);
            $roleData = $stmtRole->fetch();
            
            if (!$roleData) {
                $error = 'Rôle invalide';
            } else {
                $idRole = $roleData['id_role'];
                
                // Insérer l'utilisateur
                $stmt = $pdo->prepare("
                    INSERT INTO utilisateurs (id_role, email, password_hash, nom, prenom, telephone, adresse, actif) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, TRUE)
                ");
                $stmt->execute([$idRole, $email, $passwordHash, $nom, $prenom, $telephone, $adresse]);
                
                $newUserId = $pdo->lastInsertId();
                
                // Créer le profil spécifique selon le rôle
                if ($role === 'client') {
                    $pdo->prepare("INSERT INTO clients (id_utilisateur) VALUES (?)")
                        ->execute([$newUserId]);
                } else {
                    // Pour tous les autres rôles (chef, commercial, comptable, personnel, admin)
                    $pdo->prepare("INSERT INTO personnels (id_utilisateur, role_metier, disponibilite) VALUES (?, ?, TRUE)")
                        ->execute([$newUserId, $role]);
                }
                
                logAction('inscription', "Nouveau compte créé: $email ($role)");
                $success = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
            }
        }
    }
}

$pageTitle = 'Inscription';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - GourmetFlow</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .role-cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-top: 5px;
        }
        .role-card {
            border: 2px solid #e0e0e0;
            border-radius: var(--radius);
            padding: 12px;
            cursor: pointer;
            text-align: center;
            transition: all 0.3s;
        }
        .role-card:hover {
            border-color: var(--primary);
        }
        .role-card.selected {
            border-color: var(--primary);
            background: #fff5eb;
        }
        .role-card i {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 5px;
        }
        .role-card h4 {
            font-size: 0.85rem;
            margin: 0;
            color: var(--secondary);
        }
        .role-card small {
            font-size: 0.7rem;
            color: var(--gray);
        }
        input[type="radio"] {
            display: none;
        }
        .login-container {
            max-width: 500px !important;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <h1><i class="fas fa-utensils"></i> GourmetFlow</h1>
        <p class="subtitle">Créez votre compte</p>
        
        <?php if ($error): ?>
            <div class="flash-message flash-error" style="position:static;margin-bottom:15px;">
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="flash-message flash-success" style="position:static;margin-bottom:15px;">
                <?= $success ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Je suis un : *</label>
                <div class="role-cards">
                    <label class="role-card" onclick="selectRole(this, 'client')">
                        <input type="radio" name="role" value="client" required>
                        <i class="fas fa-user"></i>
                        <h4>Client</h4>
                        <small>Commander des prestations</small>
                    </label>
                    
                    <label class="role-card" onclick="selectRole(this, 'responsable_commercial')">
                        <input type="radio" name="role" value="responsable_commercial">
                        <i class="fas fa-briefcase"></i>
                        <h4>Commercial</h4>
                        <small>Gestion commerciale</small>
                    </label>
                    
                    <label class="role-card" onclick="selectRole(this, 'chef_cuisinier')">
                        <input type="radio" name="role" value="chef_cuisinier">
                        <i class="fas fa-chef-hat"></i>
                        <h4>Chef Cuisinier</h4>
                        <small>Gestion cuisine & stocks</small>
                    </label>
                    
                    <label class="role-card" onclick="selectRole(this, 'personnel_service')">
                        <input type="radio" name="role" value="personnel_service">
                        <i class="fas fa-concierge-bell"></i>
                        <h4>Personnel Service</h4>
                        <small>Service sur le terrain</small>
                    </label>
                    
                    <label class="role-card" onclick="selectRole(this, 'comptable')">
                        <input type="radio" name="role" value="comptable">
                        <i class="fas fa-calculator"></i>
                        <h4>Comptable</h4>
                        <small>Gestion financière</small>
                    </label>
                    
                    <label class="role-card" onclick="selectRole(this, 'administrateur')">
                        <input type="radio" name="role" value="administrateur">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Administrateur</h4>
                        <small>Super admin</small>
                    </label>
                </div>
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div class="form-group">
                    <label for="nom"><i class="fas fa-user"></i> Nom *</label>
                    <input type="text" id="nom" name="nom" required value="<?= post('nom') ?>">
                </div>
                
                <div class="form-group">
                    <label for="prenom"><i class="fas fa-user"></i> Prénom *</label>
                    <input type="text" id="prenom" name="prenom" required value="<?= post('prenom') ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email *</label>
                <input type="email" id="email" name="email" required value="<?= post('email') ?>">
            </div>
            
            <div class="form-group">
                <label for="telephone"><i class="fas fa-phone"></i> Téléphone</label>
                <input type="tel" id="telephone" name="telephone" value="<?= post('telephone') ?>">
            </div>
            
            <div class="form-group">
                <label for="adresse"><i class="fas fa-map-marker-alt"></i> Adresse</label>
                <textarea id="adresse" name="adresse" rows="2"><?= post('adresse') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mot de passe *</label>
                <input type="password" id="password" name="password" required placeholder="Min. 6 caractères">
            </div>
            
            <div class="form-group">
                <label for="password_confirm"><i class="fas fa-lock"></i> Confirmer le mot de passe *</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-user-plus"></i> Créer mon compte
            </button>
        </form>
        
        <div class="login-links">
            <p>Déjà un compte ? <a href="<?= BASE_URL ?>/login.php">Se connecter</a></p>
        </div>
    </div>
    
    <script>
        function selectRole(element, role) {
            document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
            element.classList.add('selected');
            element.querySelector('input').checked = true;
        }
    </script>
</body>
</html>