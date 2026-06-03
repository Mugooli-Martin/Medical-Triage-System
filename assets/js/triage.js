// assets/js/triage.js

document.getElementById('triageForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const patientId = document.getElementById('patient_id').value;
    if (!patientId) { alert('Please search and select a patient first.'); return; }

    const btn = e.target.querySelector('button[type=submit]');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing AI...';

    const formData = new FormData(this);

    try {
        const res  = await fetch('/triage/api/submit_triage.php', {
            method: 'POST', body: formData
        });
        const data = await res.json();

        if (data.success) {
            showTriageResult(data);
        } else {
            alert('Error: ' + (data.error || 'Unknown error'));
        }
    } catch (err) {
        alert('Network error. Check server connection.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-cpu"></i> Run AI Triage Assessment';
    }
});

function showTriageResult(data) {
    const colours = {
        Emergency : { bg: '#dc3545', text: 'white', icon: '🔴' },
        Priority  : { bg: '#fd7e14', text: 'white', icon: '🟡' },
        Queue     : { bg: '#198754', text: 'white', icon: '🟢' },
    };
    const c = colours[data.priority_level];

    const card = document.getElementById('resultCard');
    card.style.backgroundColor = c.bg;
    card.style.color = c.text;

    document.getElementById('levelBadge').textContent =
        c.icon + '  ' + data.priority_level.toUpperCase();
    document.getElementById('riskScore').textContent   = data.fuzzy_score;
    document.getElementById('decisionBasis').textContent = data.decision_basis;
    document.getElementById('tokenNum').textContent    = data.token;

    document.getElementById('triageResult').classList.remove('d-none');
    document.getElementById('triageResult').scrollIntoView({ behavior: 'smooth' });
}

// Patient search
async function searchPatient() {
    const pn   = document.getElementById('searchPN').value.trim();
    const info = document.getElementById('patientInfo');
    if (!pn) return;

    const res  = await fetch('/triage/api/get_patient.php?pn=' + encodeURIComponent(pn));
    const data = await res.json();

    if (data.found) {
        document.getElementById('patient_id').value = data.patient_id;
        info.className = 'alert alert-info mt-2';
        info.textContent = `Patient: ${data.full_name} | DOB: ${data.date_of_birth} | ${data.gender}`;
    } else {
        info.className = 'alert alert-danger mt-2';
        info.textContent = 'Patient not found. Register first.';
    }
}



