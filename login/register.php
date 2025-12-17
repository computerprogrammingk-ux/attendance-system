<?php
/**
 * New Account Creation Page
 * Electronic Attendance Management System
 */

require_once '../includes/functions.php';

// If the user is already logged in
if (is_logged_in()) {
    redirect('../login/');
    exit;
}

// Clean function
function clean($value) {
    return htmlspecialchars(trim($value));
}

// Process the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $job_id        = clean($_POST['employee_id'] ?? ''); // Employee ID
    $email         = clean($_POST['email'] ?? '');
    $password      = $_POST['password'] ?? '';
    $confirm_pass  = $_POST['confirm_password'] ?? '';
    $name          = clean($_POST['full_name'] ?? '');
    $phone         = clean($_POST['phone'] ?? '');
    $department_id = intval($_POST['department_id'] ?? 0);

    // Validate data
    if (empty($job_id) || empty($email) || empty($password) || empty($name) || $department_id === 0) {
        show_error('Please fill in all required fields');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        show_error('Invalid email address');
    } elseif ($password !== $confirm_pass) {
        show_error('Passwords do not match');
    } elseif (strlen($password) < 6) {
        show_error('Password must be at least 6 characters long');
    } else {

        $conn = connect_db();

        // Check for existing email or employee ID
        $stmt = $conn->prepare("SELECT id FROM employees WHERE email = ? OR job_id = ?");
        $stmt->bind_param("ss", $email, $job_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            show_error('Email or Employee ID is already in use');
        } else {

            // Create the user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $role = "employee";  
            $hire_date = date("Y-m-d");

            $insert = $conn->prepare("
                INSERT INTO employees (job_id, name, email, password, job_title, department_id, role, phone, hire_date, status)
                VALUES (?, ?, ?, ?, 'Employee', ?, ?, ?, ?, 'active')
            ");

            $insert->bind_param("ssssisss", 
                $job_id, 
                $name, 
                $email, 
                $hashed, 
                $department_id, 
                $role, 
                $phone, 
                $hire_date
            );

            if ($insert->execute()) {

                show_success('Account created successfully!');

                // Redirect after 2 seconds
                echo '<script>
                        setTimeout(function(){
                            window.location.href = "../login/index.php";
                        }, 2000);
                    </script>';

            } else {
                show_error('An error occurred while creating the account');
            }

            $insert->close();
        }

        $stmt->close();
        close_db($conn);
    }
}

// Fetch departments
$conn = connect_db();
$departments_stmt = $conn->prepare("SELECT id, name FROM departments ORDER BY name ASC");
$departments_stmt->execute();
$departments = $departments_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$departments_stmt->close();
close_db($conn);

$page_title = "Create Account";
include '../includes/header.php';
?>

<!-- The design remains the same -->
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="row w-100 justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center py-4">
                    <h4 class="mb-0">Create a New Account</h4>
                    <p class="mb-0 mt-2 opacity-75">Fill out the form to create your account</p>
                </div>
                <div class="card-body p-4">
                    <?php display_messages(); ?>

                    <form method="POST" action="">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Employee ID</label>
                                <input type="text" class="form-control" name="employee_id" placeholder="EMP001" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email" placeholder="example@gmail.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="full_name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Department</label>
                            <select class="form-select" name="department_id" required>
                                <option value="">Select Department...</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">Create Account</button>
                    </form>
                </div>
                <div class="card-footer text-center py-3 bg-light">
                    <a href="../login/index.php" class="text-decoration-none">Have an account? Log In</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
