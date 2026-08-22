<?php
include "../config/conn.php";

$so_no = $_POST['so_no'] ?? '';
$tenant = $_POST['tenant'] ?? '';
$sku_no = $_POST['sku_no'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$address = $_POST['address'] ?? '';
$so_status = $_POST['so_status'] ?? '';

if ($quantity !== '' && !ctype_digit((string)$quantity)) {
    echo "Error: quantity must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare(
        "INSERT INTO outbound_mng (so_no, tenant, sku_no, category, quantity, address, so_status) VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$so_no, $tenant, $sku_no, $category, $quantity, $address, $so_status]);
    header("location:../views/user/client/outbound_mng.php?page=2A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>