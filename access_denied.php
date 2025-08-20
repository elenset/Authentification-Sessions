<?php
require_once("auth.php");
requireLogin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès refusé - User Manager</title>
    <link rel="stylesheet" href="https://bootswatch.com/5/cerulean/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white text-center">
                        <h3><i class="bi bi-shield-exclamation"></i> Accès refusé</h3>
                    </div>
                    <div class="card-body text-center">
                        <p class="lead">Vous n'avez pas les permissions nécessaires pour accéder à cette ressource.</p>
                        <p>Votre rôle actuel : <strong><?= htmlspecialchars($_SESSION['user_role']) ?></strong></p>
                        <hr>
                        <a href="index.php" class="btn btn-primary">
                            <i class="bi bi-house"></i> Retour à l'accueil
                        </a>
                        <a href="logout.php" class="btn btn-outline-secondary">
                            <i class="bi bi-box-arrow-right"></i> Se déconnecter
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>