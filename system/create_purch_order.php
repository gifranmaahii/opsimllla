<?php
include "../config/conn.php";

$po_no = $_POST['po_id'] ?? '';
$fleet_type = $_POST['fleet_type'] ?? '';
$tenant = $_POST['tenant'] ?? '';
$loading_address = $_POST['loading_address'] ?? '';
$pickup_date = $_POST['pickup_date'] ?? '';
$destination_address = $_POST['destination_address'] ?? '';
$status = $_POST['status'] ?? '';

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("INSERT INTO delivery_order (po_no, fleet_type, tenant, loading_address, pickup_date, destination_address, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$po_no, $fleet_type, $tenant, $loading_address, $pickup_date, $destination_address, $status]);
    header("location:../views/user/transporter/purch_order.php?page=4A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>