<?php
include "../config/conn.php";

$so_no = $_POST['so_no'] ?? '';
$tenant = $_POST['tenant'] ?? '';
$sku_no = $_POST['sku_no'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$address = $_POST['address'] ?? '';
$so_status = $_POST['so_status'] ?? '';
$so_id = $_POST['so_id'] ?? '';

if ($quantity !== '' && !ctype_digit((string)$quantity)) {
    echo "Error: quantity must be numeric";
    exit;
}

if ($so_id !== '' && !ctype_digit((string)$so_id)) {
    echo "Error: so_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("UPDATE outbound_mng SET so_no=?, tenant=?, sku_no=?, category=?, quantity=?, address=?, so_status=? WHERE so_id=?");
    $stmt->execute([$so_no, $tenant, $sku_no, $category, $quantity, $address, $so_status, $so_id]);
    header("location:../views/user/warehouse/outbound_mng.php?page=3B");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>