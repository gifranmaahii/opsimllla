<?php
session_start();
include "../config/conn.php";

$username = $_POST['username'] ?? '';
$account_number = $_POST['account_number'] ?? '';
$user_name = $_POST['user_name'] ?? '';
$user_bank = $_POST['user_bank'] ?? '';
$password = $_POST['password'] ?? '';
$division_id = $_POST['division_id'] ?? '';
$user_id = $_POST['user_id'] ?? '';

if (!ctype_digit((string)$account_number)) {
    header("location:../views/admin/update-user.php?id=" . urlencode($user_id) . "&message=account_number_must_be_numeric");
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("UPDATE users SET username=?, account_number=?, user_name=?, user_bank=?, password=?, division_id=? WHERE user_id=?");
    $stmt->execute([$username, $account_number, $user_name, $user_bank, $password, $division_id, $user_id]);
    header("location:../views/admin/user.php?page=1A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>