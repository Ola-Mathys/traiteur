<?php
require_once '../includes/auth.php';
checkRole('administrateur');
require_once '../includes/functions.php';

$pageTitle = 'Gestion des utilisateurs';

// Traitement du formulaire d'ajout
$error = '';
if (isPost() && isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $nom = post('nom');
    $prenom = post('prenom');
    $email = post('email');
    $telephone = post('telephone');
    $adresse = post('adresse');
    $role = post('role');
    $password = $_POST['password'] ?? '';
    
    if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($role)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } elseif (strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caractères';
    } else {
        $check = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->fetch()) {
            $error = 'Cet email est déjà utilisé';
        } else {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT);
            $stmtRole = $pdo->prepare("SELECT id_role FROM roles WHERE nom_role = ?");
            $stmtRole->execute([$role]);
            $roleData = $stmtRole->fetch();
            
            if ($roleData) {
                $idRole = $roleData['id_role'];
                $stmt = $pdo->prepare("
                    INSERT INTO utilisateurs (id_role, email, password_hash, nom, prenom, telephone, adresse, actif) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, TRUE)
                ");
                $stmt->execute([$idRole, $email, $passwordHash, $nom, $prenom, $telephone, $adresse]);
                $newUserId = $pdo->lastInsertId();
                
                if ($role === 'client') {
                    $pdo->prepare("INSERT INTO clients (id_utilisateur) VALUES (?)")->execute([$newUserId]);
                } else {
                    $pdo->prepare("INSERT INTO personnels (id_utilisateur, role_metier, disponibilite) VALUES (?, ?, TRUE)")
                        ->execute([$newUserId, $role]);
                }
                
                logAction('creation_utilisateur', "Admin a créé un compte $role: $email");
                setFlash("Compte $role créé avec succès !", 'success');
                redirect('/admin/utilisateurs.php');
            }
        }
    }
}

// Désactiver/réactiver un utilisateur
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $current = $pdo->prepare("SELECT actif FROM utilisateurs WHERE id_utilisateur = ?");
    $current->execute([$id]);
    $status = $current->fetchColumn();
    
    $newStatus = $status ? 0 : 1;
    $pdo->prepare("UPDATE utilisateurs SET actif = ? WHERE id_utilisateur = ?")->execute([$newStatus, $id]);
    
    setFlash($newStatus ? "Utilisateur réactivé" : "Utilisateur désactivé", 'success');
    redirect('/admin/utilisateurs.php');
}

// Filtres
$roleFilter = $_GET['role'] ?? '';
$search = $_GET['search'] ?? '';

// Construction de la requête
$sql = "
    SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.telephone, u.actif, 
           u.date_creation, u.derniere_connexion, r.nom_role 
    FROM utilisateurs u 
    JOIN roles r ON u.id_role = r.id_role 
    WHERE 1=1
";
$params = [];

if (!empty($roleFilter)) {
    $sql .= " AND r.nom_role = ?";
    $params[] = $roleFilter;
}

if (!empty($search)) {
    $sql .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ?)";
    $searchTerm = "%$search%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$sql .= " ORDER BY u.date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Rôles pour le filtre
$roles = $pdo->query("SELECT nom_role FROM roles ORDER BY id_role")->fetchAll(PDO::FETCH_COLUMN);

include '../includes/header.php';
?>

<h1><i class="fas fa-users-cog"></i> Gestion des utilisateurs</h1>

<?php if ($error): ?>
<div class="flash-message flash-error" style="position:static;margin-bottom:15px;">
    <?= $error ?>
</div>
<?php endif; ?>

