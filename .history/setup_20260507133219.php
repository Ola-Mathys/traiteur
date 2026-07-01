<?php
require_once 'includes/db.php';

echo "<h2>🔧 Configuration PrestigeTraiteur</h2>";

// 1. Vérifier les rôles
echo "<h3>1. Vérification des rôles</h3>";
$roles = $pdo->query("SELECT * FROM roles")->fetchAll();
if (count($roles) === 0) {
    echo "❌ Aucun rôle trouvé. Création...<br>";
    $pdo->exec("INSERT INTO roles (nom_role, description) VALUES 
        ('client', 'Utilisateur final'),
        ('responsable_commercial', 'Gestion commerciale'),
        ('chef_cuisinier', 'Gestion cuisine'),
        ('personnel_service', 'Service terrain'),
        ('comptable', 'Gestion financière'),
        ('administrateur', 'Super admin')");
    echo "✅ Rôles créés<br>";
} else {
    echo "✅ " . count($roles) . " rôles trouvés<br>";
    foreach ($roles as $r) {
        echo "- " . $r['nom_role'] . " (ID: " . $r['id_role'] . ")<br>";
    }
}

// 2. Supprimer ancien admin
echo "<h3>2. Nettoyage ancien admin</h3>";
$old = $pdo->query("SELECT id_utilisateur FROM utilisateurs WHERE email = 'admin@traiteur.com'")->fetch();
if ($old) {
    $pdo->exec("DELETE FROM personnels WHERE id_utilisateur = " . $old['id_utilisateur']);
    $pdo->exec("DELETE FROM utilisateurs WHERE id_utilisateur = " . $old['id_utilisateur']);
    echo "✅ Ancien admin supprimé<br>";
} else {
    echo "ℹ️ Pas d'ancien admin<br>";
}

// 3. Créer nouvel admin avec hash PHP natif
echo "<h3>3. Création admin</h3>";
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO utilisateurs (id_role, email, password_hash, nom, prenom, telephone, actif) VALUES (?, ?, ?, ?, ?, ?, TRUE)");
$stmt->execute([6, 'admin@traiteur.com', $hash, 'Admin', 'System', '0123456789']);
$newId = $pdo->lastInsertId();

// Créer personnel
$pdo->prepare("INSERT INTO personnels (id_utilisateur, role_metier, disponibilite) VALUES (?, 'administrateur', TRUE)")
    ->execute([$newId]);

echo "✅ Admin créé (ID: $newId)<br>";
echo "Email: admin@traiteur.com<br>";
echo "Mot de passe: $password<br>";

// 4. VÉRIFICATION FINALE
echo "<h3>4. Vérification</h3>";
$check = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$check->execute(['admin@traiteur.com']);
$user = $check->fetch();

if ($user) {
    echo "✅ Utilisateur trouvé en BDD<br>";
    echo "Hash stocké: " . substr($user['password_hash'], 0, 30) . "...<br>";
    
    $test = password_verify('admin123', $user['password_hash']);
    echo "Test password_verify('admin123'): " . ($test ? "✅ RÉUSSI" : "❌ ÉCHEC") . "<br>";
    
    if ($test) {
        echo "<hr><h2>🎉 Tout est prêt !</h2>";
        echo "<a href='/traiteur/login.php' style='font-size:1.2rem;padding:10px 20px;background:#e67e22;color:white;text-decoration:none;border-radius:5px;'>Aller se connecter</a>";
    } else {
        echo "<hr>❌ Problème de hash - contacte le support";
    }
} else {
    echo "❌ Utilisateur non trouvé après création";
}

// Supprime ce fichier
unlink(__FILE__);
?>