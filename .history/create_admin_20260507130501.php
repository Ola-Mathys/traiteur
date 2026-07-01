<?php
require_once 'includes/db.php';

// Supprime ancien admin
$pdo->exec("DELETE FROM personnels WHERE id_utilisateur IN (SELECT id_utilisateur FROM utilisateurs WHERE email = 'admin@traiteur.com')");
$pdo->exec("DELETE FROM utilisateurs WHERE email = 'admin@traiteur.com'");

// Hash du mot de passe admin123
$hash = password_hash('admin123', PASSWORD_BCRYPT);

// Crée nouvel admin
$stmt = $pdo->prepare("
    INSERT INTO utilisateurs (id_role, email, password_hash, nom, prenom, telephone, actif) 
    VALUES (6, ?, ?, 'Admin', 'System', '0123456789', TRUE)
");
$stmt->execute(['admin@traiteur.com', $hash]);
$newId = $pdo->lastInsertId();

// Crée personnel
$pdo->prepare("INSERT INTO personnels (id_utilisateur, role_metier, disponibilite) VALUES (?, 'administrateur', TRUE)")
    ->execute([$newId]);

echo "✅ Admin créé avec succès !<br>";
echo "Email : admin@traiteur.com<br>";
echo "Mot de passe : admin123<br>";
echo "<a href='/traiteur/login.php'>Aller se connecter</a>";

// Supprime ce fichier après usage
unlink(__FILE__);
?>