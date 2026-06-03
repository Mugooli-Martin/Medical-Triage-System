<?php
// includes/auth_check.php
// Include at TOP of every protected page/API
if (!isset($_SESSION['user_id'])) {
    if (str_contains($_SERVER['REQUEST_URI'], '/api/')) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    header('Location: /triage/index.php?msg=session_expired');
    exit;
}

// Role check helper
function requireRole(string ...$roles): void {
    if (!in_array($_SESSION['role'], $roles)) {
        header('Location: /triage/dashboard.php?msg=access_denied');
        exit;
    }
}



