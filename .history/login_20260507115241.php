<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';

// Si déjà connecté, rediriger
if (isLoggedIn()) {
    redirect('/traiteur/dashboard/');
}

$error = '';

if (isPost()) {
    $email = post('email');
    $password = $_POST['password'] ?? ''; // pas de strip_tags sur password
    
    if (empty($email) || empty($password)) {
        $error = 'Veuillez remplir tous les champs';
    } else {
        $stmt = $pdo->prepare("
            SELECT u.*, r.nom_role 
            FROM utilisateurs u 
            JOIN roles r ON u.id_role = r.id_role 
            WHERE u.email = ? AND u.actif = TRUE
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Connexion réussie
            $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['nom_role'];
            
            // Mise à jour dernière connexion
            $pdo->prepare("UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id_utilisateur = ?")
                ->execute([$user['id_utilisateur']]);
            
            // Log
            logAction('connexion', 'Connexion réussie');
            
            // Redirection selon rôle
            switch($user['nom_role']) {
                case 'client': redirect('/traiteur/client/'); break;
                case 'responsable_commercial': redirect('/traiteur/commercial/'); break;
                case 'chef_cuisinier': redirect('/traiteur/chef/'); break;
                case 'personnel_service': redirect('/traiteur/personnel/'); break;
                case 'comptable': redirect('/traiteur/comptable/'); break;
                case 'administrateur': redirect('/traiteur/admin/'); break;
                default: redirect('/traiteur/dashboard/');
            }
        } else {
            $error = 'Email ou mot de passe incorrect';
            logAction('echec_connexion', "Tentative échouée pour: $email");
        }
    }
}

$pageTitle = 'Connexion';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Traiteur</title>
    <link rel="stylesheet" href="/traiteur/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h1><i class="fas fa-utensils"></i> Traiteur Pro</h1>
        <p class="subtitle">Gestion des prestations traiteur</p>
        
        <?php if ($error): ?>
            <div class="flash-message flash-error" style="position:static;margin-bottom:15px;">
                <?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" required placeholder="votre@email.com">
            </div>
            
            <div class="form-group">
                <label for="password"><i class="fas fa-lock"></i> Mot de passe</label>
                <input type="password" id="password" name="password" required placeholder="••••••••">
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </button>
        </form>
        
        <div class="login-links">
            <p>Pas encore de compte client ? <a href="/traiteur/register.php">S'inscrire</a></p>
            <p style="margin-top:10px;font-size:0.8rem;color:var(--gray);">
                Admin par défaut : admin@traiteur.com / admin123
            </p>
        </div>
    </div>
</body>
</html>