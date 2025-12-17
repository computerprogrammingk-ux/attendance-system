<?php
/**
 * Employee Management Page
 * Electronic Attendance Management System
 */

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

// Process employee deletion
if (isset($_GET['delete'])) {

    $employee_id = intval($_GET['delete']);
    $conn = connect_db();

    $stmt = $conn->prepare("SELECT name FROM employees WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $employee = $result->fetch_assoc();

        $delete_stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
        $delete_stmt->bind_param("i", $employee_id);

        if ($delete_stmt->execute()) {
            show_success('Employee ' . $employee['name'] . ' deleted successfully');
            log_action($_SESSION['user_id'], 'delete_employee', "Deleted employee: {$employee['name']}");
        } else {
            show_error('An error occurred while deleting the employee');
        }

        $delete_stmt->close();
    }

    $stmt->close();
    close_db($conn);

    // ✔ Correct path without admin/
    redirect('employees.php');
}

// Process status change (activate/deactivate)
if (isset($_GET['toggle_status'])) {

    $employee_id = intval($_GET['toggle_status']);
    $conn = connect_db();

    $stmt = $conn->prepare("SELECT status, name FROM employees WHERE id = ?");
    $stmt->bind_param("i", $employee_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $employee = $result->fetch_assoc();

        $new_status = ($employee['status'] === 'active') ? 'inactive' : 'active';

        $update_stmt = $conn->prepare("UPDATE employees SET status = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_status, $employee_id);

        if ($update_stmt->execute()) {
            show_success("Employee status changed to {$new_status}");
            log_action($_SESSION['user_id'], 'toggle_employee_status', "Changed employee status: {$employee['name']}");
        }

        $update_stmt->close();
    }

    $stmt->close();
    close_db($conn);

    // ✔ Correct path
    redirect('employees.php');
}

// Fetch employee list
$conn = connect_db();
$stmt = $conn->prepare("
    SELECT e.*, d.name AS department_name
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.id
    ORDER BY e.name ASC
");

$stmt->execute();
$employees = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
close_db($conn);

$page_title = 'Employee Management';
include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="mb-0">Employee Management</h2>
        <p class="text-muted">View and manage all employees in the system</p>
    </div>
    <div class="col-md-6 text-md-end">
        <a href="add_employee.php" class="btn btn-primary">
            <i class="bi bi-person-plus me-2"></i>Add New Employee
        </a>
    </div>
</div>

<?php display_messages(); ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-hover" id="employeesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Employee ID</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($employees as $index => $employee): ?>
                    <tr>

                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($employee['name']) ?></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($employee['job_id']) ?></span></td>
                        <td><?= htmlspecialchars($employee['email']) ?></td>
                        <td><?= htmlspecialchars($employee['department_name']) ?></td>

                        <td>
                            <span class="badge bg-<?= 
                                $employee['role'] === 'admin' ? 'danger' :
                                ($employee['role'] === 'manager' ? 'warning' : 'info') ?>">
                                <?= 
                                    $employee['role'] === 'admin' ? 'Admin' :
                                    ($employee['role'] === 'manager' ? 'Department Manager' : 'Employee') ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-<?= $employee['status'] === 'active' ? 'success' : 'secondary' ?>">
                                <?= $employee['status'] === 'active' ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>

                        <td>
                            <div class="btn-group">
                                
                                <!-- Edit -->
                                <a href="edit_employee.php?id=<?= $employee['id'] ?>" 
                                   class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <!-- Activate/Deactivate -->
                                <a href="employees.php?toggle_status=<?= $employee['id'] ?>"
                                   class="btn btn-sm btn-outline-<?= $employee['status'] === 'active' ? 'danger' : 'success' ?>"
                                   title="<?= $employee['status'] === 'active' ? 'Deactivate' : 'Activate' ?>">
                                    <i class="bi bi-toggle-<?= $employee['status'] === 'active' ? 'off' : 'on' ?>"></i>
                                </a>

                                <!-- Delete -->
                                <a href="employees.php?delete=<?= $employee['id'] ?>"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure you want to delete this employee?');"
                                   title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>

                            </div>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>