<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('../login/');
}

// Check admin permissions
if (!is_admin()) {
    show_error('You do not have permission to access this page');
    redirect('../employee/dashboard.php');
}

$conn = connect_db();

// Fetch attendance records
$stmt = $conn->prepare("
    SELECT a.*, e.name AS employee_name, e.job_id
    FROM attendance a
    JOIN employees e ON a.employee_id = e.id
    ORDER BY a.date DESC, a.id DESC
");
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

close_db($conn);

$page_title = "Attendance Records";
include '../includes/header.php';
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-clock-history"></i> Attendance Records</h3>

    <div class="card shadow-sm">
       <div class="card-header">
            <h5 class="mb-0">All Attendance Records</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Date</th>
                            <th>Check-in Time</th>
                            <th>Check-out Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php foreach ($records as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['employee_name']) ?></td>
                            <td><?= htmlspecialchars($row['job_id']) ?></td>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <td><?= $row['check_in_time'] ?? '-' ?></td>
                            <td><?= $row['check_out_time'] ?? '-' ?></td>
                            <td>
                                <span class="badge bg-<?=
                                    $row['status'] == 'present' ? 'success' :
                                    ($row['status'] == 'late' ? 'warning' :
                                    ($row['status'] == 'half_day' ? 'info' : 'danger'))
                                ?>">
                                <?= 
                                    $row['status'] == 'present' ? 'Present' :
                                    ($row['status'] == 'absent' ? 'Absent' :
                                    ($row['status'] == 'late' ? 'Late' : 'Half Day'))
                                ?>
                                </span>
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