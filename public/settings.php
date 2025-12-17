<?php
session_start();
require_once 'config/db.php';
require_once 'includes/functions.php';

// Check if logged in
if (!is_logged_in()) {
    redirect('login.php');
}

// Include header
include 'includes/header.php';

$alert_message = '';
$alert_type = '';

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = sanitize_input($_POST['current_password']);
    $new_password = sanitize_input($_POST['new_password']);
    $confirm_password = sanitize_input($_POST['confirm_password']);
    $user_id = $_SESSION['id'];

    // 1. Verify new password matches confirmation
    if ($new_password !== $confirm_password) {
        $alert_message = 'New password and confirmation do not match.';
        $alert_type = 'danger';
    } elseif (strlen($new_password) < 6) {
        $alert_message = 'New password must be at least 6 characters.';
        $alert_type = 'danger';
    } else {
        // 2. Get current hashed password from database
        $sql = "SELECT password FROM employees WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $hashed_password);
            mysqli_stmt_fetch($stmt);
            mysqli_stmt_close($stmt);

            // 3. Verify current password
            if (verify_password($current_password, $hashed_password)) {
                // 4. Hash new password and update in database
                $new_hashed_password = hash_password($new_password);
                $sql_update = "UPDATE employees SET password = ? WHERE id = ?";
                if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                    mysqli_stmt_bind_param($stmt_update, "si", $new_hashed_password, $user_id);
                    if (mysqli_stmt_execute($stmt_update)) {
                        $alert_message = 'Password changed successfully.';
                        $alert_type = 'success';
                    } else {
                        $alert_message = 'Error updating password.';
                        $alert_type = 'danger';
                    }
                    mysqli_stmt_close($stmt_update);
                }
            } else {
                $alert_message = 'Current password is incorrect.';
                $alert_type = 'danger';
            }
        }
    }
}

// Display alert message
if (!empty($alert_message)) {
    display_alert($alert_message, $alert_type);
}
?>

<h1 class="mb-4">Settings</h1>

<!-- Password Change Section -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Change Password</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="settings.php">
            <div class="mb-3">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" name="current_password" id="current_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">New Password</label>
                <input type="password" name="new_password" id="new_password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm New Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>

<?php
// Close database connection
mysqli_close($link);

// Include footer
include 'includes/footer.php';
?>