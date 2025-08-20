<?php
session_start();

// Fonction pour vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fonction pour obtenir l'utilisateur actuel
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role']
    ];
}

// Fonction pour vérifier les permissions
function hasPermission($required_role, $target_user_id = null) {
    $user = getCurrentUser();
    if (!$user) {
        return false;
    }
    
    $role = $user['role'];
    $current_user_id = $user['id'];
    
    switch ($required_role) {
        case 'admin':
            // Admin peut tout faire
            return $role === 'admin';
            
        case 'manage_all_users':
            // Seul admin peut gérer tous les utilisateurs
            return $role === 'admin';
            
        case 'view_users':
            // Admin, editor et author peuvent voir les utilisateurs
            return in_array($role, ['admin', 'editor', 'author']);
            
        case 'edit_user':
            if ($role === 'admin') {
                // Admin peut modifier n'importe qui
                return true;
            } elseif (in_array($role, ['editor', 'author']) && $target_user_id) {
                // Editor et author peuvent modifier leur propre compte
                return $current_user_id == $target_user_id;
            } elseif ($role === 'guest' && $target_user_id) {
                // Guest peut modifier seulement son propre compte
                return $current_user_id == $target_user_id;
            }
            return false;
            
        case 'delete_user':
            // Seul admin peut supprimer des utilisateurs
            return $role === 'admin';
            
        case 'add_user':
            // Seul admin peut ajouter des utilisateurs
            return $role === 'admin';
            
        case 'view_own_profile':
            // Tous les utilisateurs connectés peuvent voir leur propre profil
            return $target_user_id && $current_user_id == $target_user_id;
            
        default:
            return false;
    }
}

// Fonction pour rediriger si non autorisé
function requirePermission($permission, $target_user_id = null) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
    
    if (!hasPermission($permission, $target_user_id)) {
        header('Location: access_denied.php');
        exit();
    }
}

// Fonction pour rediriger si non connecté
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}
?>