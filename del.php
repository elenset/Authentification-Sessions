<?php
require_once("auth.php");
require_once("./utils/tools.php");

// Vérifier que l'utilisateur est connecté et a les permissions
requirePermission('delete_user');

$id = $_GET['iddd'] ?? null;

if (!$id) {
    header("Location: index.php?error=missing_id");
    exit();
}

$current_user = getCurrentUser();

// Empêcher la suppression de son propre compte
if ($current_user['id'] == $id) {
    header("Location: index.php?error=cannot_delete_self");
    exit();
}

$pdo = new PDO(
    "mysql:dbname=bdcc",
    "root",
    ""
);

// Vérifier que l'utilisateur existe
$check_sql = "SELECT COUNT(*) FROM users WHERE id = ?";
$check_stmt = $pdo->prepare($check_sql);
$check_stmt->bindValue(1, $id, PDO::PARAM_INT);
$check_stmt->execute();

if ($check_stmt->fetchColumn() == 0) {
    header("Location: index.php?error=user_not_found");
    exit();
}

// Supprimer l'utilisateur
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $id, PDO::PARAM_INT);
$stmt->execute();

header("Location: index.php?success=user_deleted");
exit();
?>