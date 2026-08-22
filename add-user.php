<?php
    session_start();
    include "config/conn.php";
    $username       = $_POST['username'] ?? '';
    $password       = $_POST['password'] ?? '';
    $user_name      = $_POST['user_name'] ?? '';
    $user_bank      = $_POST['user_bank'] ?? '';
    $account_number = $_POST['account_number'] ?? '';
    $division_id    = $_POST['division_id'] ?? '';

    // account_number must be numeric because the DB column is BIGINT/INTEGER
    if (!ctype_digit((string)$account_number)) {
        header("location:views/admin/add-user.php?message=account_number_must_be_numeric");
        exit;
    }

    try {
        $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $dbconnect->prepare(
            "INSERT INTO users (username, password, user_name, user_bank, account_number, division_id) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([$username, $password, $user_name, $user_bank, $account_number, $division_id]);
        header("location:views/admin/user.php?page=1A");
        exit;
    } catch (PDOException $e) {
        echo "INSERT failed: " . $e->getMessage();
    }

    $dbconnect = null;
?>