<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('login/');
}

// Check admin permissions
if (!is_admin()) {
    show_error('You do not have access permission');
    redirect('employee/dashboard.php');
}

$conn = connect_db();

// Number of employees
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM employees");
$stmt->execute();
$employees_count = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Number of active employees
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM employees WHERE status = 'active'");
$stmt->execute();
$active_employees = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Today's attendance
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM attendance WHERE date = CURDATE()");
$stmt->execute();
$today_attendance = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Pending leaves
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM leaves WHERE status = 'pending'");
$stmt->execute();
$pending_leaves = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Last 5 attendance records
$stmt = $conn->prepare("
    SELECT a.*, e.name, e.job_id
    FROM attendance a
    JOIN employees e ON a.employee_id = e.id
    ORDER BY a.created_at DESC
    LIMIT 5
");
$stmt->execute();
$recent_attendance = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Last 5 leave requests
$stmt = $conn->prepare("
    SELECT l.*, e.name, e.job_id
    FROM leaves l
    JOIN employees e ON l.employee_id = e.id
    ORDER BY l.created_at DESC
    LIMIT 5
");
$stmt->execute();
$recent_leaves = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

close_db($conn);

$page_title = "Dashboard - Administrator";
include '../includes/header.php';
?>

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Total Employees</h6>
                <h2><?= $employees_count ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Active Employees</h6>
                <h2><?= $active_employees ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Today's Attendance</h6>
                <h2><?= $today_attendance ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Pending Leaves</h6>
                <h2><?= $pending_leaves ?></h2>
            </div>
        </div>
    </div>

</div>

<div class="row g-4">

    <!-- Last attendance -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">Last Attendance Records</div>
            <div class="card-body">
                <?php if (empty($recent_attendance)): ?>
                    <p class="text-center text-muted">No records</p>
                <?php else: ?>
                <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_attendance as $row): ?>
                        <tr>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['job_id'] ?></td>
                            <td><?= $row['check_in_time'] ?></td>
                            <td><?= $row['check_out_time'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Last leaves -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
           <div class="card-header">Last Leave Requests</div>
            <div class="card-body">
                <?php if (empty($recent_leaves)): ?>
                    <p class="text-center text-muted">No leave requests</p>
                <?php else: ?>
                <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Type</th>
                            <th>From - To</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_leaves as $leave): ?>
                        <tr>
                            <td><?= $leave['name'] ?></td>
                            <td><?= $leave['leave_type'] ?></td>
                            <td><?= $leave['start_date'] ?> - <?= $leave['end_date'] ?></td>
                            <td><?= $leave['status'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>