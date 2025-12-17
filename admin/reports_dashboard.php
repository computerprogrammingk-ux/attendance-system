<?php
require_once '../includes/functions.php';

// Page Protection
if (!is_logged_in() || !is_admin()) {
    redirect('../login/');
}

$page_title = 'Reports Dashboard';
include '../includes/header.php';
?>

<div class="container mt-4">

    <div class="row g-4">

        <!-- Attendance Report -->
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>📋 Attendance Report</h5>
                    <a href="attendance.php" class="btn btn-primary w-100 mt-2">
                        View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Absence Report -->
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>🚫 Absence Report</h5>
                    <a href="absence_report.php" class="btn btn-danger w-100 mt-2">
                        View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Late Report -->
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>⏰ Late Report</h5>
                    <a href="late_report.php" class="btn btn-warning w-100 mt-2">
                        View Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Export Excel -->
        <div class="col-md-6">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>📊 Export Excel</h5>
                    <a href="export_excel.php" class="btn btn-success w-100 mt-2">
                        Download Excel
                    </a>
                </div>
            </div>
        </div>

   
        </div>

        <!-- Print -->
        <div class="col-md-12">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5>🖨️ Print Reports</h5>
                    <button onclick="window.print()" class="btn btn-dark w-100 mt-2">
                        Direct Print
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>