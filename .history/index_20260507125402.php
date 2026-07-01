<?php
require_once 'includes/auth.php';

// Si connecté, rediriger vers son espace
if (isLoggedIn()) {
    redirect('/dashboard/');
}

// Sinon, page d'accueil publique
$pageTitle = 'Accueil';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrestigeTraiteur - Service Traiteur Professionnel</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .landing {
            min-height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #e67e22 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 2rem;
        }
        .landing h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        .landing p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        .landing-buttons {
            display: flex;
            gap: 20px;
        }
        .landing-buttons a {
            padding: 15px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: transform 0.3s;
        }
        .landing-buttons a:hover {
            transform: translateY(-3px);
        }
        .btn-white {
            background: white;
            color: #e67e22;
        }
        .btn-outline {
            border: 2px solid white;
            color: white;
        }
    </style>
</head>
<body>
    <div class="landing">
        <i class="fas fa-utensils" style="font-size: 4rem; margin-bottom: 20px;"></i>
        <h1>PrestigeTraiteur</h1>
        <p>L'excellence culinaire pour vos événements</p>
        <div class="landing-buttons">
            <a href="<?= BASE_URL ?>/login.php" class="btn-white">
                <i class="fas fa-sign-in-alt"></i> Connexion
            </a>
            <a href="<?= BASE_URL ?>/register.php" class="btn-outline">
                <i class="fas fa-user-plus"></i> S'inscrire
            </a>
        </div>
    </div>
</body>
</html>