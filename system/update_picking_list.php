<?php
include "../config/conn.php";

$tenant = $_POST['tenant'] ?? '';
$sku = $_POST['sku'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity_per_box'] ?? '';
$address = $_POST['address'] ?? '';
$status = $_POST['status'] ?? '';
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
    $stmt = $dbconnect->prepare("UPDATE picking_list SET tenant=?, sku=?, category=?, 
quantity=?, address=?, status=? WHERE so_id=?");
    $stmt->execute([$tenant, $sku, $category, $quantity, $address, $status, $so_id]);
    header("location:../views/user/warehouse/delivery_order.php?page=2A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>