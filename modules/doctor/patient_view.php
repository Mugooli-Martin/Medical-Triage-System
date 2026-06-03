<?php
// modules/doctor/patient_view.php — Doctor: prioritized patient queue
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('doctor', 'admin');
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
 
$pdo = getDB();
$sql = "SELECT t.triage_id, t.token_number, t.priority_level, t.fuzzy_score,
               t.status, t.visit_date, t.nurse_notes,
               t.temperature, t.pulse_rate, t.systolic_bp, t.spo2, t.gcs_score,
               p.full_name, p.patient_no, p.gender, p.date_of_birth
        FROM triage_records t
        JOIN patients p ON p.patient_id = t.patient_id
        WHERE t.status = 'Waiting'
        ORDER BY FIELD(t.priority_level,'Emergency','Priority','Queue'), t.visit_date ASC";
$patients = $pdo->query($sql)->fetchAll();
?>
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index:9999"></div>
<div class="container-fluid py-4">
    <h4 class="text-primary mb-3"><i class="bi bi-person-lines-fill"></i> Waiting Patients — Priority Order</h4>
 
    <?php if (empty($patients)): ?>
        <div class="alert alert-info">No patients currently waiting.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Token</th><th>Patient</th><th>Level</th>
                    <th>AI Score</th><th>Key Vitals</th><th>Arrived</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($patients as $r):
                $lvlClass = ['Emergency'=>'danger','Priority'=>'warning','Queue'=>'success'][$r['priority_level']] ?? 'secondary';
            ?>
            <tr class="table-<?= $lvlClass === 'warning' ? 'warning' : ($lvlClass === 'danger' ? 'danger' : 'success') ?>
                            bg-opacity-25">
                <td><strong><?= htmlspecialchars($r['token_number']) ?></strong></td>
                <td>
                    <?= htmlspecialchars($r['full_name']) ?><br>
                    <small class="text-muted"><?= htmlspecialchars($r['patient_no']) ?></small>
                </td>
                <td>
                    <span class="badge bg-<?= $lvlClass ?> fs-6">
                        <?= $r['priority_level'] ?>
                    </span>
                </td>
                <td><?= number_format($r['fuzzy_score'],1) ?>/100</td>
                <td>
                    <small>
                        T: <?= $r['temperature'] ?>°C |
                        P: <?= $r['pulse_rate'] ?>bpm |
                        BP: <?= $r['systolic_bp'] ?>mmHg |
                        SpO2: <?= $r['spo2'] ?>%
                    </small>
                </td>
                <td><?= date('H:i', strtotime($r['visit_date'])) ?></td>
                <td>
                    <a href="treatment_notes.php?tid=<?= $r['triage_id'] ?>"
                       class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil-square"></i> Treat
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require_once '../../includes/footer.php'; ?>
