<?php
require_once '../includes/functions.php';

// Page protection
if (!is_logged_in() || !is_admin()) {
    redirect('../login/');
}

$conn = connect_db();

// Fetch absences (didn't check in)
$sql = "
    SELECT e.name, e.job_id, a.date
    FROM employees e
    LEFT JOIN attendance a 
        ON e.id = a.employee_id 
        AND a.date = CURDATE()
    WHERE a.id IS NULL
    AND e.status = 'active'
";

$absences = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

$page_title = 'Absence Report';
include '../includes/header.php';
?>

<div class="container mt-4">

    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white">
            Daily Absence Report
        </div>

        <div class="card-body">

            <?php if (empty($absences)): ?>
                <p class="text-center text-success">No absences today 🎉</p>
            <?php else: ?>

                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($absences as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= htmlspecialchars($row['job_id']) ?></td>
                                <td><?= date('Y-m-d') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>

        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>