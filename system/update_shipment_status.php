<?php
include "../config/conn.php";

$no_plate = $_POST['no_plate'] ?? '';
$fleet_type = $_POST['fleet_type'] ?? '';
$no_surat = $_POST['no_surat'] ?? '';
$po_no = $_POST['po_no'] ?? '';
$fleet_location = $_POST['fleet_location'] ?? '';
$surat_jalan = $_POST['surat_jalan'] ?? '';
$shp_status = $_POST['shp_status'] ?? '';
$plate_id = $_POST['plate_id'] ?? '';

if ($plate_id !== '' && !ctype_digit((string)$plate_id)) {
    echo "Error: plate_id must be numeric";
    exit;
}

try {
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare(
        "UPDATE shipment_status SET no_plate=?, fleet_type=?, no_surat=?, po_no=?, fleet_location=?, surat_jalan=?, shp_status=?, plate_id=? WHERE plate_id=?"
    );
    $stmt->execute([$no_plate, $fleet_type, $no_surat, $po_no, $fleet_location, $surat_jalan, $shp_status, $plate_id, $plate_id]);
    header("location:../views/user/transporter/shipment_status.php?page=2A");
    exit;
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

$dbconnect = null;
?>