<?php
// api/register_patient.php  — AJAX endpoint: register new patient
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../includes/auth_check.php';
 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit(json_encode(['error' => 'Method not allowed']));
}
 
$pdo      = getDB();
$fullName = trim(htmlspecialchars($_POST['full_name'] ?? ''));
if (!$fullName) {
    http_response_code(422); exit(json_encode(['error' => 'Full name is required']));
}
 
// Auto-generate patient_no: MUS-YYYY-NNNN
$year   = date('Y');
$prefix = "MUS-{$year}-";
$stmt   = $pdo->prepare("SELECT COUNT(*) FROM patients WHERE patient_no LIKE ?");
$stmt->execute([$prefix . '%']);
$count  = (int)$stmt->fetchColumn() + 1;
$patientNo = $prefix . str_pad($count, 4, '0', STR_PAD_LEFT);
 
$stmt = $pdo->prepare(
    "INSERT INTO patients (patient_no, full_name, date_of_birth, gender, phone, address, registered_by)
     VALUES (:pno, :name, :dob, :gender, :phone, :addr, :uid)"
);
$stmt->execute([
    ':pno'    => $patientNo,
    ':name'   => $fullName,
    ':dob'    => $_POST['date_of_birth'] ?: null,
    ':gender' => $_POST['gender'] ?: null,
    ':phone'  => htmlspecialchars($_POST['phone'] ?? ''),
    ':addr'   => htmlspecialchars($_POST['address'] ?? ''),
    ':uid'    => $_SESSION['user_id'],
]);
 
echo json_encode([
    'success'    => true,
    'patient_id' => $pdo->lastInsertId(),
    'patient_no' => $patientNo,
    'full_name'  => $fullName,
]);

