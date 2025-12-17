<?php
require_once '../includes/functions.php';

// Check if logged in
if (!is_logged_in()) {
    redirect('../login/');
}

$user = current_user();
$employee_id = $user['id'];

$conn = connect_db();

// ------------------------------------------------
// Process new leave request submission
// ------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_leave'])) {

    $start  = $_POST['start_date'] ?? '';
    $end    = $_POST['end_date'] ?? '';
    $reason = sanitize_input($_POST['reason'] ?? '');

    if (empty($start) || empty($end) || empty($reason)) {
        show_error("Please fill all fields.");
    } else {
        $stmt = $conn->prepare("
            INSERT INTO leaves (employee_id, start_date, end_date, reason, status)
            VALUES (?, ?, ?, ?, 'pending')
        ");
        $stmt->bind_param("isss", $employee_id, $start, $end, $reason);
        $stmt->execute();

        show_success("Leave request sent successfully");
    }

redirect('employee/leaves.php');

}

// ------------------------------------------------
// Fetch all employee's leave requests
// ------------------------------------------------
$stmt = $conn->prepare("SELECT * FROM leaves WHERE employee_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$leaves = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

close_db($conn);

$page_title = "Leave Requests";
include '../includes/header.php';
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-calendar2-plus"></i> Leave Requests</h3>

    <?php display_messages(); ?>

    <!-- New leave request form -->
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0">Submit Leave Request</h5>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Reason</label>
                    <textarea name="reason" class="form-control" rows="3" required></textarea>
                </div>

                <button type="submit" name="submit_leave" class="btn btn-success">
                    <i class="bi bi-send"></i> Submit Request
                </button>

            </form>

        </div>
    </div>

    <!-- Leave requests table -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Leave History</h5>
        </div>

        <div class="card-body">

            <?php if (empty($leaves)): ?>
                <p class="text-center text-muted">No leave records found.</p>

            <?php else: ?>

            <div class="table-responsive">
                <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leaves as $leave): ?>
                        <tr>
                            <td><?= $leave['id'] ?></td>
                            <td><?= $leave['start_date'] ?></td>
                            <td><?= $leave['end_date'] ?></td>
                            <td><?= htmlspecialchars($leave['reason']) ?></td>
                            <td>
                                <?php
                                    $status = $leave['status'];
                                    $color = $status == "approved" ? "success" :
                                             ($status == "rejected" ? "danger" : "warning");
                                ?>
                                <span class="badge bg-<?= $color ?>">
                                    <?= $status == "pending" ? "Pending" :
                                        ($status == "approved" ? "Approved" : "Rejected") ?>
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

<?php include '../includes/footer.php'; ?>