<?php
require_once("./utils/tools.php");
require_once("auth.php");

// Vérifier que l'utilisateur est connecté
requireLogin();

$id = $_GET['iddd'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit();
}

// Vérifier les permissions pour modifier cet utilisateur
requirePermission('edit_user', $id);

$pdo = new PDO(
    "mysql:dbname=bdcc",
    "root",
    ""
);

$sql = "SELECT * from users WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $id, PDO::PARAM_INT);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: index.php');
    exit();
}

$current_user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Manager - Modifier l'utilisateur</title>
    <link rel="stylesheet" href="https://bootswatch.com/5/cerulean/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <div class="container-fluid">
                <a href="index.php" class="navbar-brand">User Manager</a>
                <div class="d-flex">
                    <span class="navbar-text me-3">
                        Connecté en tant que <strong><?= htmlspecialchars($current_user['email']) ?></strong> 
                        (<?= htmlspecialchars($current_user['role']) ?>)
                    </span>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Déconnexion
                    </a>
                </div>
            </div>
        </nav>

        <div class="d-flex align-items-center mb-4">
            <a href="index.php" class="btn btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
            <h1 class="mb-0">
                <?= $user['id'] == $current_user['id'] ? 'Modifier mon profil' : 'Modifier l\'utilisateur' ?>
            </h1>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-person-gear"></i> 
                    Modification de l'utilisateur : <?= htmlspecialchars($user['email']) ?>
                </h5>
            </div>
            <div class="card-body">
                <form action="save.php" method="post">
                    <input type="hidden" name="iddd" value="<?= $id ?>">
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" 
                               value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pass" class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="pass" id="pass" class="form-control" 
                               placeholder="Laisser vide pour conserver l'actuel">
                        <div class="form-text">Laissez vide si vous ne voulez pas changer le mot de passe</div>
                    </div>
                    
                    <?php if (hasPermission('manage_all_users')): ?>
                    <div class="mb-3">
                        <label for="role" class="form-label">Rôle</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Sélectionnez un rôle</option>
                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="editor" <?= $user['role'] === 'editor' ? 'selected' : '' ?>>Editor</option>
                            <option value="author" <?= $user['role'] === 'author' ? 'selected' : '' ?>>Author</option>
                            <option value="guest" <?= $user['role'] === 'guest' ? 'selected' : '' ?>>Guest</option>
                        </select>
                    </div>
                    <?php else: ?>
                    <input type="hidden" name="role" value="<?= htmlspecialchars($user['role']) ?>">
                    <div class="mb-3">
                        <label class="form-label">Rôle actuel</label>
                        <p class="form-control-plaintext">
                            <span class="badge bg-<?= 
                                $user['role'] === 'admin' ? 'danger' : (
                                $user['role'] === 'editor' ? 'warning' : (
                                $user['role'] === 'author' ? 'info' : 'secondary'
                                )) ?>">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </p>
                        <div class="form-text">Seuls les administrateurs peuvent modifier les rôles</div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>