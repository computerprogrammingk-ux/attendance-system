<?php
require_once '../includes/functions.php';

// Page protection
if (!is_logged_in() || !is_admin()) {
    redirect('../login/');
}

$conn = connect_db();

// Get late employees
$sql = "
    SELECT a.date, a.check_in_time, e.name, e.job_id
    FROM attendance a
    JOIN employees e ON e.id = a.employee_id
    WHERE a.status = 'late'
    ORDER BY a.date DESC
";

$records = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

$page_title = 'Late Report';
include '../includes/header.php';
?>

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            ⏰ Employee Late Report
        </div>

        <div class="card-body">

            <?php if (empty($records)): ?>
                <p class="text-center text-muted">No late records found.</p>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Employee ID</th>
                                <th>Date</th>
                                <th>Check-in Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $i => $row): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['job_id']) ?></td>
                                    <td><?= $row['date'] ?></td>
                                    <td class="text-danger fw-bold">
                                        <?= $row['check_in_time'] ?>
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