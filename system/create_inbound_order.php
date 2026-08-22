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

if ($quantity !== '' && !ctype_digit((string)$quantity)) {
    echo "Error: quantity must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare(
        "INSERT INTO inbound_mng (smu_no, shipment_date, tenant, sku_no, quantity, expired_date, manufacturing_date, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([$smu_no, $shipment_date, $tenant, $sku_no, $quantity, $expired_date, $manufacturing_date, $order_status]);
    header("location:../views/user/client/inbound_mng.php?page=1A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>