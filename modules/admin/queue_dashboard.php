<?php
// modules/admin/queue_dashboard.php — Live Queue Dashboard
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('admin', 'doctor', 'nurse');
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index:9999"></div>
 
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary mb-0">
            <i class="bi bi-speedometer2"></i> Live Triage Queue
        </h4>
        <span class="badge bg-secondary" id="lastUpdated">Updating...</span>
    </div>
 
    <!-- Stats row -->
    <div class="row g-3 mb-4" id="statsRow">
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow-sm">
                <div class="card-body text-center">
                    <h2 id="countEmergency">—</h2>
                    <small>🔴 EMERGENCY</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow-sm">
                <div class="card-body text-center">
                    <h2 id="countPriority">—</h2>
                    <small>🟡 PRIORITY</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body text-center">
                    <h2 id="countQueue">—</h2>
                    <small>🟢 QUEUE</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow-sm">
                <div class="card-body text-center">
                    <h2 id="countTotal">—</h2>
                    <small>📋 TOTAL WAITING</small>
                </div>
            </div>
        </div>
    </div>
 
    <!-- Queue table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Token</th>
                            <th>Patient Name</th>
                            <th>Patient No</th>
                            <th>Priority</th>
                            <th>AI Score</th>
                            <th>Arrived</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="queueBody">
                        <tr><td colspan="7" class="text-center text-muted py-4">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
 
<script src="/triage/assets/js/queue.js"></script>
<script>
// Override queue.js refreshQueue to also update stats and add status button
const _origRefresh = refreshQueue;
async function refreshQueue() {
    const res  = await fetch('/triage/api/get_queue.php');
    const rows = await res.json();
    const tbody = document.getElementById('queueBody');
    tbody.innerHTML = '';
 
    let counts = { Emergency: 0, Priority: 0, Queue: 0 };
    const colour = { Emergency:'table-danger', Priority:'table-warning', Queue:'table-success' };
 
    rows.forEach(r => {
        counts[r.priority_level] = (counts[r.priority_level] || 0) + 1;
        const lvl = r.priority_level;
        const tr = document.createElement('tr');
        tr.className = colour[lvl] || '';
        tr.innerHTML = `
            <td><strong>${r.token_number}</strong></td>
            <td>${r.full_name}</td>
            <td>${r.patient_no}</td>
            <td><span class="badge bg-${lvl==='Emergency'?'danger':lvl==='Priority'?'warning text-dark':'success'}">${lvl}</span></td>
            <td>${parseFloat(r.fuzzy_score).toFixed(1)}</td>
            <td>${new Date(r.visit_date).toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'})}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary"
                        onclick="callPatient(${r.triage_id})">
                    <i class="bi bi-bell"></i> Call
                </button>
            </td>`;
        tbody.appendChild(tr);
    });
 
    document.getElementById('countEmergency').textContent = counts.Emergency || 0;
    document.getElementById('countPriority').textContent  = counts.Priority  || 0;
    document.getElementById('countQueue').textContent     = counts.Queue     || 0;
    document.getElementById('countTotal').textContent     = rows.length;
    document.getElementById('lastUpdated').textContent    =
        'Updated: ' + new Date().toLocaleTimeString();
}
 
async function callPatient(triageId) {
    const fd = new FormData();
    fd.append('triage_id', triageId);
    fd.append('status', 'In Treatment');
    await fetch('/triage/modules/nurse/update_triage.php', { method: 'POST', body: fd });
    refreshQueue();
    showToast('Patient called — status updated to In Treatment', 'info');
}
</script>
<?php require_once '../../includes/footer.php'; ?>

