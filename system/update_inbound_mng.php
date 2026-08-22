<?php
include "../config/conn.php";

$smu_no = $_POST['smu_no'] ?? '';
$shipment_date = $_POST['shipment_date'] ?? '';
$tenant = $_POST['tenant'] ?? '';
$sku_no = $_POST['sku_no'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$expired_date = $_POST['expired_date'] ?? '';
$manufacturing_date = $_POST['manufacturing_date'] ?? '';
$order_status = $_POST['order_status'] ?? '';
$smu_id = $_POST['smu_id'] ?? '';

if ($quantity !== '' && !ctype_digit((string)$quantity)) {
    echo "Error: quantity must be numeric";
    exit;
}

if ($smu_id !== '' && !ctype_digit((string)$smu_id)) {
    echo "Error: smu_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("UPDATE inbound_mng SET smu_no=?, shipment_date=?, tenant=?, sku_no=?, quantity=?, expired_date=?, manufacturing_date=?, order_status=? WHERE smu_id=?");
    $stmt->execute([$smu_no, $shipment_date, $tenant, $sku_no, $quantity, $expired_date, $manufacturing_date, $order_status, $smu_id]);
    header("location:../views/user/warehouse/inbound_mng.php?page=1A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>