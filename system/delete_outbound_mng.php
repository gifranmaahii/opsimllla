<?php
include "../config/conn.php";

$so_id = $_GET['id'] ?? '';

if ($so_id !== '' && !ctype_digit((string)$so_id)) {
    echo "Error: so_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("DELETE FROM outbound_mng WHERE so_id=?");
    $stmt->execute([$so_id]);
    header("location:../views/user/client/outbound_mng.php?page=2A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>