<?php
// api/submit_triage.php
header('Content-Type: application/json');
require_once '../config/config.php';
require_once '../ai/TriageDecision.php';
require_once '../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit(json_encode(['error'=>'Method not allowed']));
}

// ── 1. Sanitize & collect inputs ──────────────────
$pdo = getDB();
$p = $_POST;

$vitals = [
    'temperature'          => (float)($p['temperature']   ?? 37.0),
    'pulse_rate'           => (int)($p['pulse_rate']       ?? 80),
    'systolic_bp'          => (int)($p['systolic_bp']      ?? 120),
    'diastolic_bp'         => (int)($p['diastolic_bp']     ?? 80),
    'respiratory_rate'     => (int)($p['respiratory_rate'] ?? 16),
    'spo2'                 => (int)($p['spo2']             ?? 98),
    'gcs_score'            => (int)($p['gcs_score']        ?? 15),
    'pain_scale'           => (int)($p['pain_scale']       ?? 0),
    // Symptoms (1 = present)
    'bleeding'             => isset($p['bleeding'])             ? 1 : 0,
    'unconscious'          => isset($p['unconscious'])          ? 1 : 0,
    'convulsions'          => isset($p['convulsions'])          ? 1 : 0,
    'difficulty_breathing' => isset($p['difficulty_breathing']) ? 1 : 0,
    'severe_vomiting'      => isset($p['severe_vomiting'])      ? 1 : 0,
    'chest_pain'           => isset($p['chest_pain'])           ? 1 : 0,
    'high_fever'           => isset($p['high_fever'])           ? 1 : 0,
    'trauma_head'          => isset($p['trauma_head'])          ? 1 : 0,
    'pregnancy_complication'=> isset($p['pregnancy_complication'])? 1 : 0,
];

// ── 2. Run AI engine ──────────────────────────────
$result = TriageDecision::decide($vitals);

// ── 3. Generate token number ──────────────────────
$prefix = match($result['level']) {
    'Emergency' => 'E', 'Priority' => 'P', default => 'Q'
};
$token = TOKEN_PREFIX . '-' . $prefix . '-' . str_pad(rand(1,999), 3, '0', STR_PAD_LEFT);

// ── 4. Save to database ───────────────────────────
$sql = "INSERT INTO triage_records
    (patient_id, assessed_by, temperature, pulse_rate, systolic_bp, diastolic_bp,
     respiratory_rate, spo2, gcs_score, pain_scale, bleeding, unconscious, convulsions,
     difficulty_breathing, severe_vomiting, chest_pain, high_fever, trauma_head,
     pregnancy_complication, fuzzy_score, priority_level, token_number, nurse_notes)
    VALUES (:pid,:uid,:temp,:pr,:sbp,:dbp,:rr,:spo2,:gcs,:pain,:bl,:unc,:conv,
            :db,:sv,:cp,:hf,:th,:pc,:score,:level,:token,:notes)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':pid'   => (int)$p['patient_id'],
    ':uid'   => $_SESSION['user_id'],
    ':temp'  => $vitals['temperature'],
    ':pr'    => $vitals['pulse_rate'],
    ':sbp'   => $vitals['systolic_bp'],
    ':dbp'   => $vitals['diastolic_bp'],
    ':rr'    => $vitals['respiratory_rate'],
    ':spo2'  => $vitals['spo2'],
    ':gcs'   => $vitals['gcs_score'],
    ':pain'  => $vitals['pain_scale'],
    ':bl'    => $vitals['bleeding'],
    ':unc'   => $vitals['unconscious'],
    ':conv'  => $vitals['convulsions'],
    ':db'    => $vitals['difficulty_breathing'],
    ':sv'    => $vitals['severe_vomiting'],
    ':cp'    => $vitals['chest_pain'],
    ':hf'    => $vitals['high_fever'],
    ':th'    => $vitals['trauma_head'],
    ':pc'    => $vitals['pregnancy_complication'],
    ':score' => $result['score'],
    ':level' => $result['level'],
    ':token' => $token,
    ':notes' => htmlspecialchars($p['nurse_notes'] ?? ''),
]);

// ── 5. Return JSON response ───────────────────────
echo json_encode([
    'success'       => true,
    'triage_id'     => $pdo->lastInsertId(),
    'priority_level'=> $result['level'],
    'fuzzy_score'   => $result['score'],
    'decision_basis'=> $result['basis'],
    'token'         => $token,
]);

