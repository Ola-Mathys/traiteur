<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect('/dashboard/');
}

$pageTitle = 'Espace Client';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Client - PrestigeTraiteur</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .portail-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .portail-container {
            background: white;
            border-radius: 15px;
            padding: 3rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .portail-container i {
            font-size: 4rem;
            color: var(--info);
            margin-bottom: 1rem;
        }
        .portail-container h1 {
            color: var(--secondary);
            margin-bottom: 0.5rem;
        }
        .portail-container p {
            color: var(--gray);
            margin-bottom: 2rem;
        }
        .btn-large {
            display: block;
            width: 100%;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-connexion {
            background: var(--info);
            color: white;
        }
        .btn-connexion:hover {
            background: #2980b9;
        }
        .btn-inscription {
            background: transparent;
            color: var(--info);
            border: 2px solid var(--info);
        }
        .btn-inscription:hover {
            background: var(--info);
            color: white;
        }
        .btn-retour {
            color: var(--gray);
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .btn-retour:hover {
            color: var(--secondary);
        }
    </style>
</head>
<body>
    <div class="portail-page">
        <div class="portail-container">
            <i class="fas fa-user"></i>
            <h1>Espace Client</h1>
            <p>Connectez-vous pour accéder à votre espace personnel ou créez un compte pour découvrir nos prestations.</p>
            
            <a href="<?= BASE_URL ?>/login.php" class="btn-large btn-connexion">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </a>
            
            <a href="<?= BASE_URL ?>/register.php" class="btn-large btn-inscription">
                <i class="fas fa-user-plus"></i> Créer un compte
            </a>
            
            <a href="<?= BASE_URL ?>/" class="btn-retour">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </div>
</body>
</html>