<!-- Formulaire d'ajout (visible par défaut si erreur, sinon plié) -->
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header" style="cursor: pointer;" onclick="toggleForm()" id="formHeader">
        <h3 class="card-title"><i class="fas fa-user-plus"></i> Ajouter un nouvel utilisateur</h3>
        <i class="fas fa-chevron-down" id="toggleIcon"></i>
    </div>
    
    <div id="formAjout" style="<?= $error ? 'display: block;' : 'display: none;' ?>">
        <form method="POST" action="" style="margin-top: 15px;">
            <input type="hidden" name="action" value="ajouter">
            
            <div class="form-group">
                <label>Rôle *</label>
                <select name="role" required style="width:100%;padding:12px;border:2px solid #e0e0e0;border-radius:8px;">
                    <option value="">-- Choisir --</option>
                    <option value="client">Client</option>
                    <option value="responsable_commercial">Responsable Commercial</option>
                    <option value="chef_cuisinier">Chef Cuisinier</option>
                    <option value="personnel_service">Personnel de Service</option>
                    <option value="comptable">Comptable</option>
                    <option value="administrateur">Administrateur</option>
                </select>
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-top:15px;">
                <div class="form-group">
                    <label>Nom *</label>
                    <input type="text" name="nom" required value="<?= post('nom') ?>">
                </div>
                <div class="form-group">
                    <label>Prénom *</label>
                    <input type="text" name="prenom" required value="<?= post('prenom') ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" required value="<?= post('email') ?>">
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="telephone" value="<?= post('telephone') ?>">
                </div>
                <div class="form-group">
                    <label>Mot de passe temporaire *</label>
                    <input type="text" name="password" required placeholder="Min. 6 caractères">
                </div>
            </div>
            
            <div class="form-group">
                <label>Adresse</label>
                <textarea name="adresse" rows="2"><?= post('adresse') ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-success">
                <i class="fas fa-plus"></i> Créer le compte
            </button>
        </form>
    </div>
</div>

<!-- Filtres -->
<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="" style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
        <div class="form-group" style="margin: 0;">
            <label>Filtrer par rôle</label>
            <select name="role" style="padding: 8px; border-radius: 5px; border: 1px solid #ddd;">
                <option value="">Tous les rôles</option>
                <?php foreach($roles as $r): ?>
                <option value="<?= $r ?>" <?= $roleFilter === $r ? 'selected' : '' ?>>
                    <?= ucfirst(str_replace('_', ' ', $r)) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group" style="margin: 0;">
            <label>Rechercher</label>
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Nom, prénom, email..." style="padding: 8px; border-radius: 5px; border: 1px solid #ddd;">
        </div>
        
        <button type="submit" class="btn btn-primary" style="padding: 8px 15px;">
            <i class="fas fa-search"></i> Filtrer
        </button>
        
        <?php if($roleFilter || $search): ?>
        <a href="<?= BASE_URL ?>/admin/utilisateurs.php" class="btn btn-secondary" style="padding: 8px 15px;">
            <i class="fas fa-times"></i> Reset
        </a>
        <?php endif; ?>
    </form>
</div>

<!-- Tableau des utilisateurs -->
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Rôle</th>
                <th>Statut</th>
                <th>Inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $u): ?>
            <tr style="<?= $u['actif'] ? '' : 'opacity: 0.5;' ?>">
                <td>#<?= $u['id_utilisateur'] ?></td>
                <td>
                    <strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong>
                    <?php if($u['id_utilisateur'] == getUserId()): ?>
                    <span class="badge badge-info">Vous</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= $u['telephone'] ?: '-' ?></td>
                <td><?= ucfirst(str_replace('_', ' ', $u['nom_role'])) ?></td>
                <td>
                    <?php if($u['actif']): ?>
                    <span class="badge badge-success">Actif</span>
                    <?php else: ?>
                    <span class="badge badge-danger">Inactif</span>
                    <?php endif; ?>
                </td>
                <td><?= formatDate($u['date_creation']) ?></td>
                <td>
                    <a href="<?= BASE_URL ?>/admin/utilisateurs.php?toggle=<?= $u['id_utilisateur'] ?>" 
                       class="btn <?= $u['actif'] ? 'btn-danger' : 'btn-success' ?>" 
                       style="padding: 5px 10px; font-size: 0.8rem;"
                       onclick="return confirm('<?= $u['actif'] ? 'Désactiver' : 'Réactiver' ?> cet utilisateur ?')">
                        <i class="fas fa-power-off"></i> <?= $u['actif'] ? 'Désactiver' : 'Activer' ?>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if(empty($users)): ?>
            <tr>
                <td colspan="8" style="text-align: center; padding: 30px; color: var(--gray);">
                    <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px;"></i><br>
                    Aucun utilisateur trouvé
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function toggleForm() {
    const form = document.getElementById('formAjout');
    const icon = document.getElementById('toggleIcon');
    
    if (form.style.display === 'none' || form.style.display === '') {
        form.style.display = 'block';
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    } else {
        form.style.display = 'none';
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    }
}
</script>

<?php include '../includes/footer.php'; ?>