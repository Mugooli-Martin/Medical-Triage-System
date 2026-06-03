<?php
// signup.php — user self-registration before login
require_once 'config/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php'); exit;
}

$pdo = getDB(); // connect to the triage database for signup and later login
$error = '';
$success = '';

// Check if this is the first user registration
$userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$allowAdmin = $userCount === 0;
$validRoles = $allowAdmin
    ? ['admin', 'receptionist', 'nurse', 'doctor']
    : ['receptionist', 'nurse', 'doctor'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $role     = $_POST['role'] ?? '';

    if (!$fullname || !$username || !$password || !$confirm || !in_array($role, $validRoles, true)) {
        $error = 'All fields are required and a valid role must be selected.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO users (full_name, username, password, role, is_active) VALUES (:name, :username, :password, :role, 1)'
            );
            $stmt->execute([
                ':name'     => $fullname,
                ':username' => $username,
                ':password' => $hash,
                ':role'     => $role,
            ]);

            header('Location: index.php?msg=account_created');
            exit;
        } catch (PDOException $e) {
            $error = 'Unable to create account. The username may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Musana Triage System — Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/triage/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                    <i class="bi bi-person-plus"></i>
                    <h4 class="mt-2 mb-0">Create Staff Account</h4>
                    <small>Self-registration is enabled for triage staff.</small>
                </div>
                <div class="card-body p-4">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <?php if ($allowAdmin): ?>
                        <div class="alert alert-info small">
                            This is the first account in the system. You may register as <strong>admin</strong> or another role.
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter user name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">Choose role</option>
                                <?php foreach ($validRoles as $roleOption): ?>
                                    <option value="<?= htmlspecialchars($roleOption) ?>"><?= ucfirst($roleOption) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input id="signupPassword" type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                                <button id="toggleSignupPassword" type="button" class="btn btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input id="signupConfirmPassword" type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
                                <button id="toggleSignupConfirmPassword" type="button" class="btn btn-outline-secondary">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="bi bi-person-plus"></i> Register Account
                        </button>
                    </form>
                </div>
                <script>
                    const signupPasswordField = document.getElementById('signupPassword');
                    const signupConfirmField = document.getElementById('signupConfirmPassword');
                    const signupToggle = document.getElementById('toggleSignupPassword');
                    const signupConfirmToggle = document.getElementById('toggleSignupConfirmPassword');

                    signupToggle?.addEventListener('click', function () {
                        if (!signupPasswordField) return;
                        const visible = signupPasswordField.type === 'text';
                        signupPasswordField.type = visible ? 'password' : 'text';
                        this.innerHTML = visible ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
                    });

                    signupConfirmToggle?.addEventListener('click', function () {
                        if (!signupConfirmField) return;
                        const visible = signupConfirmField.type === 'text';
                        signupConfirmField.type = visible ? 'password' : 'text';
                        this.innerHTML = visible ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
                    });
                </script>
                <div class="card-footer text-center small text-muted">
                    Already have an account? <a href="index.php">Login here</a>.
                    <br>
                    &copy; 2026 Musana Triage System. All rights reserved.
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
