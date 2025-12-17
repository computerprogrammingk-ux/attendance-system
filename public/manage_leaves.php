<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

// Check if user is logged in and has manager or admin role
if (!is_logged_in() || (!is_role('admin') && !is_role('manager'))) {
    redirect('dashboard.php');
}

// Include header
include 'includes/header.php';

$alert_message = '';
$alert_type = '';

// Process approve/reject request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $leave_id = sanitize_input($_POST['leave_id']);
    $action = sanitize_input($_POST['action']); // 'approve' or 'reject'
    $manager_notes = sanitize_input($_POST['manager_notes'] ?? '');
    $new_status = ($action === 'approve') ? 'approved' : 'rejected';

    $sql = "UPDATE leaves SET status = ?, manager_notes = ? WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssi", $new_status, $manager_notes, $leave_id);
        if (mysqli_stmt_execute($stmt)) {
            $alert_message = 'Leave request status updated successfully.';
            $alert_type = 'success';
        } else {
            $alert_message = 'An error occurred while updating the request status.';
            $alert_type = 'danger';
        }
        mysqli_stmt_close($stmt);
    }
}

// Fetch all leave requests (or filter by role)
$leave_requests = [];
$sql = "SELECT l.*, e.name AS employee_name, e.employee_number, d.name AS department_name
        FROM leaves l
        JOIN employees e ON l.employee_id = e.id
        LEFT JOIN departments d ON e.department_id = d.id
        ORDER BY l.created_at DESC";

$result = mysqli_query($link, $sql);
while ($row = mysqli_fetch_assoc($result)) {
    $leave_requests[] = $row;
}

// Display alert message
if (!empty($alert_message)) {
    display_alert($alert_message, $alert_type);
}
?>

<h1 class="mb-4">Manage Leave Requests</h1>

<!-- Leave Requests Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">All Leave Requests</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Department</th>
                        <th>Type</th>
                        <th>Period</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Manager Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($leave_requests)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No leave requests currently.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($leave_requests as $request): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($request['employee_name']); ?> (<?php echo htmlspecialchars($request['employee_number']); ?>)</td>
                                <td><?php echo htmlspecialchars($request['department_name'] ?? 'Not specified'); ?></td>
                                <td><?php echo htmlspecialchars($request['leave_type']); ?></td>
                                <td><?php echo $request['start_date'] . ' to ' . $request['end_date']; ?></td>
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
                                <td>
                                    <?php if ($request['status'] === 'pending'): ?>
                                        <button type="button" class="btn btn-sm btn-success mb-1" data-bs-toggle="modal" data-bs-target="#actionModal" data-leave-id="<?php echo $request['id']; ?>" data-action="approve">Approve</button>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#actionModal" data-leave-id="<?php echo $request['id']; ?>" data-action="reject">Reject</button>
                                    <?php else: ?>
                                        <span class="text-muted">Processed</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for Action (Approve/Reject) -->
<div class="modal fade" id="actionModal" tabindex="-1" aria-labelledby="actionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="manage_leaves.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="actionModalLabel">Process Leave Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="leave_id" id="modal_leave_id">
                    <input type="hidden" name="action" id="modal_action">
                    <p id="modal_message"></p>
                    <div class="mb-3">
                        <label for="manager_notes" class="form-label">Manager Notes (Optional)</label>
                        <textarea class="form-control" id="manager_notes" name="manager_notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="modal_submit_btn">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var actionModal = document.getElementById('actionModal');
        actionModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var leaveId = button.getAttribute('data-leave-id');
            var action = button.getAttribute('data-action');

            var modalTitle = actionModal.querySelector('.modal-title');
            var modalMessage = actionModal.querySelector('#modal_message');
            var modalLeaveId = actionModal.querySelector('#modal_leave_id');
            var modalAction = actionModal.querySelector('#modal_action');
            var modalSubmitBtn = actionModal.querySelector('#modal_submit_btn');

            modalLeaveId.value = leaveId;
            modalAction.value = action;

            if (action === 'approve') {
                modalTitle.textContent = 'Approve Leave Request';
                modalMessage.textContent = 'Are you sure you want to approve this leave request?';
                modalSubmitBtn.textContent = 'Approve';
                modalSubmitBtn.classList.remove('btn-danger');
                modalSubmitBtn.classList.add('btn-success');
            } else if (action === 'reject') {
                modalTitle.textContent = 'Reject Leave Request';
                modalMessage.textContent = 'Are you sure you want to reject this leave request?';
                modalSubmitBtn.textContent = 'Reject';
                modalSubmitBtn.classList.remove('btn-success');
                modalSubmitBtn.classList.add('btn-danger');
            }
        });
    });
</script>

<?php
// Close database connection
mysqli_close($link);

// Include footer
include 'includes/footer.php';
?>