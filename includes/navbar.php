<?php // includes/navbar.php ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="/triage/dashboard.php">
            <i class="bi bi-heart-pulse"></i> Musana Triage
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/admin/queue_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Queue Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/admin/manage_users.php">
                            <i class="bi bi-people"></i> Manage Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/admin/reports.php">
                            <i class="bi bi-bar-chart"></i> Reports
                        </a>
                    </li>
                <?php elseif ($_SESSION['role'] === 'receptionist'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/receptionist/register_patient.php">
                            <i class="bi bi-person-plus"></i> Register Patient
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/receptionist/search_patient.php">
                            <i class="bi bi-search"></i> Search Patient
                        </a>
                    </li>
                <?php elseif ($_SESSION['role'] === 'nurse'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/nurse/triage_form.php">
                            <i class="bi bi-clipboard2-pulse"></i> Triage Assessment
                        </a>
                    </li>
                <?php elseif ($_SESSION['role'] === 'doctor'): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/triage/modules/doctor/patient_view.php">
                            <i class="bi bi-person-lines-fill"></i> Patient Queue
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($_SESSION['full_name']) ?>
                        <span class="badge bg-light text-primary ms-1">
                            <?= ucfirst($_SESSION['role']) ?>
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item text-danger" href="/triage/logout.php">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
