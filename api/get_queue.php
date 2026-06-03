<?php
// api/get_queue.php
header('Content-Type: application/json');
require_once '../config/config.php';

$pdo = getDB();
$sql = "SELECT t.triage_id, t.token_number, t.priority_level, t.fuzzy_score,
               t.status, t.visit_date, p.full_name, p.patient_no
        FROM triage_records t
        JOIN patients p ON p.patient_id = t.patient_id
        WHERE t.status = 'Waiting'
        ORDER BY
          FIELD(t.priority_level,'Emergency','Priority','Queue'),
          t.visit_date ASC";

echo json_encode($pdo->query($sql)->fetchAll());
