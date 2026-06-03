<?php
// modules/admin/reports.php — Admin: triage statistics + chart + CSV export
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('admin');
 
$pdo = getDB();
 
// ── CSV Export ───────────────────────────────────────────
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="triage_report_' . date('Ymd') . '.csv"');
    $rows = $pdo->query(
        "SELECT t.triage_id, t.token_number, p.patient_no, p.full_name,
                t.priority_level, t.fuzzy_score, t.status, t.visit_date
         FROM triage_records t JOIN patients p ON p.patient_id=t.patient_id
         ORDER BY t.visit_date DESC"
    )->fetchAll();
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID','Token','Patient No','Full Name','Level','Score','Status','Date']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['triage_id'], $r['token_number'], $r['patient_no'], $r['full_name'],
            $r['priority_level'], $r['fuzzy_score'], $r['status'], $r['visit_date']
        ]);
    }
    fclose($out); exit;
}
 
// ── Stats queries ────────────────────────────────────────
$totals = $pdo->query(
    "SELECT priority_level, COUNT(*) AS cnt
     FROM triage_records GROUP BY priority_level"
)->fetchAll(PDO::FETCH_KEY_PAIR);
 
$daily = $pdo->query(
    "SELECT DATE(visit_date) AS day, priority_level, COUNT(*) AS cnt
     FROM triage_records
     WHERE visit_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     GROUP BY day, priority_level
     ORDER BY day"
)->fetchAll();
 
// Organise for Chart.js
$days = []; $chartE = []; $chartP = []; $chartQ = [];
foreach ($daily as $row) {
    $days[] = $row['day'];
}
$days = array_values(array_unique($days));
foreach ($days as $d) {
    $chartE[] = 0; $chartP[] = 0; $chartQ[] = 0;
}
foreach ($daily as $row) {
    $idx = array_search($row['day'], $days);
    if ($row['priority_level'] === 'Emergency') $chartE[$idx] = (int)$row['cnt'];
    if ($row['priority_level'] === 'Priority')  $chartP[$idx] = (int)$row['cnt'];
    if ($row['priority_level'] === 'Queue')     $chartQ[$idx] = (int)$row['cnt'];
}
 
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="text-primary mb-0"><i class="bi bi-bar-chart"></i> Triage Reports</h4>
        <a href="?export=csv" class="btn btn-outline-success btn-sm">
            <i class="bi bi-download"></i> Export CSV
        </a>
    </div>
 
    <!-- Totals -->
    <div class="row g-3 mb-4">
        <?php
        $labels = ['Emergency'=>['danger','🔴'],'Priority'=>['warning','🟡'],'Queue'=>['success','🟢']];
        foreach ($labels as $lvl => [$col, $icon]): ?>
        <div class="col-md-4">
            <div class="card text-white bg-<?= $col ?> shadow-sm text-center py-3">
                <h1><?= $totals[$lvl] ?? 0 ?></h1>
                <p class="mb-0"><?= $icon ?> <?= $lvl ?> (all time)</p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
 
    <!-- Bar Chart -->
    <div class="card shadow-sm">
        <div class="card-header bg-white fw-bold">Daily Triage Counts — Last 7 Days</div>
        <div class="card-body">
            <canvas id="triageChart" height="100"></canvas>
        </div>
    </div>
</div>
 
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('triageChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($days) ?>,
        datasets: [
            { label: 'Emergency', data: <?= json_encode($chartE) ?>, backgroundColor: '#dc3545' },
            { label: 'Priority',  data: <?= json_encode($chartP) ?>, backgroundColor: '#fd7e14' },
            { label: 'Queue',     data: <?= json_encode($chartQ) ?>, backgroundColor: '#198754' },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } }
    }
});
</script>
<?php require_once '../../includes/footer.php'; ?>

 
