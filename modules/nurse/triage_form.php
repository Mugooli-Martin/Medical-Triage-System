<?php
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('nurse','admin');
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
?>

<div class="container-fluid py-3">
  <h4 class="text-primary"><i class="bi bi-clipboard2-pulse"></i> Triage Assessment</h4>
  <div class="card shadow-sm">
    <div class="card-body">

      <!-- Patient Search -------------------------------------------->
      <div class="mb-3">
        <label class="form-label fw-bold">Patient Number</label>
        <div class="input-group">
          <input type="text" id="searchPN" class="form-control" placeholder="Type MUS-2026-...">
          <button class="btn btn-outline-secondary" onclick="searchPatient()">
            <i class="bi bi-search"></i> Search
          </button>
        </div>
        <div id="patientInfo" class="alert alert-info mt-2 d-none"></div>
      </div>

      <form id="triageForm">
        <input type="hidden" id="patient_id" name="patient_id">

        <!-- Vital Signs --------------------------------------------->
        <h6 class="text-muted border-bottom pb-1 mb-3">Vital Signs</h6>
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Temperature (°C)</label>
            <input type="number" step="0.1" name="temperature" class="form-control" min="30" max="45" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Pulse Rate (bpm)</label>
            <input type="number" name="pulse_rate" class="form-control" min="20" max="250" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Systolic BP (mmHg)</label>
            <input type="number" name="systolic_bp" class="form-control" min="50" max="300" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Diastolic BP (mmHg)</label>
            <input type="number" name="diastolic_bp" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Respiratory Rate (br/min)</label>
            <input type="number" name="respiratory_rate" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">SpO2 (%)</label>
            <input type="number" name="spo2" class="form-control" min="50" max="100" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">GCS Score (3-15)</label>
            <input type="number" name="gcs_score" class="form-control" min="3" max="15" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Pain Scale (0-10)</label>
            <input type="number" name="pain_scale" class="form-control" min="0" max="10" required>
          </div>
        </div>

        <!-- Symptoms ------------------------------------------------>
        <h6 class="text-muted border-bottom pb-1 mt-4 mb-3">Symptoms (tick all present)</h6>
        <div class="row g-2">
          <?php
          $symptoms = [
            'bleeding'=>'Active Bleeding','unconscious'=>'Unconscious',
            'convulsions'=>'Convulsions','difficulty_breathing'=>'Difficulty Breathing',
            'severe_vomiting'=>'Severe Vomiting','chest_pain'=>'Chest Pain',
            'high_fever'=>'High Fever','trauma_head'=>'Head Trauma',
            'pregnancy_complication'=>'Pregnancy Complication',
          ];
          foreach ($symptoms as $name => $label): ?>
          <div class="col-6 col-md-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="<?= $name ?>" id="<?= $name ?>">
              <label class="form-check-label" for="<?= $name ?>"><?= $label ?></label>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Notes --------------------------------------------------->
        <div class="mt-3">
          <label class="form-label">Nurse Notes</label>
          <textarea name="nurse_notes" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-primary mt-3 px-4">
          <i class="bi bi-cpu"></i> Run AI Triage Assessment
        </button>
      </form>

      <!-- AI Result Card (shown after submit) ----------------------->
      <div id="triageResult" class="mt-4 d-none">
        <div class="card" id="resultCard">
          <div class="card-body text-center">
            <h3 id="levelBadge"></h3>
            <p><strong>AI Risk Score:</strong> <span id="riskScore"></span>/100</p>
            <p><strong>Decision Basis:</strong> <span id="decisionBasis"></span></p>
            <p><strong>Queue Token:</strong> <span id="tokenNum" class="fs-4 fw-bold"></span></p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script src="/triage/assets/js/triage.js"></script>
<?php require_once '../../includes/footer.php'; ?>

