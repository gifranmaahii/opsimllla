<?php
include "../config/conn.php";

$so_no = $_POST['so_no'] ?? '';
$tenant = $_POST['tenant'] ?? '';
$sku_no = $_POST['sku_no'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$address = $_POST['address'] ?? '';
$so_status = $_POST['so_status'] ?? '';
$so_id = $_POST['so_id'] ?? '';

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("UPDATE outbound_mng SET so_no=?, tenant=?, sku_no=?, quantity=?, address=?, so_status=? WHERE so_id=?");
    $stmt->execute([$so_no, $tenant, $sku_no, $quantity, $address, $so_status, $so_id]);
    header("location:../views/user/client/outbound_mng.php?page=1B");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>