<?php
// dashboard.php — Role-Based Dashboard Router
require_once 'config/config.php';
require_once 'includes/auth_check.php';
 
// Redirect each role to their primary module
switch ($_SESSION['role']) {
    case 'admin':
        header('Location: modules/admin/queue_dashboard.php'); break;
    case 'receptionist':
        header('Location: modules/receptionist/register_patient.php'); break;
    case 'nurse':
        header('Location: modules/nurse/triage_form.php'); break;
    case 'doctor':
        header('Location: modules/doctor/patient_view.php'); break;
    default:
        session_destroy();
        header('Location: index.php?msg=access_denied'); break;
}
exit;

