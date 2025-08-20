<?php
require_once("auth.php");

// Vérifier que l'utilisateur est connecté et a les permissions
requirePermission('add_user');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $role = $_POST['role'] ?? 'guest';

    if (empty($email) || empty($pass) || empty($role)) {
        header("Location: index.php?error=missing_fields");
        exit();
    }

    require_once("./utils/tools.php");

    $pdo = new PDO(
        "mysql:dbname=bdcc",
        "root",
        ""
    );

    // Vérifier si l'email existe déjà
    $check_sql = "SELECT COUNT(*) FROM users WHERE email = ?";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->bindValue(1, $email, PDO::PARAM_STR);
    $check_stmt->execute();
    
    if ($check_stmt->fetchColumn() > 0) {
        header("Location: index.php?error=email_exists");
        exit();
    }

    // Insérer le nouvel utilisateur
    $pass_hashed = md5($pass);
    $sql = "INSERT INTO users (id, email, password, role) VALUES (NULL, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(1, $email, PDO::PARAM_STR);
    $stmt->bindValue(2, $pass_hashed, PDO::PARAM_STR);
    $stmt->bindValue(3, $role, PDO::PARAM_STR);
    $stmt->execute();

    header("Location: index.php?success=user_added");
} else {
    header("Location: index.php");
}
?>