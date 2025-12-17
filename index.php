<?php
/**
 * Home Page
 * Electronic Attendance Management System
 */

require_once 'includes/functions.php';

// If user is already logged in, redirect them
if (is_logged_in()) {
    if (is_admin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('employee/dashboard.php');
    }
}

$page_title = 'Electronic Attendance Management System';
include 'includes/header.php';
?>

<div class="container-fluid px-0">
    <!-- Hero Section -->
    <section class="bg-navy py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold mb-3">Electronic Attendance Management System</h1>
                    <p class="lead mb-4">A complete system for managing employee attendance, tracking leaves, and generating reports</p>
                    <div class="d-flex gap-2">
                        <a href="login/" class="btn btn-light btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </a>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <i class="bi bi-clipboard-check" style="font-size: 10rem;"></i>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-5">Key Features</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-calendar-check" style="font-size: 3rem; color: #0d6efd;"></i>
                            </div>
                            <h5 class="card-title">Attendance Tracking</h5>
                            <p class="card-text">Automatic and quick check-in/check-out for employees</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-calendar2-plus" style="font-size: 3rem; color: #198754;"></i>
                            </div>
                            <h5 class="card-title">Leave Management</h5>
                            <p class="card-text">Submit and approve leave requests by administrators</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-graph-up" style="font-size: 3rem; color: #ffc107;"></i>
                            </div>
                            <h5 class="card-title">Reports & Statistics</h5>
                            <p class="card-text">Comprehensive reports on attendance, leaves, and statistics</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- How It Works Section -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">How It Works?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center mb-3">
                        <span class="badge bg-primary" style="font-size: 2rem;">1</span>
                    </div>
                    <h5 class="text-center mb-3">Login</h5>
                    <p class="text-center">Employee or administrator logs in to the system using email and password</p>
                </div>
                
                <div class="col-md-4">
                    <div class="text-center mb-3">
                        <span class="badge bg-success" style="font-size: 2rem;">2</span>
                    </div>
                    <h5 class="text-center mb-3">Check-in</h5>
                    <p class="text-center">Employee checks in upon arrival at work and checks out when leaving</p>
                </div>
                
                <div class="col-md-4">
                    <div class="text-center mb-3">
                        <span class="badge bg-info" style="font-size: 2rem;">3</span>
                    </div>
                    <h5 class="text-center mb-3">Data Tracking</h5>
                    <p class="text-center">Manager can track all attendance records, leaves, and generate reports</p>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>