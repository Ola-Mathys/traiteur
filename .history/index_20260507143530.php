<?php
require_once 'includes/auth.php';

// Si déjà connecté, rediriger vers son espace
if (isLoggedIn()) {
    redirect('/dashboard/');
}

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
            margin-bottom: 0.5rem;
        }
        .landing .subtitle {
            font-size: 1.3rem;
            margin-bottom: 3rem;
            opacity: 0.9;
        }
        
        /* Choix du portail */
        .portail-choix {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            max-width: 800px;
            width: 100%;
        }
        
        .portail-card {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 2.5rem;
            color: var(--dark);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-decoration: none;
        }
        
        .portail-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        }
        
        .portail-card i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        
        .portail-card.client i { color: var(--info); }
        .portail-card.staff i { color: var(--primary); }
        
        .portail-card h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .portail-card p {
            color: var(--gray);
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }
        
        .portail-card .btn-portail {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .portail-card.client .btn-portail {
            background: var(--info);
            color: white;
        }
        
        .portail-card.staff .btn-portail {
            background: var(--primary);
            color: white;
        }
        
        /* Séparation */
        .ou-separateur {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background: white;
            color: var(--dark);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .portail-wrapper {
            position: relative;
            max-width: 800px;
            width: 100%;
        }
        
        @media (max-width: 768px) {
            .portail-choix {
                grid-template-columns: 1fr;
            }
            .ou-separateur {
                display: none;
            }
            .landing h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="landing">
        <i class="fas fa-utensils" style="font-size: 4rem; margin-bottom: 20px;"></i>
        <h1>PrestigeTraiteur</h1>
        <p class="subtitle">L'excellence culinaire pour vos événements</p>
        
        <div class="portail-wrapper">
            <div class="portail-choix">
                <!-- PORTAIL CLIENT -->
                <a href="<?= BASE_URL ?>/portail-client.php" class="portail-card client">
                    <i class="fas fa-user"></i>
                    <h2>Je suis un Client</h2>
                    <p>Je souhaite découvrir le catalogue, demander un devis ou passer une commande pour mon événement.</p>
                    <span class="btn-portail">
                        <i class="fas fa-arrow-right"></i> Espace Client
                    </span>
                </a>
                
                <!-- PORTAIL STAFF -->
                <a href="<?= BASE_URL ?>/portail-staff.php" class="portail-card staff">
                    <i class="fas fa-briefcase"></i>
                    <h2>Je suis du Personnel</h2>
                    <p>Je suis administrateur, commercial, chef cuisinier, comptable ou personnel de service.</p>
                    <span class="btn-portail">
                        <i class="fas fa-arrow-right"></i> Espace Staff
                    </span>
                </a>
            </div>
            <div class="ou-separateur">OU</div>
        </div>
    </div>
</body>
</html>