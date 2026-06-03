<?php
// modules/doctor/treatment_notes.php — Doctor adds diagnosis & treatment
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('doctor', 'admin');
 
$pdo = getDB();
$tid = (int)($_GET['tid'] ?? 0);
if (!$tid) { header('Location: patient_view.php'); exit; }
 
// Fetch triage + patient
$stmt = $pdo->prepare(
    "SELECT t.*, p.full_name, p.patient_no, p.gender, p.date_of_birth
     FROM triage_records t
     JOIN patients p ON p.patient_id = t.patient_id
     WHERE t.triage_id = ?"
);
$stmt->execute([$tid]);
$rec = $stmt->fetch();
if (!$rec) { header('Location: patient_view.php'); exit; }
 
// Handle POST
$saved = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ins = $pdo->prepare(
        "INSERT INTO treatment_notes (triage_id, doctor_id, diagnosis, treatment, referral)
         VALUES (?,?,?,?,?)"
    );
    $ins->execute([
        $tid,
        $_SESSION['user_id'],
        htmlspecialchars($_POST['diagnosis']  ?? ''),
        htmlspecialchars($_POST['treatment']  ?? ''),
        htmlspecialchars($_POST['referral']   ?? ''),
    ]);
    // Update status
    $pdo->prepare("UPDATE triage_records SET status='In Treatment' WHERE triage_id=?")
        ->execute([$tid]);
    $saved = true;
}
 
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <?php if ($saved): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> Treatment notes saved successfully.
                <a href="patient_view.php" class="alert-link ms-2">Back to Queue</a>
            </div>
            <?php endif; ?>
 
            <!-- Patient summary card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-<?=
                    ['Emergency'=>'danger','Priority'=>'warning','Queue'=>'success'][$rec['priority_level']] ?? 'secondary'
                ?> text-white">
                    <h5 class="mb-0">
                        <?= htmlspecialchars($rec['token_number']) ?> —
                        <?= htmlspecialchars($rec['full_name']) ?>
                        <span class="badge bg-light text-dark ms-2"><?= $rec['priority_level'] ?></span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Patient No:</strong> <?= htmlspecialchars($rec['patient_no']) ?><br>
                            <strong>Gender:</strong> <?= $rec['gender'] ?> |
                            <strong>DOB:</strong> <?= $rec['date_of_birth'] ?? '—' ?><br>
                            <strong>AI Score:</strong> <?= number_format($rec['fuzzy_score'],1) ?>/100 |
                            <strong>Arrived:</strong> <?= date('d M Y H:i', strtotime($rec['visit_date'])) ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Vitals:</strong> Temp <?= $rec['temperature'] ?>°C,
                            Pulse <?= $rec['pulse_rate'] ?> bpm,
                            BP <?= $rec['systolic_bp'] ?>/<?= $rec['diastolic_bp'] ?> mmHg,
                            SpO2 <?= $rec['spo2'] ?>%,
                            GCS <?= $rec['gcs_score'] ?>,
                            Pain <?= $rec['pain_scale'] ?>/10
                        </div>
                    </div>
                    <?php if ($rec['nurse_notes']): ?>
                    <div class="mt-2">
                        <strong>Nurse Notes:</strong>
                        <?= htmlspecialchars($rec['nurse_notes']) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
 
            <!-- Treatment form -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-file-medical"></i> Treatment Notes</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Diagnosis</label>
                            <textarea name="diagnosis" class="form-control" rows="3"
                                      placeholder="Primary diagnosis / clinical impression..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Treatment / Management Plan</label>
                            <textarea name="treatment" class="form-control" rows="3"
                                      placeholder="Medications, procedures, instructions..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Referral (if applicable)</label>
                            <input type="text" name="referral" class="form-control"
                                   placeholder="e.g. Refer to Iganga Regional Hospital — Surgical Unit">
                        </div>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save"></i> Save Notes
                        </button>
                        <a href="patient_view.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>

