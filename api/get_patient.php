<?php
// api/get_patient.php — AJAX: fetch patient by patient_no or partial name
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../includes/auth_check.php';
 
$pdo = getDB();
$q   = trim($_GET['q'] ?? $_GET['pn'] ?? '');
 
if (!$q) {
    echo json_encode(['found' => false]); exit;
}
 
// Try exact patient_no match first, then name LIKE
$stmt = $pdo->prepare(
    "SELECT patient_id, patient_no, full_name, date_of_birth, gender, phone, address,
            registered_at
     FROM patients
     WHERE patient_no = ? OR full_name LIKE ?
     ORDER BY registered_at DESC
     LIMIT 1"
);
$stmt->execute([$q, '%' . $q . '%']);
$row = $stmt->fetch();
 
if ($row) {
    echo json_encode(['found' => true] + $row);
} else {
    echo json_encode(['found' => false]);
}

