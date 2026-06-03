<?php
// index.php — Login Page
require_once 'config/config.php';
 
// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}
 
$error = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
 
    if ($username && $password) {
        $pdo  = getDB();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND is_active = 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
 
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            header('Location: dashboard.php'); exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter both username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Musana Triage System — Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/triage/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                    <svg width="48" height="48" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-2">
                        <circle cx="32" cy="30" r="12" fill="#FFC107" stroke="#FFD54F" stroke-width="3"/>
                        <g stroke="#FFD54F" stroke-width="4" stroke-linecap="round">
                            <line x1="32" y1="4" x2="32" y2="16"/>
                            <line x1="32" y1="44" x2="32" y2="56"/>
                            <line x1="4" y1="30" x2="16" y2="30"/>
                            <line x1="48" y1="30" x2="60" y2="30"/>
                            <line x1="14" y1="14" x2="22" y2="22"/>
                            <line x1="50" y1="14" x2="42" y2="22"/>
                            <line x1="14" y1="46" x2="22" y2="38"/>
                            <line x1="50" y1="46" x2="42" y2="38"/>
                        </g>
                        <path d="M22 30C22 23.9249 26.9249 19 33 19C39.0751 19 44 23.9249 44 30C44 36.0751 39.0751 41 33 41C26.9249 41 22 36.0751 22 30Z" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                    </svg>
                    <h4 class="mt-2 mb-0">Musana Triage System</h4>
                    <small>Musana Community Health Center</small>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'session_expired'): ?>
                        <div class="alert alert-warning">Session expired. Please log in again.</div>
                    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'logged_out'): ?>
                        <div class="alert alert-success">You have been logged out successfully.</div>
                    <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'account_created'): ?>
                        <div class="alert alert-success">Account created successfully. Please log in.</div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token"
                               value="<?= $_SESSION['csrf'] = bin2hex(random_bytes(32)) ?>">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" class="form-control"
                                       placeholder="Enter username" required autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input id="loginPassword" type="password" name="password" class="form-control"
                                       placeholder="Enter password" required>
                                <button id="toggleLoginPassword" type="button" class="btn btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </button>
                    </form>
                </div>
                <script>
                    const loginPasswordField = document.getElementById('loginPassword');
                    const loginToggle = document.getElementById('toggleLoginPassword');
                    loginToggle?.addEventListener('click', function () {
                        if (!loginPasswordField) return;
                        const visible = loginPasswordField.type === 'text';
                        loginPasswordField.type = visible ? 'password' : 'text';
                        this.innerHTML = visible ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
                    });
                </script>
                <div class="card-footer text-center text-muted small py-3">
                    Don&rsquo;t have an account? <a href="signup.php" class="text-decoration-none">Sign up</a>.
                    <br>
                    &copy; 2026 Musana Triage System. All rights reserved.
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

