<?php
// modules/receptionist/register_patient.php
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('receptionist', 'admin');
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>
<!-- Toast container -->
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index:9999"></div>
 
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-person-plus"></i> Register New Patient</h5>
                </div>
                <div class="card-body">
                    <form id="regForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control"
                                       placeholder="e.g. Nakato Sarah" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Gender</label>
                                <select name="gender" class="form-select">
                                    <option value="">-- Select --</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                    <option>Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Phone Number</label>
                                <input type="text" name="phone" class="form-control"
                                       placeholder="e.g. 0700123456">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold">Address</label>
                                <input type="text" name="address" class="form-control"
                                       placeholder="Village / Sub-county / District">
                            </div>
                        </div>
                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save"></i> Register Patient
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">Clear</button>
                        </div>
                    </form>
 
                    <!-- Success panel shown after registration -->
                    <div id="successPanel" class="alert alert-success mt-4 d-none">
                        <h6><i class="bi bi-check-circle"></i> Patient Registered Successfully!</h6>
                        <p class="mb-1">
                            <strong>Patient Number:</strong>
                            <span id="newPatientNo" class="fs-5 fw-bold text-primary"></span>
                        </p>
                        <p class="mb-0">
                            <strong>Name:</strong> <span id="newPatientName"></span>
                        </p>
                        <hr>
                        <p class="mb-0 small">Please give this number to the patient and direct them to the Triage Nurse.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 
<script>
document.getElementById('regForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving...';
 
    try {
        const data = await postJSON('/triage/api/register_patient.php', new FormData(this));
        if (data.success) {
            document.getElementById('newPatientNo').textContent   = data.patient_no;
            document.getElementById('newPatientName').textContent = data.full_name;
            document.getElementById('successPanel').classList.remove('d-none');
            this.reset();
            showToast('Patient registered: ' + data.patient_no, 'success');
        } else {
            showToast('Error: ' + (data.error || 'Unknown'), 'danger');
        }
    } catch(err) {
        showToast('Network error. Please try again.', 'danger');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-save"></i> Register Patient';
    }
});
</script>
<?php require_once '../../includes/footer.php'; ?>

