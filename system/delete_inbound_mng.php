<?php
include "../config/conn.php";

$smu_id = $_GET['id'] ?? '';

if ($smu_id !== '' && !ctype_digit((string)$smu_id)) {
    echo "Error: smu_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("DELETE FROM inbound_mng WHERE smu_id=?");
    $stmt->execute([$smu_id]);
    header("location:../views/user/client/inbound_mng.php?page=1A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>