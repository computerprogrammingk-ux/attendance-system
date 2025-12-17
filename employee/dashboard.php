<?php

require_once '../includes/functions.php';

if (!is_logged_in()) {
    header("Location: /attendance_system/login.php");
    exit;
}

// Verify it's an employee, not a manager
if (is_admin() || is_role('manager')) {
    redirect('../admin/dashboard.php');
}

// Get user data
$user = current_user();

// Protection when user data read fails
if (!$user) {
    show_error("Error reading user data.");
    redirect('../login/');
}

// Connect to database
$conn = connect_db();

$user_id = $user['id'];

//
// 1. This month's attendance count
//
$stmt = $conn->prepare("
    SELECT COUNT(*) AS count 
    FROM attendance
    WHERE employee_id = ?
    AND MONTH(date) = MONTH(CURDATE())
    AND YEAR(date) = YEAR(CURDATE())
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$attendance_count = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

//
// 2. Submitted leave count
//
$stmt = $conn->prepare("SELECT COUNT(*) AS count FROM leaves WHERE employee_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$leaves_count = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

//
// 3. Last 5 attendance records
//
$stmt = $conn->prepare("
    SELECT date, check_in_time, check_out_time, status
    FROM attendance
    WHERE employee_id = ?
    ORDER BY date DESC
    LIMIT 5
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recent_attendance = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

close_db($conn);

$page_title = 'Dashboard - Employee';
include '../includes/header.php';
?>


<div class="row g-4 mb-4">

    <!-- This month's attendance -->
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>This Month's Attendance</h6>
                <h2><?= $attendance_count ?></h2>
            </div>
        </div>
    </div>

    <!-- Submitted leaves -->
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Submitted Leaves</h6>
                <h2><?= $leaves_count ?></h2>
            </div>
        </div>
    </div>

    <!-- Current time -->
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Current Time</h6>
                <h2 id="currentTime"></h2>
            </div>
        </div>
    </div>

    <!-- Employee ID -->
    <div class="col-md-6 col-xl-3">
        <div class="card stat-card">
            <div class="card-body text-center">
                <h6>Employee ID</h6>
                <h2><?= htmlspecialchars($user['job_id']) ?></h2>
            </div>
        </div>
    </div>

</div>


<div class="row g-4">

    <!-- Last attendance records -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
<div class="card-header">Last Attendance Records</div>
            <div class="card-body">

                <?php if (empty($recent_attendance)): ?>
                    <p class="text-center text-muted">No attendance records yet.</p>
                <?php else: ?>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php foreach ($recent_attendance as $rec): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($rec['date']) ?></td>
                                        <td><?= $rec['check_in_time'] ?: '-' ?></td>
                                        <td><?= $rec['check_out_time'] ?: '-' ?></td>
                                        <td>
                                            <span class="badge bg-<?=
                                                $rec['status'] === 'present' ? 'success' :
                                                ($rec['status'] === 'late' ? 'warning' : 'secondary')
                                            ?>">
                                                <?= $rec['status'] ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            </tbody>
                        </table>
                    </div>

                <?php endif; ?>

            </div>
        </div>
    </div>


    <!-- Employee information -->
    <div class="col-lg-6">
        <div class="card shadow-sm">
        <div class="card shadow-sm">
<div class="card-header">Employee Information</div>
            <div class="card-body text-center">

                <!-- Employee picture -->
                <?php if (!empty($user['profile_picture'])): ?>
                    <img src="<?= PROFILE_PICTURE_URL . htmlspecialchars($user['profile_picture']) ?>"
                         class="rounded-circle mb-3"
                         height="120" width="120"
                         style="object-fit: cover;">
                <?php else: ?>
                    <i class="bi bi-person-circle" style="font-size: 5rem;"></i>
                <?php endif; ?>

                <h5><?= htmlspecialchars($user['name']) ?></h5>
                <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>

                <div class="list-group">
                    <div class="list-group-item">Department: <?= $user['department_id'] ?></div>
                    <div class="list-group-item">Phone: <?= $user['phone'] ?: '-' ?></div>
                    <div class="list-group-item">Created at: <?= $user['created_at'] ?></div>
                    <div class="list-group-item">Status:
                        <span class="badge bg-success"><?= $user['status'] ?></span>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>


<script>
function updateTime() {
    document.getElementById('currentTime')
        .textContent = new Date().toLocaleTimeString('en-US');
}
updateTime();
setInterval(updateTime, 1000);
</script>

<?php include '../includes/footer.php'; ?>