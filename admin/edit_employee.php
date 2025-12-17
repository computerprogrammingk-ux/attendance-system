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

// Check if employee ID exists
if (!isset($_GET['id'])) {
    show_error('No employee specified');
    redirect('employees.php');
}

$employee_id = intval($_GET['id']);

// Get employee data
$conn = connect_db();
$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    show_error('Employee not found');
    redirect('employees.php');
}

$employee = $result->fetch_assoc();
$stmt->close();

// When saving edits
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = sanitize_input($_POST['name']);
    $phone = sanitize_input($_POST['phone']);
    $department = intval($_POST['department_id']);
    $role = sanitize_input($_POST['role']);  // ENUM
    $status = sanitize_input($_POST['status']);

    if (empty($name) || $department === 0) {
        show_error("Please fill in required fields.");
    } else {

        $update_stmt = $conn->prepare("
            UPDATE employees 
            SET name = ?, phone = ?, department_id = ?, role = ?, status = ?
            WHERE id = ?
        ");
        $update_stmt->bind_param("ssissi", $name, $phone, $department, $role, $status, $employee_id);

  if ($update_stmt->execute()) {

    log_action($_SESSION['user_id'], 'edit_employee', "Edit employee data: {$name}");

    show_success("Employee data updated successfully");

    redirect('/attendance_system/admin/employees.php');
}

else {
            show_error("Error occurred while updating data");
        }

        $update_stmt->close();
    }
}

// Get departments
$departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC")
                   ->fetch_all(MYSQLI_ASSOC);

close_db($conn);

$page_title = "Edit Employee";
include '../includes/header.php';
?>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Edit Employee Data</h5>
        </div>

        <div class="card-body">

            <?php display_messages(); ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name"
                           value="<?= htmlspecialchars($employee['name']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" class="form-control" name="phone"
                           value="<?= htmlspecialchars($employee['phone']) ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select" required>
                        <option value="">Select department...</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?= $dept['id'] ?>"
                                <?= $dept['id'] == $employee['department_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($dept['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="employee" <?= $employee['role'] === 'employee' ? 'selected' : '' ?>>Employee</option>
                        <option value="manager"  <?= $employee['role'] === 'manager' ? 'selected' : '' ?>>Department Manager</option>
                        <option value="admin"    <?= $employee['role'] === 'admin' ? 'selected' : '' ?>>System Administrator</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $employee['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        <option value="on_leave" <?= $employee['status'] === 'on_leave' ? 'selected' : '' ?>>On Leave</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Save Changes</button>
                <a href="employees.php" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>