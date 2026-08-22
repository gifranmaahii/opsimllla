<?php
session_start();
include "../config/conn.php";

$user_id = $_GET['id'] ?? '';

if ($user_id !== '' && !ctype_digit((string)$user_id)) {
    echo "Error: user_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("DELETE FROM users WHERE user_id=?");
    $stmt->execute([$user_id]);
    header("location:../views/admin/user.php?page=1A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>