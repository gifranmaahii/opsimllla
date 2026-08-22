<?php
include "../config/conn.php";

$po_id = $_GET['id'] ?? '';

if ($po_id !== '' && !ctype_digit((string)$po_id)) {
    echo "Error: po_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("DELETE FROM delivery_order WHERE po_id=?");
    $stmt->execute([$po_id]);
    header("location:../views/user/warehouse/delivery_order.php?page=4A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>