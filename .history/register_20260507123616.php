<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/functions.php';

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
        // Vérifier email unique
        $checkEmail = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $checkEmail->execute([$email]);
        
        if ($checkEmail->fetch()) {
            $error = 'Cet email est déjà utilisé';
        } else {
            // Vérifier téléphone unique (si renseigné)
            if (!empty($telephone)) {
                $checkTel = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE telephone = ?");
                $checkTel->execute([$telephone]);
                
                if ($checkTel->fetch()) {
                    $error = 'Ce numéro de téléphone est déjà utilisé';
                }
            }
            
            if (empty($error)) {
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                
                // FORCÉMENT rôle CLIENT (id_role = 1)
                $idRole = 1; // client
                
                $stmt = $pdo->prepare("
                    INSERT INTO utilisateurs (id_role, email, password_hash, nom, prenom, telephone, adresse, actif) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, TRUE)
                ");
                $stmt->execute([$idRole, $email, $passwordHash, $nom, $prenom, $telephone, $adresse]);
                
                $newUserId = $pdo->lastInsertId();
                
                // Créer le profil client
                $pdo->prepare("INSERT INTO clients (id_utilisateur) VALUES (?)")
                    ->execute([$newUserId]);
                
                logAction('inscription_client', "Nouveau client inscrit: $email");
                $success = 'Compte client créé avec succès ! Connectez-vous maintenant.';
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
    <title>Inscription - PrestigeTraiteur</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .login-container {
            max-width: 450px !important;
        }
        .role-info {
            background: #e8f5e9;
            border: 1px solid #4caf50;
            border-radius: var(--radius);
            padding: 12px;
            margin-bottom: 15px;
            text-align: center;
        }
        .role-info i {
            color: #4caf50;
            font-size: 1.2rem;
        }
        .role-info p {
            margin: 5px 0 0 0;
            font-size: 0.9rem;
            color: #2e7d32;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <h1><i class="fas fa-utensils"></i> PrestigeTraiteur</h1>
        <p class="subtitle">Créez votre compte client</p>
        
        <div class="role-info">
            <i class="fas fa-user-check"></i>
            <p><strong>Inscription client uniquement</strong><br>
            <small>Pour rejoindre notre équipe, contactez l'administrateur</small></p>
        </div>
        
        <?php if ($error): ?>
            <div class="flash-message flash-error" style="position:static;margin-bottom:15px;">
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="flash-message flash-success" style="position:static;margin-bottom:15px;">
                <?= $success ?> <a href="<?= BASE_URL ?>/login.php" style="color:#fff;text-decoration:underline;">Se connecter</a>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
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
                <input type="email" id="email" name="email" required value="<?= post('email') ?>" placeholder="ex: jean.dupont@email.com">
            </div>
            
            <div class="form-group">
                <label for="telephone"><i class="fas fa-phone"></i> Téléphone *</label>
                <input type="tel" id="telephone" name="telephone" required value="<?= post('telephone') ?>" placeholder="ex: 06 12 34 56 78">
            </div>
            
            <div class="form-group">
                <label for="adresse"><i class="fas fa-map-marker-alt"></i> Adresse</label>
                <textarea id="adresse" name="adresse" rows="2" placeholder="Votre adresse complète"><?= post('adresse') ?></textarea>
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
</body>
</html>