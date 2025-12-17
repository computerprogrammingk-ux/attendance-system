<?php
require_once '../includes/functions.php';

// Page protection
if (!is_logged_in() || !is_admin()) {
    redirect('../login/');
}

$conn = connect_db();

// Filters
$employee_id = $_GET['employee_id'] ?? '';
$from_date   = $_GET['from_date'] ?? '';
$to_date     = $_GET['to_date'] ?? '';

// Get employees
$employees = $conn->query("SELECT id, name FROM employees ORDER BY name ASC")
                  ->fetch_all(MYSQLI_ASSOC);

// Build query
$sql = "
    SELECT a.date, a.check_in_time, a.check_out_time, a.status,
           e.name, e.job_id
    FROM attendance a
    JOIN employees e ON e.id = a.employee_id
    WHERE 1=1
";

$params = [];
$types  = '';

if ($employee_id) {
    $sql .= " AND e.id = ?";
    $params[] = $employee_id;
    $types .= 'i';
}
if ($from_date) {
    $sql .= " AND a.date >= ?";
    $params[] = $from_date;
    $types .= 's';
}
if ($to_date) {
    $sql .= " AND a.date <= ?";
    $params[] = $to_date;
    $types .= 's';
}

$sql .= " ORDER BY a.date DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$page_title = 'Reports';
include '../includes/header.php';
?>

<div class="container mt-4">

    <!-- ===== Report Buttons ===== -->
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="export_excel.php?<?= $_SERVER['QUERY_STRING'] ?>" class="btn btn-success">
            📊 Export Excel
        </a>

       

        <a href="late_report.php" class="btn btn-warning">
            ⏰ Late Report
        </a>

        <a href="absence_report.php" class="btn btn-dark">
            ❌ Absence Report
        </a>

        <button onclick="window.print()" class="btn btn-secondary">
            🖨 Print
        </button>

        <a href="reports_dashboard.php" class="btn btn-primary">
            📈 Statistics Dashboard
        </a>
    </div>

    <!-- ===== Report Filter ===== -->
    <div class="card shadow-sm mb-4">
     <div class="card-header">
            Filter Reports
        </div>
        <div class="card-body">

            <form method="get" class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Employee</label>
                    <select name="employee_id" class="form-select">
                        <option value="">All Employees</option>
                        <?php foreach ($employees as $emp): ?>
                            <option value="<?= $emp['id'] ?>"
                                <?= $employee_id == $emp['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($emp['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control"
                           value="<?= htmlspecialchars($from_date) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control"
                           value="<?= htmlspecialchars($to_date) ?>">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-success w-100">
                        Show Report
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- ===== Report Results ===== -->
    <div class="card shadow-sm">
       <div class="card-header">
            Report Results
        </div>
        <div class="card-body">

            <?php if (empty($records)): ?>
                <p class="text-center text-muted">No results found.</p>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Employee ID</th>
                                <th>Date</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($records as $i => $row): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['job_id']) ?></td>
                                    <td><?= $row['date'] ?></td>
                                    <td><?= $row['check_in_time'] ?: '-' ?></td>
                                    <td><?= $row['check_out_time'] ?: '-' ?></td>
                                    <td>
                                        <span class="badge bg-success">
                                            <?= $row['status'] ?>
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