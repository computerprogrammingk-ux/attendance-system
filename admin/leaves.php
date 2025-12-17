<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('../login/');
}

// Check admin permissions
if (!is_admin()) {
    show_error('You do not have access permissions');
    redirect('../employee/dashboard.php');
}

$conn = connect_db();

// =====================================================================
// Approve leave
// =====================================================================
if (isset($_GET['approve'])) {
    $leave_id = intval($_GET['approve']);

    $stmt = $conn->prepare("
        UPDATE leaves 
        SET status = 'approved', approved_by = ?, approval_date = NOW() 
        WHERE id = ?
    ");
    $stmt->bind_param("ii", $_SESSION['user_id'], $leave_id);
    $stmt->execute();
    $stmt->close();

    show_success("Leave approved successfully");
    redirect('leaves.php');
}

// =====================================================================
// Reject leave
// =====================================================================
if (isset($_GET['reject'])) {
    $leave_id = intval($_GET['reject']);

    $stmt = $conn->prepare("
        UPDATE leaves 
        SET status = 'rejected', approved_by = ?, approval_date = NOW() 
        WHERE id = ?
    ");
    $stmt->bind_param("ii", $_SESSION['user_id'], $leave_id);
    $stmt->execute();
    $stmt->close();

    show_success("Leave rejected");
    redirect('leaves.php');
}

// =====================================================================
// Get all leaves (correct column names)
// =====================================================================
$stmt = $conn->prepare("
    SELECT l.*, e.name AS employee_name, e.job_id
    FROM leaves l
    JOIN employees e ON l.employee_id = e.id
    ORDER BY l.id DESC
");
$stmt->execute();
$leaves = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

close_db($conn);

$page_title = "Manage Leave Requests";
include '../includes/header.php';
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-calendar2-check"></i> Manage Leave Requests</h3>

    <?php display_messages(); ?>

    <div class="card shadow-sm">
      <div class="card-header">
            <h5 class="mb-0">All Leave Requests</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($leaves as $leave): ?>
                        <tr>
                            <td><?= $leave['id'] ?></td>
                            <td><?= htmlspecialchars($leave['employee_name']) ?></td>
                            <td><?= htmlspecialchars($leave['job_id']) ?></td>
                            <td><?= htmlspecialchars($leave['start_date']) ?></td>
                            <td><?= htmlspecialchars($leave['end_date']) ?></td>
                            <td><?= htmlspecialchars($leave['reason']) ?></td>

                            <td>
                                <span class="badge bg-<?= 
                                    $leave['status'] == 'approved' ? 'success' :
                                    ($leave['status'] == 'rejected' ? 'danger' : 'warning') ?>">
                                    <?= 
                                        $leave['status'] == 'pending' ? 'Pending' :
                                        ($leave['status'] == 'approved' ? 'Approved' : 'Rejected')
                                    ?>
                                </span>
                            </td>

                            <td>
                                <?php if ($leave['status'] == 'pending'): ?>

                                    <a href="leaves.php?approve=<?= $leave['id'] ?>" 
                                       class="btn btn-success btn-sm">Approve ✓</a>

                                    <a href="leaves.php?reject=<?= $leave['id'] ?>" 
                                       class="btn btn-danger btn-sm">Reject ✗</a>

                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>