<?php
// modules/nurse/update_triage.php — Nurse updates triage status
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('nurse', 'admin', 'doctor');
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = getDB();
    $tid    = (int)($_POST['triage_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    $allowed = ['Waiting', 'In Treatment', 'Discharged', 'Referred'];
 
    if ($tid && in_array($status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE triage_records SET status = ? WHERE triage_id = ?");
        $stmt->execute([$status, $tid]);
    }
}
 
// Return JSON if AJAX, otherwise redirect
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
} else {
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/triage/dashboard.php'));
}
exit;

