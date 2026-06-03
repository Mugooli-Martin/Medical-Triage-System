<?php
// modules/receptionist/search_patient.php
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('receptionist', 'admin');
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>
<div class="container-fluid py-4">
    <div class="col-lg-9 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-search"></i> Search Patient</h5>
            </div>
            <div class="card-body">
                <div class="input-group mb-4">
                    <input type="text" id="searchInput" class="form-control form-control-lg"
                           placeholder="Enter Patient Number (e.g. MUS-2026-0001) or Full Name">
                    <button class="btn btn-primary" onclick="doSearch()">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
 
                <div id="resultArea"></div>
            </div>
        </div>
    </div>
</div>
 
<script>
async function doSearch() {
    const q = document.getElementById('searchInput').value.trim();
    if (!q) return;
    const res  = await fetch('/triage/api/get_patient.php?q=' + encodeURIComponent(q));
    const data = await res.json();
    const area = document.getElementById('resultArea');
 
    if (data.found) {
        const p = data;
        area.innerHTML = `
        <table class="table table-bordered table-hover">
            <thead><tr><th colspan="2" class="bg-primary text-white">Patient Details</th></tr></thead>
            <tbody>
                <tr><th>Patient Number</th><td class="fw-bold text-primary fs-5">${p.patient_no}</td></tr>
                <tr><th>Full Name</th><td>${p.full_name}</td></tr>
                <tr><th>Date of Birth</th><td>${p.date_of_birth || '—'}</td></tr>
                <tr><th>Gender</th><td>${p.gender || '—'}</td></tr>
                <tr><th>Phone</th><td>${p.phone || '—'}</td></tr>
                <tr><th>Address</th><td>${p.address || '—'}</td></tr>
                <tr><th>Registered At</th><td>${p.registered_at}</td></tr>
            </tbody>
        </table>`;
    } else {
        area.innerHTML = '<div class="alert alert-warning">No patient found for that search.</div>';
    }
}
document.getElementById('searchInput')
    .addEventListener('keypress', e => { if (e.key === 'Enter') doSearch(); });
</script>
<?php require_once '../../includes/footer.php'; ?>

 
