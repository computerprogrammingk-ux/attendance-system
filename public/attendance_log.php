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

$user_role = $_SESSION['role'];
$employee_id = $_SESSION['id'];
$attendance_records = [];

// Handle search and filtering
$filter_employee_id = $user_role === 'employee' ? $employee_id : (isset($_GET['employee_id']) ? sanitize_input($_GET['employee_id']) : '');
$filter_date = isset($_GET['date']) ? sanitize_input($_GET['date']) : '';

// Build the query
$sql = "SELECT a.*, e.name AS employee_name, e.employee_number
        FROM attendance a
        JOIN employees e ON a.employee_id = e.id
        WHERE 1=1";

$params = [];
$types = "";

// Filter by employee (if not a regular employee)
if ($user_role !== 'employee' && !empty($filter_employee_id)) {
    $sql .= " AND a.employee_id = ?";
    $types .= "i";
    $params[] = $filter_employee_id;
} elseif ($user_role === 'employee') {
    // Regular employee can only see their own records
    $sql .= " AND a.employee_id = ?";
    $types .= "i";
    $params[] = $employee_id;
}

// Filter by date
if (!empty($filter_date)) {
    $sql .= " AND a.attendance_date = ?";
    $types .= "s";
    $params[] = $filter_date;
}

$sql .= " ORDER BY a.attendance_date DESC, a.check_in_time DESC";

if ($stmt = mysqli_prepare($link, $sql)) {
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $attendance_records[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// Fetch list of employees for filtering (for manager and admin)
$employees = [];
if ($user_role !== 'employee') {
    $sql_employees = "SELECT id, name, employee_number FROM employees ORDER BY name ASC";
    $result_employees = mysqli_query($link, $sql_employees);
    while ($row = mysqli_fetch_assoc($result_employees)) {
        $employees[] = $row;
    }
}
?>

<h1 class="mb-4">Attendance Log</h1>

<!-- Filter and Search Form -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Log</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="attendance_log.php">
            <div class="row g-3 align-items-end">
                <?php if ($user_role !== 'employee'): ?>
                <div class="col-md-4">
                    <label for="employee_id" class="form-label">Employee</label>
                    <select name="employee_id" id="employee_id" class="form-select">
                        <option value="">All Employees</option>
                        <?php foreach ($employees as $emp): ?>
                            <option value="<?php echo $emp['id']; ?>" <?php echo ($filter_employee_id == $emp['id']) ? 'selected' : ''; ?>>
                                <?php echo $emp['name'] . ' (' . $emp['employee_number'] . ')'; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-4">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" name="date" id="date" class="form-control" value="<?php echo $filter_date; ?>">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Search & Filter
                    </button>
                    <a href="attendance_log.php" class="btn btn-secondary">
                        <i class="fas fa-redo me-1"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Attendance Log Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Log Results</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <?php if ($user_role !== 'employee'): ?>
                            <th>Employee</th>
                            <th>Employee Number</th>
                        <?php endif; ?>
                        <th>Date</th>
                        <th>Check-in Time</th>
                        <th>Check-out Time</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($attendance_records)): ?>
                        <tr>
                            <td colspan="<?php echo $user_role !== 'employee' ? 6 : 4; ?>" class="text-center">No matching attendance records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($attendance_records as $record): ?>
                            <tr>
                                <?php if ($user_role !== 'employee'): ?>
                                    <td><?php echo htmlspecialchars($record['employee_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['employee_number']); ?></td>
                                <?php endif; ?>
                                <td><?php echo date('Y-m-d', strtotime($record['attendance_date'])); ?></td>
                                <td><?php echo $record['check_in_time'] ? date('h:i A', strtotime($record['check_in_time'])) : 'Not Recorded'; ?></td>
                                <td><?php echo $record['check_out_time'] ? date('h:i A', strtotime($record['check_out_time'])) : 'Not Recorded'; ?></td>
                                <td><?php echo htmlspecialchars($record['notes'] ?? '-'); ?></td>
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
