<?php
require_once 'includes/db.php';

// Supprime ancien admin
$pdo->exec("DELETE FROM personnels WHERE id_utilisateur IN (SELECT id_utilisateur FROM utilisateurs WHERE email = 'admin@traiteur.com')");
$pdo->exec("DELETE FROM utilisateurs WHERE email = 'admin@traiteur.com'");

// Hash CORRECT de admin123
$hash = password_hash('admin123', PASSWORD_DEFAULT);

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

// Vérification
$verify = $pdo->prepare("SELECT password_hash FROM utilisateurs WHERE email = ?");
$verify->execute(['admin@traiteur.com']);
$stored = $verify->fetchColumn();

echo "✅ Admin créé !<br>";
echo "ID: $newId<br>";
echo "Hash stocké: " . substr($stored, 0, 20) . "...<br>";
echo "Test password_verify: " . (password_verify('admin123', $stored) ? "✅ OK" : "❌ ÉCHEC") . "<br>";
echo "<br><a href='/traiteur/login.php'>Se connecter</a>";

// Supprime ce fichier
unlink(__FILE__);
?>