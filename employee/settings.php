<?php
require_once '../includes/functions.php';

// Prevent access for non-employees
if (!is_logged_in()) {
    redirect('../login/');
}

$user = current_user();
if (!$user) {
    show_error("Error fetching user data.");
    redirect('../login/');
}

$conn = connect_db();
$user_id = $user['id'];


// ==============================
// Update Account Information
// ==============================
if (isset($_POST['update_profile'])) {

    $name  = sanitize_input($_POST['name'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');

    if (empty($name) || empty($email)) {
        show_error("Please fill in the required fields.");
    } else {
        $stmt = $conn->prepare("
            UPDATE employees 
            SET name = ?, email = ?, phone = ? 
            WHERE id = ?
        ");
        $stmt->bind_param("sssi", $name, $email, $phone, $user_id);
        $stmt->execute();

        show_success("Account information updated successfully.");
    }

    redirect('settings.php');
}



// ==============================
// Change Password
// ==============================
if (isset($_POST['update_password'])) {

    $old_pass = $_POST['old_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (empty($old_pass) || empty($new_pass) || empty($confirm)) {
        show_error("Please fill in all fields.");
        redirect('settings.php');
    }

    if (!password_verify($old_pass, $user['password'])) {
        show_error("Incorrect old password.");
        redirect('settings.php');
    }

    if ($new_pass !== $confirm) {
        show_error("The passwords do not match.");
        redirect('settings.php');
    }

    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE employees SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $hashed, $user_id);
    $stmt->execute();

    show_success("Password changed successfully.");
    redirect('settings.php');
}



// ==============================
// Update Profile Picture
// ==============================
if (isset($_POST['update_picture']) && isset($_FILES['profile_picture'])) {

    $file = $_FILES['profile_picture'];

    if ($file['error'] === UPLOAD_ERR_OK) {

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newName = "user_" . $user_id . "." . $ext;

        $upload = upload_image($file, $newName);

        if ($upload) {
            $stmt = $conn->prepare("UPDATE employees SET profile_picture = ? WHERE id = ?");
            $stmt->bind_param("si", $newName, $user_id);
            $stmt->execute();

            show_success("Picture updated successfully.");
        } else {
            show_error("Failed to upload picture. Make sure the format is correct.");
        }
    }

    redirect('settings.php');
}


close_db($conn);

$page_title = "Account Settings";
include '../includes/header.php';
?>


<div class="container mt-4">

    <h3 class="mb-4"><i class="bi bi-gear"></i> Account Settings</h3>

    <?php display_messages(); ?>

    <div class="row g-4">

        <!-- Account Picture -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header">Profile Picture</div>
                <div class="card-body text-center">

                    <?php if (!empty($user['profile_picture'])): ?>
                        <img src="<?= PROFILE_PICTURE_URL . $user['profile_picture'] ?>" 
                             class="rounded-circle mb-3" width="140" height="140">
                    <?php else: ?>
                        <i class="bi bi-person-circle" style="font-size: 6rem;"></i>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <input type="file" name="profile_picture" class="form-control mb-2" required>
                        <button type="submit" name="update_picture" class="btn btn-primary w-100">
                            Update Picture
                        </button>
                    </form>

                </div>
            </div>
        </div>


        <!-- Edit Personal Information -->
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">Edit Personal Information</div>
                <div class="card-body">

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" 
                                   value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-success w-100">
                            Save Changes
                        </button>

                    </form>

                </div>
            </div>
        </div>

    </div>


    <!-- Change Password -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-dark text-white">Change Password</div>

        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Old Password</label>
                    <input type="password" name="old_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>

                <button type="submit" name="update_password" class="btn btn-warning w-100">
                    Change Password
                </button>

            </form>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>