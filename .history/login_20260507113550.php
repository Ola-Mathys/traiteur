<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("
        SELECT u.*, r.nom_role 
        FROM utilisateurs u 
        JOIN roles r ON u.id_role = r.id_role 
        WHERE u.email = ? AND u.actif = TRUE
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['nom_role'];
        
        // Mettre à jour dernière connexion
        $pdo->prepare("UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id_utilisateur = ?")
            ->execute([$user['id_utilisateur']]);
        
        // Redirection selon rôle
        switch($user['nom_role']) {
            case 'client': header('Location: /client/'); break;
            case 'responsable_commercial': header('Location: /commercial/'); break;
            case 'chef_cuisinier': header('Location: /chef/'); break;
            case 'personnel_service': header('Location: /personnel/'); break;
            case 'comptable': header('Location: /comptable/'); break;
            case 'administrateur': header('Location: /admin/'); break;
            default: header('Location: /dashboard/');
        }
        exit;
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion - Traiteur</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h1>🍽️ Gestion Traiteur</h1>
        <?php if(isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
        <p>Pas de compte ? <a href="/register.php">S'inscrire</a></p>
    </div>
</body>
</html>