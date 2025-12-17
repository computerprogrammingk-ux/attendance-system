<?php
require_once '../includes/functions.php';

// Check login
if (!is_logged_in()) {
    redirect('../login/');
}

$conn = connect_db();

// Get current user data
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Update data
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $stmt = $conn->prepare("UPDATE employees SET name=?, phone=?, address=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $phone, $address, $user_id);
    $stmt->execute();
    $stmt->close();

    show_success("Data updated successfully");
    redirect('profile.php');
}

// Change password
if (isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];

    if (!password_verify($old_pass, $user['password'])) {
        show_error("Old password is incorrect");
        redirect('profile.php');
    }

    $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE employees SET password=? WHERE id=?");
    $stmt->bind_param("si", $new_hash, $user_id);
    $stmt->execute();
    $stmt->close();

    show_success("Password changed successfully");
    redirect('profile.php');
}

$page_title = "Profile";
include '../includes/header.php';
?>

<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-person-circle"></i> Profile</h3>

    <?php display_messages(); ?>

    <div class="row">

        <!-- User information -->
        <div class="col-md-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5>My Personal Information</h5>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= $user['email'] ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea name="address" class="form-control"><?= $user['address'] ?></textarea>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-success">Update Data</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Change password -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5>Change Password</h5>
                </div>

                <div class="card-body">
                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>

                        <button type="submit" name="change_password" class="btn btn-warning">
                            Change Password
                        </button>

                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>