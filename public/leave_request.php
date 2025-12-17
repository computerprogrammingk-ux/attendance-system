<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Include header
include 'includes/header.php';

$employee_id = $_SESSION['id'];
$leave_requests = [];
$alert_message = '';
$alert_type = '';

// Process new leave request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_request'])) {
    $leave_type = sanitize_input($_POST['leave_type']);
    $start_date = sanitize_input($_POST['start_date']);
    $end_date = sanitize_input($_POST['end_date']);
    $reason = sanitize_input($_POST['reason']);

    // Validate dates
    if (strtotime($start_date) > strtotime($end_date)) {
        $alert_message = 'Start date must be before or equal to end date.';
        $alert_type = 'danger';
    } else {
        // Insert request into database
        $sql = "INSERT INTO leaves (employee_id, leave_type, start_date, end_date, reason, status) VALUES (?, ?, ?, ?, ?, 'pending')";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "issss", $employee_id, $leave_type, $start_date, $end_date, $reason);
            if (mysqli_stmt_execute($stmt)) {
                $alert_message = 'Leave request submitted successfully. Waiting for approval.';
                $alert_type = 'success';
            } else {
                $alert_message = 'An error occurred while submitting the request: ' . mysqli_error($link);
                $alert_type = 'danger';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Fetch employee's leave requests
$sql = "SELECT * FROM leaves WHERE employee_id = ? ORDER BY created_at DESC";
if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $employee_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $leave_requests[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// Display alert message
if (!empty($alert_message)) {
    display_alert($alert_message, $alert_type);
}
?>

<h1 class="mb-4">Leave Request</h1>

<!-- New Leave Request Form -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Submit New Leave Request</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="leave_request.php">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="leave_type" class="form-label">Leave Type</label>
                    <select name="leave_type" id="leave_type" class="form-select" required>
                        <option value="">Select Leave Type</option>
                        <option value="annual">Annual</option>
                        <option value="sick">Sick</option>
                        <option value="emergency">Emergency</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
                <div class="col-12">
                    <label for="reason" class="form-label">Reason</label>
                    <textarea name="reason" id="reason" class="form-control" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" name="submit_request" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-1"></i> Submit Request
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Previous Leave Requests Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Previous Leave Requests</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Manager Notes</th>
                        <th>Request Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($leave_requests)): ?>
                        <tr>
                            <td colspan="7" class="text-center">You have not submitted any leave requests yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($leave_requests as $request): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['leave_type']); ?></td>
                                <td><?php echo $request['start_date']; ?></td>
                                <td><?php echo $request['end_date']; ?></td>
                                <td><?php echo htmlspecialchars(substr($request['reason'], 0, 50)) . (strlen($request['reason']) > 50 ? '...' : ''); ?></td>
                                <td>
                                    <?php
                                    $status_class = '';
                                    switch ($request['status']) {
                                        case 'approved':
                                            $status_class = 'badge bg-success';
                                            break;
                                        case 'rejected':
                                            $status_class = 'badge bg-danger';
                                            break;
                                        case 'pending':
                                        default:
                                            $status_class = 'badge bg-warning text-dark';
                                            break;
                                    }
                                    echo '<span class="' . $status_class . '">' . htmlspecialchars($request['status']) . '</span>';
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($request['manager_notes'] ?? '-'); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($request['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Close database connection
mysqli_close($link);

// Include footer
include 'includes/footer.php';
?>