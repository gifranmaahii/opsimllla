<?php
include "../config/conn.php";

$shipment_id = $_GET['id'] ?? '';

if ($shipment_id !== '' && !ctype_digit((string)$shipment_id)) {
    echo "Error: shipment_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("DELETE FROM shipment_status WHERE shipment_id=?");
    $stmt->execute([$shipment_id]);
    header("location:../views/user/transporter/shipment_status.php?page=2A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>