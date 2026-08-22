<?php
include "../config/conn.php";

$plate_id = $_GET['id'] ?? '';

if ($plate_id !== '' && !ctype_digit((string)$plate_id)) {
    echo "Error: plate_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("DELETE FROM fleet_status WHERE plate_id=?");
    $stmt->execute([$plate_id]);
    header("location:../views/user/transporter/fleet_status.php?page=3A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>