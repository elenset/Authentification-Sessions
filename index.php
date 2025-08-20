<?php
require_once("./utils/tools.php");
require_once("auth.php");

// Vérifier si l'utilisateur est connecté
requireLogin();

$current_user = getCurrentUser();

$pdo = new PDO(
    "mysql:dbname=bdcc",
    "root",
    ""
);

$sql = "SELECT * from users";
$stmt = $pdo->query($sql);

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Manager - Gestion des utilisateurs</title>
    <link rel="stylesheet" href="https://bootswatch.com/5/cerulean/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">User Manager</span>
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

        <h1>Gestion des utilisateurs</h1>
        
        <?php 
        // Affichage des messages de succès et d'erreur
        if (isset($_GET['success'])) {
            $success_messages = [
                'user_added' => 'L\'utilisateur a été ajouté avec succès.',
                'user_updated' => 'L\'utilisateur a été mis à jour avec succès.',
                'user_deleted' => 'L\'utilisateur a été supprimé avec succès.'
            ];
            $message = $success_messages[$_GET['success']] ?? 'Opération réussie.';
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> ' . htmlspecialchars($message) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
        
        if (isset($_GET['error'])) {
            $error_messages = [
                'missing_fields' => 'Veuillez remplir tous les champs obligatoires.',
                'email_exists' => 'Cette adresse email existe déjà.',
                'user_not_found' => 'Utilisateur introuvable.',
                'cannot_delete_self' => 'Vous ne pouvez pas supprimer votre propre compte.',
                'missing_id' => 'ID utilisateur manquant.'
            ];
            $message = $error_messages[$_GET['error']] ?? 'Une erreur est survenue.';
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> ' . htmlspecialchars($message) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                  </div>';
        }
        ?>
        
        <?php if (hasPermission('add_user')): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Ajouter un nouvel utilisateur</h5>
            </div>
            <div class="card-body">
                <form action="add.php" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <input type="email" name="email" placeholder="Email" class="form-control mb-3" required>
                        </div>
                        <div class="col-md-6">
                            <input type="password" name="pass" placeholder="Mot de passe" class="form-control mb-3" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <select name="role" class="form-select mb-3" required>
                                <option value="">Sélectionnez un rôle</option>
                                <option value="admin">Admin</option>
                                <option value="editor">Editor</option>
                                <option value="author">Author</option>
                                <option value="guest">Guest</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-person-plus"></i> Ajouter l'utilisateur
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
        <?php if (hasPermission('view_users')): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Liste des utilisateurs</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Mot de passe</th>
                            <th>Rôle</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <?php 
                            // Contrôler la visibilité des utilisateurs
                            $can_view_this_user = false;
                            if (hasPermission('manage_all_users')) {
                                // Admin peut voir tous les utilisateurs
                                $can_view_this_user = true;
                            } elseif (hasPermission('view_users') && $user['id'] == $current_user['id']) {
                                // Editor, Author peuvent voir leur propre compte
                                $can_view_this_user = true;
                            } elseif ($current_user['role'] === 'guest' && $user['id'] == $current_user['id']) {
                                // Guest ne peut voir que son propre compte
                                $can_view_this_user = true;
                            }
                            ?>
                            <?php if ($can_view_this_user): ?>
                            <tr>
                                <td class="text-center">
                                    <?= $user['id'] ?>
                                </td>
                                <td>
                                    <?= htmlspecialchars($user['email']) ?>
                                </td>
                                <td>
                                    <span class="text-muted">••••••••</span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= 
                                        $user['role'] === 'admin' ? 'danger' : (
                                        $user['role'] === 'editor' ? 'warning' : (
                                        $user['role'] === 'author' ? 'info' : 'secondary'
                                        )) ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if (hasPermission('edit_user', $user['id'])): ?>
                                        <a href="edit.php?iddd=<?= $user['id'] ?>"
                                           class="btn btn-outline-primary btn-sm me-2">
                                            <i class="bi bi-pencil"></i> Modifier
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (hasPermission('delete_user') && $user['id'] != $current_user['id']): ?>
                                        <a onclick="confirmerSuppression(event)" 
                                           href="del.php?iddd=<?= $user['id'] ?>"
                                           class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i> Supprimer
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if ($user['id'] == $current_user['id']): ?>
                                        <span class="badge bg-success">Votre compte</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i>
            Vous n'avez pas les permissions pour voir la liste des utilisateurs.
        </div>
        <?php endif; ?>
    </div>
    <?php 
    log_r($users);
    log_r($_REQUEST);
    ?>
    <script>
        function confirmerSuppression(evt) {
            evt.preventDefault();
            if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
                location.href = evt.target.href;
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>