<?php
// activate session php
session_start();

include '../config/conn.php';

// get form data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$username_admin = 'admin_wms';
$password_admin = '123456';

if (($username == $username_admin) && ($password == $password_admin)) {
    $_SESSION['status'] = "login";
    $_SESSION['role'] = 'Admin';
    $_SESSION['username'] = 'admin-wms';
    header("location:../views/admin/home.php?page=home");
    exit;
} else {
    try {
        $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $dbconnect->prepare(
            "SELECT * FROM users INNER JOIN division ON users.division_id = division.division_id WHERE username = ? AND password = ?"
        );
        $stmt->execute([$username, $password]);
        $data = $stmt->fetch();

        if ($data) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['division'] = strtolower(trim($data['division_name']));
            $_SESSION['status'] = "login";
            header("location:../views/user/".$_SESSION['division']."/home.php?page=home");
            exit;
        } else {
            header("location:../views/login.php?message=failed");
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>