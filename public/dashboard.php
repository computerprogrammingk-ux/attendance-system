<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

// Include header
include 'includes/header.php';

// Dashboard variables
$total_employees = 0;
$pending_leaves = 0;
$my_leaves_count = 0;
$my_attendance_today = null;

// 1. Total number of employees (for Manager and Admin)
if (is_role('admin') || is_role('manager')) {
    $sql = "SELECT COUNT(id) FROM employees";
    if ($result = mysqli_query($link, $sql)) {
        $row = mysqli_fetch_array($result);
        $total_employees = $row[0];
    }
}

// 2. Number of pending leave requests (for Manager and Admin)
if (is_role('admin') || is_role('manager')) {
    $sql = "SELECT COUNT(id) FROM leaves WHERE status = 'pending'";
    if ($result = mysqli_query($link, $sql)) {
        $row = mysqli_fetch_array($result);
        $pending_leaves = $row[0];
    }
}

// 3. Number of my pending leaves (for Employee)
if (is_role('employee')) {
    $sql = "SELECT COUNT(id) FROM leaves WHERE employee_id = ? AND status = 'pending'";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $_SESSION['id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $my_leaves_count);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
    }
}

// 4. Today's attendance status
$today = date("Y-m-d");
$sql = "SELECT check_in_time, check_out_time FROM attendance WHERE employee_id = ? AND attendance_date = ?";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "is", $_SESSION['id'], $today);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    if (mysqli_stmt_num_rows($stmt) == 1) {
        mysqli_stmt_bind_result($stmt, $check_in, $check_out);
        mysqli_stmt_fetch($stmt);
        $my_attendance_today = ['check_in' => $check_in, 'check_out' => $check_out];
    }
    mysqli_stmt_close($stmt);
}

// Process attendance check-in/check-out
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];
    $employee_id = $_SESSION['id'];
    $current_time = date("H:i:s");

    if ($action === 'check_in') {
        // Check in
        $sql = "INSERT INTO attendance (employee_id, attendance_date, check_in_time) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "iss", $employee_id, $today, $current_time);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['alert'] = ['message' => 'Check-in recorded successfully at: ' . $current_time, 'type' => 'success'];
            } else {
                $_SESSION['alert'] = ['message' => 'Error: Could not record check-in. You may have already checked in today.', 'type' => 'danger'];
            }
            mysqli_stmt_close($stmt);
        }
    } elseif ($action === 'check_out' && $my_attendance_today && !$my_attendance_today['check_out']) {
        // Check out
        $sql = "UPDATE attendance SET check_out_time = ? WHERE employee_id = ? AND attendance_date = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sis", $current_time, $employee_id, $today);
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['alert'] = ['message' => 'Check-out recorded successfully at: ' . $current_time, 'type' => 'success'];
            } else {
                $_SESSION['alert'] = ['message' => 'Error: Could not record check-out.', 'type' => 'danger'];
            }
            mysqli_stmt_close($stmt);
        }
    }
    redirect('dashboard.php');
}

// Display alert messages
if (isset($_SESSION['alert'])) {
    display_alert($_SESSION['alert']['message'], $_SESSION['alert']['type']);
    unset($_SESSION['alert']);
}
?>

<h1 class="mb-4">Dashboard</h1>

<div class="row">
    <?php if (is_role('admin') || is_role('manager')): ?>
    <!-- Total Employees Card -->
    <div class="col-md-4 mb-4">
        <div class="card card-dashboard primary shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Employees</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_employees; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Leave Requests Card -->
    <div class="col-md-4 mb-4">
        <div class="card card-dashboard warning shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-hourglass-half fa-2x text-warning"></i>
                    </div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Leave Requests</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pending_leaves; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if (is_role('employee')): ?>
    <!-- My Pending Leaves Card -->
    <div class="col-md-4 mb-4">
        <div class="card card-dashboard info shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-plane fa-2x text-info"></i>
                    </div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">My Pending Leaves</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $my_leaves_count; ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Today's Attendance Status Card -->
    <div class="col-md-4 mb-4">
        <div class="card card-dashboard <?php echo $my_attendance_today ? ($my_attendance_today['check_out'] ? 'success' : 'danger') : 'secondary'; ?> shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-secondary"></i>
                    </div>
                    <div class="col">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Today's Attendance Status</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            <?php
                            if ($my_attendance_today) {
                                echo "Check-in: " . date('h:i A', strtotime($my_attendance_today['check_in']));
                                if ($my_attendance_today['check_out']) {
                                    echo " - Check-out: " . date('h:i A', strtotime($my_attendance_today['check_out']));
                                } else {
                                    echo " - Not checked out";
                                }
                            } else {
                                echo "Not checked in";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Check-in/Check-out Section -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Attendance Check-in/Check-out</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="dashboard.php">
            <?php if (!$my_attendance_today): ?>
                <button type="submit" name="action" value="check_in" class="btn btn-success btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i> Check In Now
                </button>
            <?php elseif ($my_attendance_today && !$my_attendance_today['check_out']): ?>
                <button type="submit" name="action" value="check_out" class="btn btn-danger btn-lg">
                    <i class="fas fa-sign-out-alt me-2"></i> Check Out Now
                </button>
            <?php else: ?>
                <p class="text-success">You have already checked in and out for today.</p>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php
// Include footer
include 'includes/footer.php';
?>