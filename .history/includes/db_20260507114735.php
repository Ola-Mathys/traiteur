<?php
// ============================================
// CONNEXION BASE DE DONNÉES
// ============================================

$host = 'localhost';
$dbname = 'traiteur_db';
$username = 'root';
$password = ''; // Mets ton mot de passe MySQL ici si tu en as un

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch(PDOException $e) {
    die("Erreur connexion base de données : " . $e->getMessage());
}
?>