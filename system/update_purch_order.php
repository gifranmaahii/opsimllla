<?php
include "../config/conn.php";

$po_no = $_POST['po_no'] ?? '';
$fleet_type = $_POST['fleet_type'] ?? '';
$tenant = $_POST['tenant'] ?? '';
$loading_address = $_POST['loading_address'] ?? '';
$tenant_phone = $_POST['tenant_phone'] ?? '';
$pickup_date = $_POST['pickup_date'] ?? '';
$destination_address = $_POST['destination_address'] ?? '';
$status = $_POST['status'] ?? '';
$po_id = $_POST['po_id'] ?? '';

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("UPDATE delivery_order SET po_no=?, fleet_type=?, tenant=?, loading_address=?, tenant_phone=?, pickup_date=?, destination_address=?, status=? WHERE po_id=?");
    $stmt->execute([$po_no, $fleet_type, $tenant, $loading_address, $tenant_phone, $pickup_date, $destination_address, $status, $po_id]);
    header("location:../views/user/transporter/purch_order.php?page=4A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>