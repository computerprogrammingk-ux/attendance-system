<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

// Check if user is logged in and has admin role
if (!is_logged_in() || !is_role('admin')) {
    redirect('dashboard.php');
}

// Include header
include 'includes/header.php';

$alert_message = '';
$alert_type = '';

// Process add/edit employee
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_employee'])) {
    $employee_id = sanitize_input($_POST['employee_id'] ?? null);
    $employee_number = sanitize_input($_POST['employee_number']);
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $password = sanitize_input($_POST['password'] ?? null);
    $department_id = sanitize_input($_POST['department_id']);
    $job_title = sanitize_input($_POST['job_title']);
    $role = sanitize_input($_POST['role']);

    if ($employee_id) {
        // Update employee
        $sql = "UPDATE employees SET employee_number=?, name=?, email=?, department_id=?, job_title=?, role=? WHERE id=?";
        $types = "sssisss";
        $params = [$employee_number, $name, $email, $department_id, $job_title, $role, $employee_id];

        if (!empty($password)) {
            $hashed_password = hash_password($password);
            $sql = "UPDATE employees SET employee_number=?, name=?, email=?, password=?, department_id=?, job_title=?, role=? WHERE id=?";
            $types = "ssssisss";
            $params = [$employee_number, $name, $email, $hashed_password, $department_id, $job_title, $role, $employee_id];
        }

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            if (mysqli_stmt_execute($stmt)) {
                $alert_message = 'Employee data updated successfully.';
                $alert_type = 'success';
            } else {
                $alert_message = 'Error updating employee data: ' . mysqli_error($link);
                $alert_type = 'danger';
            }
            mysqli_stmt_close($stmt);
        }
    } else {
        // Add new employee
        if (empty($password)) {
            $alert_message = 'Password is required for new employee.';
            $alert_type = 'danger';
        } else {
            $hashed_password = hash_password($password);
            $sql = "INSERT INTO employees (employee_number, name, email, password, department_id, job_title, role) VALUES (?, ?, ?, ?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($link, $sql)) {
                mysqli_stmt_bind_param($stmt, "ssssiss", $employee_number, $name, $email, $hashed_password, $department_id, $job_title, $role);
                if (mysqli_stmt_execute($stmt)) {
                    $alert_message = 'Employee added successfully.';
                    $alert_type = 'success';
                } else {
                    $alert_message = 'Error adding employee: ' . mysqli_error($link);
                    $alert_type = 'danger';
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Process delete employee
if (isset($_GET['delete_employee'])) {
    $id_to_delete = sanitize_input($_GET['delete_employee']);
    $sql = "DELETE FROM employees WHERE id = ?";
    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id_to_delete);
        if (mysqli_stmt_execute($stmt)) {
            $alert_message = 'Employee deleted successfully.';
            $alert_type = 'success';
        } else {
            $alert_message = 'Error deleting employee: ' . mysqli_error($link);
            $alert_type = 'danger';
        }
        mysqli_stmt_close($stmt);
    }
    redirect('admin_management.php');
}

// Fetch list of employees and departments
$employees = [];
$sql_employees = "SELECT e.*, d.name AS department_name FROM employees e LEFT JOIN departments d ON e.department_id = d.id ORDER BY e.name ASC";
$result_employees = mysqli_query($link, $sql_employees);
while ($row = mysqli_fetch_assoc($result_employees)) {
    $employees[] = $row;
}

$departments = [];
$sql_departments = "SELECT * FROM departments ORDER BY name ASC";
$result_departments = mysqli_query($link, $sql_departments);
while ($row = mysqli_fetch_assoc($result_departments)) {
    $departments[] = $row;
}

// Display alert message
if (!empty($alert_message)) {
    display_alert($alert_message, $alert_type);
}
?>

<h1 class="mb-4">System Management (Employees & Departments)</h1>

<!-- Employee Management Section -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Employee List</h6>
        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal" data-mode="add">
            <i class="fas fa-plus me-1"></i> Add New Employee
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Employee Number</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Job Title</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No employees registered.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($employees as $employee): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($employee['employee_number']); ?></td>
                                <td><?php echo htmlspecialchars($employee['name']); ?></td>
                                <td><?php echo htmlspecialchars($employee['email']); ?></td>
                                <td><?php echo htmlspecialchars($employee['department_name'] ?? 'Not specified'); ?></td>
                                <td><?php echo htmlspecialchars($employee['job_title'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($employee['role']); ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#employeeModal" data-mode="edit" data-employee='<?php echo json_encode($employee); ?>'>
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <a href="admin_management.php?delete_employee=<?php echo $employee['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete employee <?php echo htmlspecialchars($employee['name']); ?>?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal for adding/editing employee -->
<div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="admin_management.php">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeModalLabel">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="employee_id" id="employee_id">
                    <div class="mb-3">
                        <label for="employee_number" class="form-label">Employee Number</label>
                        <input type="text" name="employee_number" id="employee_number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password (leave blank if not changing)</label>
                        <input type="password" name="password" id="password" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="department_id" class="form-label">Department</label>
                        <select name="department_id" id="department_id" class="form-select" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?php echo $dept['id']; ?>"><?php echo htmlspecialchars($dept['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="job_title" class="form-label">Job Title</label>
                        <input type="text" name="job_title" id="job_title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="employee">Employee</option>
                            <option value="manager">Manager</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_employee" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var employeeModal = document.getElementById('employeeModal');
        employeeModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var mode = button.getAttribute('data-mode');

            var modalTitle = employeeModal.querySelector('.modal-title');
            var employeeIdInput = employeeModal.querySelector('#employee_id');
            var employeeNumberInput = employeeModal.querySelector('#employee_number');
            var nameInput = employeeModal.querySelector('#name');
            var emailInput = employeeModal.querySelector('#email');
            var passwordInput = employeeModal.querySelector('#password');
            var departmentIdSelect = employeeModal.querySelector('#department_id');
            var jobTitleInput = employeeModal.querySelector('#job_title');
            var roleSelect = employeeModal.querySelector('#role');

            if (mode === 'add') {
                modalTitle.textContent = 'Add New Employee';
                employeeIdInput.value = '';
                employeeNumberInput.value = '';
                nameInput.value = '';
                emailInput.value = '';
                passwordInput.value = '';
                departmentIdSelect.value = '';
                jobTitleInput.value = '';
                roleSelect.value = 'employee';
                passwordInput.setAttribute('required', 'required');
            } else if (mode === 'edit') {
                modalTitle.textContent = 'Edit Employee Data';
                var employeeData = JSON.parse(button.getAttribute('data-employee'));

                employeeIdInput.value = employeeData.id;
                employeeNumberInput.value = employeeData.employee_number;
                nameInput.value = employeeData.name;
                emailInput.value = employeeData.email;
                departmentIdSelect.value = employeeData.department_id;
                jobTitleInput.value = employeeData.job_title;
                roleSelect.value = employeeData.role;
                passwordInput.value = ''; // Clear password for security
                passwordInput.removeAttribute('required');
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