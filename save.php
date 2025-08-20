<?php
require_once("auth.php");

// Vérifier que l'utilisateur est connecté
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['iddd'] ?? null;
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $role = $_POST['role'] ?? '';

    if (!$id || empty($email) || empty($role)) {
        header("Location: edit.php?iddd=$id&error=missing_fields");
        exit();
    }

    // Vérifier les permissions pour modifier cet utilisateur
    requirePermission('edit_user', $id);

    $pdo = new PDO(
        "mysql:dbname=bdcc",
        "root",
        ""
    );

    // Vérifier que l'utilisateur existe
    $check_sql = "SELECT * FROM users WHERE id = ?";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->bindValue(1, $id, PDO::PARAM_INT);
    $check_stmt->execute();
    $existing_user = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$existing_user) {
        header("Location: index.php?error=user_not_found");
        exit();
    }

    // Vérifier si l'email existe déjà pour un autre utilisateur
    $email_check_sql = "SELECT COUNT(*) FROM users WHERE email = ? AND id != ?";
    $email_check_stmt = $pdo->prepare($email_check_sql);
    $email_check_stmt->bindValue(1, $email, PDO::PARAM_STR);
    $email_check_stmt->bindValue(2, $id, PDO::PARAM_INT);
    $email_check_stmt->execute();

    if ($email_check_stmt->fetchColumn() > 0) {
        header("Location: edit.php?iddd=$id&error=email_exists");
        exit();
    }

    // Préparer la requête de mise à jour
    if (empty($pass)) {
        // Ne pas changer le mot de passe
        $sql = "UPDATE users SET email=?, role=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, $email, PDO::PARAM_STR);
        $stmt->bindValue(2, $role, PDO::PARAM_STR);
        $stmt->bindValue(3, $id, PDO::PARAM_INT);
    } else {
        // Changer le mot de passe
        $pass_hashed = md5($pass);
        $sql = "UPDATE users SET email=?, password=?, role=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(1, $email, PDO::PARAM_STR);
        $stmt->bindValue(2, $pass_hashed, PDO::PARAM_STR);
        $stmt->bindValue(3, $role, PDO::PARAM_STR);
        $stmt->bindValue(4, $id, PDO::PARAM_INT);
    }

    $stmt->execute();

    // Mettre à jour la session si l'utilisateur modifie son propre profil
    $current_user = getCurrentUser();
    if ($current_user['id'] == $id) {
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $role;
    }

    header("Location: index.php?success=user_updated");
} else {
    header("Location: index.php");
}
exit();
?>