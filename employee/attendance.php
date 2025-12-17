<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('../login/');
}

$user = current_user(); 
$employee_id = $user['id'];

$conn = connect_db();

// -------------------------
// Process attendance registration
// -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $today = date("Y-m-d");
    $now = date("H:i:s");

    // Check if attendance already registered for today
    $check = $conn->prepare("SELECT id, check_in_time, check_out_time FROM attendance WHERE employee_id = ? AND date = ?");
    $check->bind_param("is", $employee_id, $today);
    $check->execute();
    $attendance = $check->get_result()->fetch_assoc();

    // Check in
    if (isset($_POST['check_in'])) {

        if ($attendance) {
            show_error("You have already checked in today.");
        } else {
            $stmt = $conn->prepare("INSERT INTO attendance (employee_id, date, check_in_time, status) VALUES (?, ?, ?, 'present')");
            $stmt->bind_param("iss", $employee_id, $today, $now);
            $stmt->execute();
            show_success("Check-in recorded at: $now");
        }
    }

    // Check out
    if (isset($_POST['check_out'])) {

        if (!$attendance) {
            show_error("You must check in first.");
        } elseif ($attendance['check_out_time']) {
            show_error("Check-out already recorded.");
        } else {
            $stmt = $conn->prepare("UPDATE attendance SET check_out_time = ? WHERE id = ?");
            $stmt->bind_param("si", $now, $attendance['id']);
            $stmt->execute();
            show_success("Check-out recorded at: $now");
        }
    }

  redirect('attendance.php');

}

// Get last 10 days
$stmt = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? ORDER BY date DESC LIMIT 10");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

close_db($conn);

$page_title = "Attendance Management";
include '../includes/header.php';
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-calendar-check"></i> Attendance Management</h3>

    <?php display_messages(); ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0">Today's Registration</h5>
        </div>
        <div class="card-body text-center">

            <?php
            $today = date("Y-m-d");
            $conn = connect_db();
            $stmt = $conn->prepare("SELECT * FROM attendance WHERE employee_id = ? AND date = ?");
            $stmt->bind_param("is", $employee_id, $today);
            $stmt->execute();
            $today_attend = $stmt->get_result()->fetch_assoc();
            close_db($conn);
            ?>

            <?php if (!$today_attend): ?>
                
                <!-- Regular check-in button -->
                <form method="POST">
                    <button type="submit" name="check_in" class="btn btn-success btn-lg">
                        <i class="bi bi-box-arrow-in-right"></i> Check In Now
                    </button>
                </form>

                <!-- Face check-in button -->
                <a href="../face/attendance_face.php" class="btn btn-primary btn-lg mt-3">
                    <i class="bi bi-camera"></i> Check In with Face
                </a>

            <?php elseif ($today_attend && !$today_attend['check_out_time']): ?>

                <!-- Regular check-out button -->
                <form method="POST">
                    <button type="submit" name="check_out" class="btn btn-danger btn-lg">
                        <i class="bi bi-box-arrow-left"></i> Check Out Now
                    </button>
                </form>

                <!-- Face check-out button -->
                <a href="../face/attendance_face.php?action=checkout" class="btn btn-primary btn-lg mt-3">
                    <i class="bi bi-camera"></i> Check Out with Face
                </a>

            <?php else: ?>
                <div class="alert alert-info">
                    ✔ Your check-in and check-out are recorded for today.
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- Attendance records table -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Recent Attendance Records</h5>
        </div>
        <div class="card-body">

            <?php if (empty($records)): ?>
                <p class="text-center text-muted">No records found yet.</p>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-striped text-center">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check-in Time</th>
                                <th>Check-out Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $row): ?>
                            <tr>
                                <td><?= $row['date'] ?></td>
                                <td><?= $row['check_in_time'] ?></td>
                                <td><?= $row['check_out_time'] ?: '-' ?></td>
                                <td>
                                    <?php if ($row['check_out_time']): ?>
                                        <span class="badge bg-success">Complete</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Check-in Only</span>
                                    <?php endif; ?>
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

<?php include '../includes/footer.php'; ?>