<?php
require_once 'includes/auth.php';

if (isLoggedIn()) {
    redirect('/dashboard/');
}

$pageTitle = 'Espace Personnel';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Personnel - PrestigeTraiteur</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .portail-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #e67e22 0%, #2c3e50 100%);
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
            color: var(--primary);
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
        .roles-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .role-badge {
            background: #fff5eb;
            color: var(--primary);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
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
            background: var(--primary);
            color: white;
            border: none;
            cursor: pointer;
        }
        .btn-large:hover {
            background: var(--primary-dark);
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
        .info-text {
            background: #fff3cd;
            border-left: 4px solid var(--warning);
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: left;
            font-size: 0.9rem;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="portail-page">
        <div class="portail-container">
            <i class="fas fa-briefcase"></i>
            <h1>Espace Personnel</h1>
            <p>Accès réservé au personnel de PrestigeTraiteur.</p>
            
            <div class="roles-list">
                <span class="role-badge"><i class="fas fa-shield-alt"></i> Admin</span>
                <span class="role-badge"><i class="fas fa-briefcase"></i> Commercial</span>
                <span class="role-badge"><i class="fas fa-chef-hat"></i> Chef</span>
                <span class="role-badge"><i class="fas fa-calculator"></i> Comptable</span>
                <span class="role-badge"><i class="fas fa-concierge-bell"></i> Service</span>
            </div>
            
            <div class="info-text">
                <i class="fas fa-info-circle"></i> <strong>Compte créé par l'administrateur uniquement.</strong><br>
                Si vous n'avez pas encore de compte, contactez votre administrateur.
            </div>
            
            <a href="<?= BASE_URL ?>/login.php" class="btn-large">
                <i class="fas fa-sign-in-alt"></i> Se connecter
            </a>
            
            <a href="<?= BASE_URL ?>/" class="btn-retour">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </div>
</body>
</html>