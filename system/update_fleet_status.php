<?php
include "../config/conn.php";

$no_plate = $_POST['no_plate'] ?? '';
$fleet_type = $_POST['fleet_type'] ?? '';
$driver_name = $_POST['driver_name'] ?? '';
$driver_phone = $_POST['driver_phone'] ?? '';
$fleet_location = $_POST['fleet_location'] ?? '';
$surat_jalan = $_POST['surat_jalan'] ?? '';
$flt_status = $_POST['flt_status'] ?? '';
$plate_id = $_POST['plate_id'] ?? '';

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("UPDATE fleet_status SET no_plate=?, fleet_type=?, driver_name=?, driver_phone=?, fleet_location=?, surat_jalan=?, flt_status=? WHERE plate_id=?");
    $stmt->execute([$no_plate, $fleet_type, $driver_name, $driver_phone, $fleet_location, $surat_jalan, $flt_status, $plate_id]);
    header("location:../views/user/transporter/fleet_status.php?page=3A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>