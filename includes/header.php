<?php

require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Attendance and Departure System' ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?= BASE_URL ?>assets/images/favicon.ico" type="image/x-icon">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>">
                <i class="bi bi-clipboard-check me-2"></i>
                Attendance System
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <?php if (is_logged_in( )): ?>

                        <?php if (is_admin()): ?>
                            <!-- Admin Links -->
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>admin/dashboard.php">
                                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>admin/employees.php">
                                    <i class="bi bi-people me-1"></i>Employees
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>admin/attendance.php">
                                    <i class="bi bi-calendar-check me-1"></i>Attendance Log
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>admin/reports.php">
                                    <i class="bi bi-bar-chart me-1"></i>
                                    Reports
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>admin/leaves.php">
                                    <i class="bi bi-calendar2-plus me-1"></i>Leave Requests
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>admin/departments.php">
                                    <i class="bi bi-building me-1"></i>Departments
                                </a>
                            </li>

                        <?php else: ?>

                            <!-- Employee Links -->
                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>employee/dashboard.php">
                                    <i class="bi bi-speedometer2 me-1 "></i>Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>employee/attendance.php">
                                    <i class="bi bi-calendar-check me-1"></i>Attendance
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="<?= BASE_URL ?>employee/leaves.php">
                                    <i class="bi bi-calendar2-plus me-1"></i>Leave Requests
                                </a>
                            </li>

                        <?php endif; ?>

                        <!-- User Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>
                                <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end">
                               <a class="dropdown-item" href="<?= BASE_URL ?><?php echo is_admin() ? 'admin' : 'employee'; ?>/profile.php">
                                    <i class="bi bi-person me-2"></i>Profile
                               </a>

                                <li>
                                    <a class="dropdown-item" href="<?= BASE_URL ?>employee/settings.php">
                                        <i class="bi bi-gear me-2"></i>Settings
                                    </a>
                                </li>

                                <li><hr class="dropdown-divider"></li>

                                <li>
                                   <a class="dropdown-item text-danger" href="<?= BASE_URL ?>logout.php">
                                        <i class="bi bi-box-arrow-left me-2"></i>Logout
                                   </a>
                                </li>
                            </ul>
                        </li>

                    <?php else: ?>

                        <!-- Before Login -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>login/">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>

                        <!-- <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>login/register.php">
                                <i class="bi bi-person-plus me-1"></i>Register
                            </a>
                        </li> -->

                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mt-4">
