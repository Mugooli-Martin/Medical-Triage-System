<?php
// modules/admin/manage_users.php — Admin: create and list staff accounts
require_once '../../config/config.php';
require_once '../../includes/auth_check.php';
requireRole('admin');
require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
 
$pdo = getDB();
$error = '';
$success = '';
 
// Handle create user form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $uname = trim($_POST['username'] ?? '');
    $fname = trim($_POST['full_name'] ?? '');
    $role  = $_POST['role'] ?? '';
    $pass  = $_POST['password'] ?? '';
    $validRoles = ['admin','receptionist','nurse','doctor'];
 
    if (!$uname || !$fname || !in_array($role, $validRoles) || strlen($pass) < 6) {
        $error = 'All fields are required. Password must be at least 6 characters.';
    } else {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, username, password, role)
                 VALUES (:name, :uname, :hash, :role)"
            );
            $stmt->execute([':name'=>$fname,':uname'=>$uname,':hash'=>$hash,':role'=>$role]);
            $success = "Account created for {$fname} ({$role}).";
        } catch (\PDOException $e) {
            $error = 'Username already exists. Please choose a different username.';
        }
    }
}
 
// Handle toggle active
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_user'])) {
    $uid = (int)$_POST['user_id'];
    if ($uid !== (int)$_SESSION['user_id']) { // prevent self-deactivation
        $pdo->prepare("UPDATE users SET is_active = 1 - is_active WHERE user_id = ?")
            ->execute([$uid]);
    }
}
 
$users = $pdo->query("SELECT * FROM users ORDER BY role, full_name")->fetchAll();
?>
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index:9999"></div>
<div class="container-fluid py-4">
    <div class="row">
        <!-- Create User Panel -->
        <div class="col-md-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="bi bi-person-plus"></i> Create Staff Account</h6>
                </div>
                <div class="card-body">
                    <?php if ($error):   ?><div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success small"><?= htmlspecialchars($success) ?></div><?php endif; ?>
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="full_name" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold">Role</label>
                            <select name="role" class="form-select form-select-sm" required>
                                <option value="">-- Select --</option>
                                <option>admin</option>
                                <option>receptionist</option>
                                <option>nurse</option>
                                <option>doctor</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm"
                                   placeholder="Min 6 characters" required>
                        </div>
                        <button type="submit" name="create_user" class="btn btn-success btn-sm w-100">
                            <i class="bi bi-save"></i> Create Account
                        </button>
                    </form>
                </div>
            </div>
        </div>
 
        <!-- User List -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-people"></i> Staff Accounts (<?= count($users) ?>)</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['full_name']) ?></td>
                                <td><code><?= htmlspecialchars($u['username']) ?></code></td>
                                <td><span class="badge bg-secondary"><?= $u['role'] ?></span></td>
                                <td>
                                    <span class="badge bg-<?= $u['is_active'] ? 'success' : 'secondary' ?>">
                                        <?= $u['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                        <button type="submit" name="toggle_user"
                                                class="btn btn-xs btn-outline-<?= $u['is_active'] ? 'danger' : 'success' ?> btn-sm">
                                            <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>
                                    <?php else: ?>
                                        <span class="text-muted small">(you)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>

